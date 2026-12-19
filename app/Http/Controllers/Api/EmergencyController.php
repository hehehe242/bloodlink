<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EmergencyRequest; // Ensures Laravel knows which table to use

class EmergencyController extends Controller
{
    public function broadcast(Request $request)
    {
        // 1. Validate the incoming data from Android
        $request->validate([
            'patient_name' => 'required|string',
            'blood_type'   => 'required|string',
            'units_needed' => 'required|integer',
            'priority'     => 'required|in:CRITICAL,URGENT',
            'hospital_name' => 'required|string',       // 🚀 Added
            'delivery_address' => 'required|string',    // 🚀 Added
        ]);

        // 2. Save it to the database
        EmergencyRequest::create([
            'patient_name' => $request->patient_name,
            'blood_type'   => $request->blood_type,
            'units_needed' => $request->units_needed,
            'priority'     => $request->priority,
            'hospital_name'=> $request->hospital_name,         // 🚀 Added
            'delivery_address' => $request->delivery_address,  // 🚀 Added
            'status'       => 'Pending'
        ]);

        // 3. Send a success message back to the phone
        return response()->json([
            'status' => 'success',
            'message' => 'Emergency broadcast live on dashboard!'
        ], 200);
    }

    // 🚀 NEW: The Radar function to check for new emergencies
    public function getPending()
    {
        $count = EmergencyRequest::where('status', 'Pending')->count();
        return response()->json(['pending_count' => $count]);
    }
}