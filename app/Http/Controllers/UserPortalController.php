<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserPortalController extends Controller
{
    private function getUserFullName($user): string
    {
        $fullName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));

        return $fullName !== '' ? $fullName : ($user->name ?? $user->email);
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $donorName = $this->getUserFullName($user);
        $bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

        $hospitals = DB::table('hospitals')
            ->orderBy('name')
            ->get();

        $selectedBloodType = (string) $request->query('blood_type', '');
        $selectedHospitalId = (string) $request->query('hospital_id', '');
        $inStockOnly = $request->boolean('in_stock');

        $bloodStocksQuery = DB::table('blood_stocks')
            ->join('hospitals', 'blood_stocks.hospital_id', '=', 'hospitals.id')
            ->select(
                'blood_stocks.id',
                'blood_stocks.hospital_id',
                'blood_stocks.blood_type',
                'blood_stocks.bags_available',
                'blood_stocks.updated_at',
                'hospitals.name as hospital_name',
                'hospitals.barangay as hospital_barangay',
                'hospitals.contact_number as hospital_contact'
            );

        if ($selectedBloodType !== '' && in_array($selectedBloodType, $bloodTypes, true)) {
            $bloodStocksQuery->where('blood_stocks.blood_type', $selectedBloodType);
        } else {
            $selectedBloodType = '';
        }

        if ($selectedHospitalId !== '' && ctype_digit($selectedHospitalId)) {
            $bloodStocksQuery->where('blood_stocks.hospital_id', (int) $selectedHospitalId);
        } else {
            $selectedHospitalId = '';
        }

        if ($inStockOnly) {
            $bloodStocksQuery->where('blood_stocks.bags_available', '>', 0);
        }

        $bloodStocks = $bloodStocksQuery
            ->orderBy('hospitals.name')
            ->orderBy('blood_stocks.blood_type')
            ->get();

        $appointments = DB::table('appointments')
            ->where(function ($query) use ($user, $donorName) {
                $query->where('user_id', $user->id)
                    ->orWhere(function ($legacy) use ($donorName) {
                        $legacy->whereNull('user_id')
                            ->where('donor_name', $donorName);
                    });
            })
            ->orderByDesc('id')
            ->get();

        $emergencyRequests = DB::table('emergency_requests')
            ->where('user_id', $user->id)
            ->orderByDesc('id')
            ->get();

        return view('user.dashboard', compact(
            'user',
            'donorName',
            'hospitals',
            'bloodTypes',
            'bloodStocks',
            'selectedBloodType',
            'selectedHospitalId',
            'inStockOnly',
            'appointments',
            'emergencyRequests'
        ));
    }

    public function storeAppointment(Request $request)
    {
        $request->validate([
            'hospital_name'    => 'required|string|max:255',
            'appointment_date' => 'required|date',
        ]);

        $donorName = $this->getUserFullName(Auth::user());

        DB::table('appointments')->insert([
            'user_id'          => Auth::id(),
            'donor_name'       => $donorName,
            'hospital_name'    => $request->hospital_name,
            'appointment_date' => $request->appointment_date,
            'status'           => 'Scheduled',
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        return back()->with('success', 'Blood donation appointment scheduled and awaiting hospital approval.');
    }

    public function storeEmergency(Request $request)
    {
        $request->validate([
            'patient_name'     => 'required|string|max:255',
            'blood_type'       => 'required|string|max:10',
            'units_needed'     => 'required|integer|min:1|max:20',
            'priority'         => 'required|in:Critical,High,Normal',
            'hospital_name'    => 'required|string|max:255',
            'delivery_address' => 'required|string|max:255',
        ]);

        DB::table('emergency_requests')->insert([
            'user_id'          => Auth::id(),
            'patient_name'     => $request->patient_name,
            'blood_type'       => $request->blood_type,
            'units_needed'     => $request->units_needed,
            'priority'         => strtoupper($request->priority),
            'hospital_name'    => $request->hospital_name,
            'delivery_address' => $request->delivery_address,
            'status'           => 'Pending',
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        return back()->with('success', 'Emergency blood request sent to the hospital dispatch queue.');
    }
}
