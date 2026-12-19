<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EmergencyController;
use App\Http\Controllers\Api\AppointmentController;
use App\Models\RiderLocation;
use App\Models\Hospital;
use App\Models\DispatchRequest;

// --- AUTHENTICATION ENDPOINTS ---
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// 1. --- CLIENT APP BLOOD REQUEST CATCHER ---
Route::post('/blood-request', function (Request $request) {
    $request->validate([
        'hospital_id'      => 'required|integer',
        'user_id'          => 'required|integer',
        'blood_type'       => 'required|string',
        'quantity'         => 'required|integer|min:1',
        'delivery_address' => 'required|string'
    ]);

    DispatchRequest::create([
        'hospital_id'      => $request->hospital_id,
        'user_id'          => $request->user_id,
        'blood_type'       => $request->blood_type,
        'quantity'         => $request->quantity,
        'delivery_address' => $request->delivery_address,
        'status'           => 'Pending'
    ]);

    return response()->json([
        'status' => 'success',
        'message' => "Request for {$request->quantity} bags of {$request->blood_type} added to priority queue!"
    ], 200);
});

// 2. --- LIVE GPS DATA BROADCAST RECEIVER ---
Route::post('/update-location', function (Request $request) {
    $request->validate([
        'user_id'   => 'required|integer',
        'latitude'  => 'required|numeric',
        'longitude' => 'required|numeric',
    ]);

    $location = RiderLocation::updateOrCreate(
        ['user_id' => $request->user_id],
        [
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]
    );

    return response()->json([
        'status' => 'success',
        'message' => 'Live GPS coordinates updated successfully!',
        'data' => $location
    ], 200);
});

// 3. --- LIVE GPS DATA TELEMETRY PROVIDER ---
Route::get('/get-location/{user_id}', function ($user_id) {
    $location = RiderLocation::where('user_id', $user_id)->first();

    if (!$location) {
        return response()->json([
            'status' => 'error',
            'message' => 'No tracking data found for this rider.'
        ], 404);
    }

    return response()->json([
        'status' => 'success',
        'latitude' => (double)$location->latitude,
        'longitude' => (double)$location->longitude
    ], 200);
});

// 4. --- ALL ACTIVE RIDERS FOR WEB DASHBOARD ---
Route::get('/all-active-locations', function () {
    $userColumns = Schema::getColumnListing('users');
    $selects = ['rider_locations.*'];

    foreach (['first_name', 'middle_name', 'last_name', 'suffix', 'name', 'email'] as $col) {
        if (in_array($col, $userColumns, true)) {
            $selects[] = "users.{$col}";
        }
    }

    $locations = RiderLocation::join('users', 'rider_locations.user_id', '=', 'users.id')
        ->select($selects)
        ->get()
        ->map(function ($rider) {
            $parts = array_filter([
                $rider->first_name ?? null,
                $rider->middle_name ?? null,
                $rider->last_name ?? null,
                $rider->suffix ?? null,
            ]);
            $fullName = trim(implode(' ', $parts));
            $rider->full_name = $fullName !== '' ? $fullName : ($rider->name ?? $rider->email ?? 'Rider #' . $rider->user_id);

            if (array_key_exists('is_online', $rider->getAttributes())) {
                $rider->is_online = (bool) $rider->getAttributes()['is_online'];
            } else {
                $lastPing = Carbon::parse($rider->updated_at);
                $rider->is_online = abs($lastPing->diffInSeconds(now())) < 300;
            }

            return $rider;
        });

    return response()->json([
        'status' => 'success',
        'data' => $locations
    ], 200);
});

// 5. --- RIDER ACTIVE TASK MATCHER ---
Route::get('/active-task/{rider_id}', function ($rider_id) {
    $task = DispatchRequest::with('hospital')
        ->where('rider_id', $rider_id)
        ->where('status', 'Assigned')
        ->first();

    if ($task) {
        return response()->json([
            'status' => 'success',
            'message' => 'New Mission Alert!',
            'data' => [
                'has_mission' => true,
                'hospital_name' => $task->hospital->name,
                'hospital_barangay' => $task->hospital->barangay,
                'blood_type' => $task->blood_type,
                'quantity' => $task->quantity,
                'delivery_address' => $task->delivery_address
            ]
        ], 200);
    }

    return response()->json([
        'status' => 'success',
        'data' => [
            'has_mission' => false,
            'hospital_name' => 'Standby',
            'dropoff_barangay' => 'waiting'
        ]
    ], 200);
});

// 6. --- REAL-TIME HOSPITAL STOCK PROVIDER ---
Route::get('/hospitals', function () {
    $hospitals = Hospital::with('bloodStocks')->select('id', 'name', 'barangay', 'contact_number')->get();

    $hospitals->map(function ($hospital) {
        $availableTypes = $hospital->bloodStocks
            ->where('bags_available', '>', 0)
            ->map(function($stock) {
                return [
                    'blood_type' => $stock->blood_type,
                    'bags_available' => $stock->bags_available
                ];
            })->values()->toArray();

        $hospital->available_blood = $availableTypes;
        unset($hospital->bloodStocks);
        return $hospital;
    });

    return response()->json($hospitals, 200);
});

// 7. --- EMERGENCY SOS BROADCAST CATCHER ---
Route::post('/emergency/broadcast', [EmergencyController::class, 'broadcast']);

// 8. --- APPOINTMENT DONATION CATCHER ---
Route::post('/appointment/book', [AppointmentController::class, 'book']);

// 9. --- USER STATUS TRACKER CATCHER ---
Route::get('/user/status/{name}', function ($name) {
    $appointment = \App\Models\Appointment::where('donor_name', $name)->latest()->first();
    $emergency = \App\Models\EmergencyRequest::where('patient_name', $name)->latest()->first();

    return response()->json([
        'status' => 'success',
        'appointment' => $appointment ? [
            'hospital' => $appointment->hospital_name,
            'date' => $appointment->appointment_date,
            'status' => $appointment->status
        ] : null,
        'emergency' => $emergency ? [
            'hospital' => $emergency->hospital_name,
            'priority' => $emergency->priority,
            'status' => $emergency->status
        ] : null
    ], 200);
});

// 10. --- 🚨 RADAR PING FOR WEB DASHBOARD ---
Route::get('/emergency/pending', function () {
    $count = \App\Models\EmergencyRequest::where('status', 'Pending')->count();
    return response()->json([
        'pending_count' => $count
    ], 200);
});

// 11. --- 📅 RADAR PING FOR APPOINTMENTS ---
Route::get('/appointments/pending-count', function () {
    $count = \App\Models\Appointment::where('status', 'Scheduled')->count();
    return response()->json([
        'pending_appointments_count' => $count
    ], 200);
});

// 12. --- RIDER ONLINE/OFFLINE STATUS CATCHER WITH VALENCIA CITY HACK ---
Route::post('/update-rider-status', function (Request $request) {
    $request->validate([
        'rider_id' => 'required|integer',
        'status'   => 'required|string'
    ]);

    if ($request->status === 'offline') {
        // Instantly remove the rider from the active radar map on the web dashboard
        \App\Models\RiderLocation::where('user_id', $request->rider_id)->delete();
    } else {
        // DEFENSE DAY HACK: Instantly spawn the Rider in Valencia City when they go online!
        // This ensures the dashboard map ALWAYS shows a pin instantly, even before real GPS warms up.
        \App\Models\RiderLocation::updateOrCreate(
            ['user_id' => $request->rider_id],
            [
                'latitude' => 7.9064,  // Default Valencia City coordinate
                'longitude' => 125.0937, // Default Valencia City coordinate
            ]
        );

        // Touch the timestamp so the 30-second radar rule doesn't delete them
        $location = \App\Models\RiderLocation::where('user_id', $request->rider_id)->first();
        if ($location) {
            $location->touch();
        }
    }

    return response()->json([
        'status' => 'success',
        'message' => 'Rider status updated to ' . $request->status
    ], 200);
});
