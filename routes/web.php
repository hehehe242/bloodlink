<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\WebDashboardController;
use App\Http\Controllers\WebAuthController;
use App\Http\Controllers\UserPortalController;
use App\Http\Controllers\RiderPortalController;
use App\Http\Middleware\EnsureStaffRole;
use App\Models\DispatchRequest;
use App\Models\User;
use App\Models\EmergencyRequest;
use App\Models\Appointment;

// =========================================================
// 🌐 PUBLIC ROUTES (LOGIN & REGISTRATION)
// =========================================================
Route::get('/login', [WebAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [WebAuthController::class, 'processLogin'])->name('login.process');
Route::get('/register', [WebAuthController::class, 'showRegister'])->name('register');
Route::post('/register', [WebAuthController::class, 'processRegister'])->name('register.process');
Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    if (!Auth::check()) {
        return redirect('/login');
    }

    return match (Auth::user()->role) {
        'admin'    => redirect('/admin'),
        'hospital' => redirect('/dashboard'),
        'rider'    => redirect('/rider/dashboard'),
        'client'   => redirect('/user/dashboard'),
        default    => redirect('/login'),
    };
});

// =========================================================
// 🔒 SECURE ZONE: MUST BE LOGGED IN
// =========================================================
Route::middleware(['auth'])->group(function () {

    // --- USER / DONOR PORTAL ---
    Route::get('/user/dashboard', [UserPortalController::class, 'index'])->name('user.dashboard');
    Route::post('/user/appointments', [UserPortalController::class, 'storeAppointment'])->name('user.appointments.store');
    Route::post('/user/emergency', [UserPortalController::class, 'storeEmergency'])->name('user.emergency.store');

    // --- DISPATCH RIDER PORTAL ---
    Route::get('/rider/dashboard', [RiderPortalController::class, 'index'])->name('rider.dashboard');
    Route::post('/rider/dispatch/{id}/status', [RiderPortalController::class, 'updateDispatchStatus'])->name('rider.dispatch.status');
    Route::post('/rider/emergency/{id}/status', [RiderPortalController::class, 'updateDeliveryStatus'])->name('rider.emergency.status');
    Route::post('/rider/location', [RiderPortalController::class, 'updateLocation'])->name('rider.location.update');

    // =========================================================
    // 🏥 STAFF ZONE: HOSPITAL & ADMIN ONLY (BLOCKS CLIENTS & RIDERS)
    // =========================================================
    Route::middleware([EnsureStaffRole::class])->group(function () {

        // --- DASHBOARD & INVENTORY ---
        Route::get('/dashboard', [WebDashboardController::class, 'index'])->name('dashboard');
        Route::post('/dashboard/update-stock', [WebDashboardController::class, 'updateStock'])->name('stock.update');
        Route::get('/inventory', [WebDashboardController::class, 'inventory'])->name('inventory');
        Route::get('/tracking', function () { return view('tracking'); });

        // --- PRIORITY QUEUE ---
        Route::get('/queue', function () {
            $dispatchRequests = DispatchRequest::with('user')->where('status', 'Pending')->latest()->get();
            $riders = User::where('role', 'rider')->get();
            return view('queue', compact('dispatchRequests', 'riders'));
        });

        Route::post('/queue/dispatch', function (Request $request) {
            $request->validate([
                'request_id' => 'required|exists:dispatch_requests,id',
                'rider_id'   => 'required|exists:users,id',
            ]);
            $dispatch = DispatchRequest::find($request->request_id);
            $dispatch->rider_id = $request->rider_id;
            $dispatch->status = 'Assigned';
            $dispatch->save();
            return redirect('/queue')->with('success', 'Rider successfully dispatched!');
        })->name('queue.dispatch');

        // 🚀 ADMIN DASHBOARD ACTIONS (Dispatch with Auto Stock Deduction & Approve)
        Route::post('/admin/emergency/{id}/dispatch', function ($id) {
            $result = DB::transaction(function () use ($id) {
                $emergency = EmergencyRequest::lockForUpdate()->findOrFail($id);

                if ($emergency->status === 'Dispatched') {
                    return [
                        'ok'      => false,
                        'message' => 'REQ-' . str_pad($id, 4, '0', STR_PAD_LEFT) . ' has already been dispatched.',
                    ];
                }

                $hospital = DB::table('hospitals')
                    ->where('name', $emergency->hospital_name)
                    ->first();

                if (!$hospital) {
                    return [
                        'ok'      => false,
                        'message' => "Cannot dispatch: hospital '{$emergency->hospital_name}' was not found in the hospitals table.",
                    ];
                }

                $stock = DB::table('blood_stocks')
                    ->where('hospital_id', $hospital->id)
                    ->where('blood_type', $emergency->blood_type)
                    ->lockForUpdate()
                    ->first();

                if (!$stock || $stock->bags_available < $emergency->units_needed) {
                    $available = $stock->bags_available ?? 0;
                    return [
                        'ok'      => false,
                        'message' => "Insufficient {$emergency->blood_type} stock at {$hospital->name}: {$available} bag(s) available, {$emergency->units_needed} required.",
                    ];
                }

                DB::table('blood_stocks')
                    ->where('id', $stock->id)
                    ->decrement('bags_available', $emergency->units_needed, ['updated_at' => now()]);

                $emergency->update(['status' => 'Dispatched']);

                return [
                    'ok'      => true,
                    'message' => 'Rescue Team Dispatched for REQ-' . str_pad($id, 4, '0', STR_PAD_LEFT) . " — deducted {$emergency->units_needed} bag(s) of {$emergency->blood_type} from {$hospital->name}.",
                ];
            });

            if (!$result['ok']) {
                return back()->with('global_error', $result['message']);
            }

            return back()->with('global_success', $result['message']);
        });

        Route::post('/admin/appointment/{id}/approve', function ($id) {
            $appointment = Appointment::findOrFail($id);
            $appointment->update(['status' => 'Approved']);
            return back()->with('global_success', 'Appointment Approved for ' . $appointment->donor_name);
        });

        // =========================================================
        // 🛡️ HIGH SECURITY: SYSTEM ADMINS ONLY
        // =========================================================
        Route::get('/admin', function () {
            if (auth()->user()->role !== 'admin') {
                abort(403, 'UNAUTHORIZED: You must be a System Administrator to access this area.');
            }

            $users = User::latest()->get();
            return view('admin', compact('users'));
        });

        Route::post('/admin/update-role', function (Request $request) {
            if (auth()->user()->role !== 'admin') {
                abort(403, 'UNAUTHORIZED: You must be a System Administrator to access this area.');
            }

            $request->validate([
                'user_id' => 'required|exists:users,id',
                'role'    => 'required|string',
            ]);

            $user = User::find($request->user_id);

            // Prevent self-lockout
            if ($user->id === auth()->id() && $request->role !== 'admin') {
                return redirect('/admin')->with('error', 'You cannot demote your own admin account.');
            }

            $user->role = $request->role;
            $user->save();

            return redirect('/admin')->with('success', "{$user->first_name}'s access level was successfully updated!");
        })->name('admin.updateRole');

    });

});
