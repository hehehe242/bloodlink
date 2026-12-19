<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment; // 🚀 Crucial: Tells the controller to use your new Model

class AppointmentController extends Controller
{
    public function book(Request $request)
    {
        // 1. Validate the incoming data from Android
        $request->validate([
            'donor_name'       => 'required|string',
            'hospital_name'    => 'required|string',
            'appointment_date' => 'required|string',
        ]);

        // 2. Save it to the database
        Appointment::create([
            'donor_name'       => $request->donor_name,
            'hospital_name'    => $request->hospital_name,
            'appointment_date' => $request->appointment_date,
            'status'           => 'Scheduled'
        ]);

        // 3. Send a success message back to the phone
        return response()->json([
            'status' => 'success',
            'message' => 'Appointment successfully booked!'
        ], 200);
    }
}