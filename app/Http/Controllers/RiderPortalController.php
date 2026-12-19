<?php

namespace App\Http\Controllers;

use App\Models\DispatchRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RiderPortalController extends Controller
{
    private function ensureRiderAccess()
    {
        $user = Auth::user();

        if (!$user || !in_array($user->role, ['rider', 'admin'], true)) {
            abort(403, 'Access Denied: Dispatch Rider role required.');
        }

        return $user;
    }

    public function index()
    {
        $user = $this->ensureRiderAccess();
        $riderName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
        $riderName = $riderName !== '' ? $riderName : ($user->name ?? $user->email);

        // 1. Jobs assigned directly to this rider from the /queue page (DispatchRequest)
        $assignedQueueJobs = collect();
        $completedQueueJobs = collect();
        $pendingQueueCount = 0;

        if (Schema::hasTable('dispatch_requests')) {
            $activeQueueQuery = DispatchRequest::with('user')
                ->whereNotIn('status', ['Pending', 'Delivered', 'Completed', 'Cancelled'])
                ->latest();

            $doneQueueQuery = DispatchRequest::with('user')
                ->whereIn('status', ['Delivered', 'Completed'])
                ->latest()
                ->limit(20);

            if ($user->role === 'admin') {
                $activeQueueQuery->whereNotNull('rider_id');
                $doneQueueQuery->whereNotNull('rider_id');
            } else {
                $activeQueueQuery->where('rider_id', $user->id);
                $doneQueueQuery->where('rider_id', $user->id);
            }

            $assignedQueueJobs = $activeQueueQuery->get();
            $completedQueueJobs = $doneQueueQuery->get();
            $pendingQueueCount = DispatchRequest::where('status', 'Pending')->count();
        }

        // 2. Active emergency SOS dispatches from the Hospital Command Center
        $activeDispatches = DB::table('emergency_requests')
            ->whereNotIn('status', ['Pending', 'Delivered', 'Completed', 'Cancelled'])
            ->orderByDesc('id')
            ->get();

        $pendingEmergencyCount = DB::table('emergency_requests')
            ->where('status', 'Pending')
            ->count();

        $completedDeliveries = DB::table('emergency_requests')
            ->whereIn('status', ['Delivered', 'Completed'])
            ->orderByDesc('id')
            ->limit(20)
            ->get();

        // 3. Rider's latest GPS beacon for the Admin Live Fleet Radar
        $location = null;
        if (Schema::hasTable('rider_locations')) {
            $location = DB::table('rider_locations')
                ->where('user_id', $user->id)
                ->first();
        }

        return view('rider.dashboard', compact(
            'user',
            'riderName',
            'assignedQueueJobs',
            'completedQueueJobs',
            'pendingQueueCount',
            'activeDispatches',
            'pendingEmergencyCount',
            'completedDeliveries',
            'location'
        ));
    }

    public function updateDispatchStatus(Request $request, $id)
    {
        $user = $this->ensureRiderAccess();

        $validated = $request->validate([
            'status' => 'required|in:In Transit,Delivered',
        ]);

        $dispatch = DispatchRequest::findOrFail((int) $id);

        if ($user->role !== 'admin' && (int) $dispatch->rider_id !== (int) $user->id) {
            abort(403, 'Access Denied: This dispatch job is assigned to another rider.');
        }

        $dispatch->status = $validated['status'];
        $dispatch->save();

        return back()->with(
            'success',
            'Queue Dispatch DSP-' . str_pad((string) $dispatch->id, 4, '0', STR_PAD_LEFT) . " marked as {$validated['status']}."
        );
    }

    public function updateDeliveryStatus(Request $request, $id)
    {
        $this->ensureRiderAccess();

        $validated = $request->validate([
            'status' => 'required|in:In Transit,Delivered',
        ]);

        $updated = DB::table('emergency_requests')
            ->where('id', (int) $id)
            ->update([
                'status'     => $validated['status'],
                'updated_at' => now(),
            ]);

        if (!$updated) {
            return back()->with('error', 'Emergency request not found.');
        }

        return back()->with(
            'success',
            'Request REQ-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT) . " marked as {$validated['status']}."
        );
    }

    public function updateLocation(Request $request)
    {
        $user = $this->ensureRiderAccess();

        $validated = $request->validate([
            'latitude'  => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'is_online' => 'required|boolean',
        ]);

        if (!Schema::hasTable('rider_locations')) {
            return back()->with('error', 'The rider_locations table is not available.');
        }

        $columns = array_flip(Schema::getColumnListing('rider_locations'));
        $fullName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));

        $candidate = [
            'user_id'    => $user->id,
            'full_name'  => $fullName !== '' ? $fullName : ($user->name ?? $user->email),
            'latitude'   => $validated['latitude'],
            'longitude'  => $validated['longitude'],
            'is_online'  => $validated['is_online'] ? 1 : 0,
            'updated_at' => now(),
        ];

        $payload = array_intersect_key($candidate, $columns);

        $exists = DB::table('rider_locations')->where('user_id', $user->id)->exists();
        if ($exists) {
            DB::table('rider_locations')->where('user_id', $user->id)->update($payload);
        } else {
            if (isset($columns['created_at'])) {
                $payload['created_at'] = now();
            }
            DB::table('rider_locations')->insert($payload);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Rider GPS location updated.',
                'data'    => $payload,
            ]);
        }

        $stateLabel = $validated['is_online'] ? 'ONLINE' : 'OFFLINE';

        return back()->with('success', "Duty status updated to {$stateLabel} ({$validated['latitude']}, {$validated['longitude']}).");
    }
}
