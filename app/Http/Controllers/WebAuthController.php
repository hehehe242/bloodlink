<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class WebAuthController extends Controller
{
    // Shows the login HTML page
    public function showLogin()
    {
        return view('auth.login');
    }

    // Shows the donor/client registration page
    public function showRegister()
    {
        return view('auth.register');
    }

    // Registers a new client donor and logs them straight into the User Portal
    public function processRegister(Request $request)
    {
        $validated = $request->validate([
            'first_name'     => 'required|string|max:100',
            'last_name'      => 'required|string|max:100',
            'email'          => 'required|email|unique:users,email',
            'password'       => 'required|string|min:6|confirmed',
            'gender'         => 'required|in:Male,Female,Other',
            'blood_type'     => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'contact_number' => 'required|string|max:30',
            'purok'          => 'nullable|string|max:100',
            'barangay'       => 'required|string|max:100',
        ]);

        $columns = Schema::getColumnListing('users');
        $fullName = trim($validated['first_name'] . ' ' . $validated['last_name']);

        $candidates = [
            'name'           => $fullName,
            'first_name'     => $validated['first_name'],
            'last_name'      => $validated['last_name'],
            'email'          => $validated['email'],
            'password'       => Hash::make($validated['password']),
            'role'           => 'client',
            'gender'         => $validated['gender'],
            'blood_type'     => $validated['blood_type'],
            'contact_number' => $validated['contact_number'],
            'purok'          => $validated['purok'] ?? '',
            'barangay'       => $validated['barangay'],
            'created_at'     => now(),
            'updated_at'     => now(),
        ];

        $insertData = array_intersect_key($candidates, array_flip($columns));
        $userId = DB::table('users')->insertGetId($insertData);

        Auth::loginUsingId($userId);
        $request->session()->regenerate();

        return redirect('/user/dashboard')->with('success', 'Welcome to BloodLink! Your donor account is ready.');
    }

    // Processes the form submission
    public function processLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Laravel automatically checks the hash in the database
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Redirect based on role
            $role = Auth::user()->role;
            if ($role === 'admin') {
                return redirect('/admin');
            } elseif ($role === 'hospital') {
                return redirect('/dashboard');
            } elseif ($role === 'rider') {
                return redirect('/rider/dashboard');
            } elseif ($role === 'client') {
                return redirect('/user/dashboard');
            } else {
                // Keep unrecognized roles out of the web portal
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Access Denied: Your account role does not have web portal access.',
                ]);
            }
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    // Logs the user out securely
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
