<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Handle incoming registration requests from the Android mobile app.
     */
    public function register(Request $request)
    {
        // 1. Validate the incoming JSON payload fields from Android
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255', // Optional field
            'last_name' => 'required|string|max:255',
            'suffix' => 'nullable|string|max:50',       // Optional field
            'gender' => 'required|string|in:Male,Female',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'blood_type' => 'required|string',
            'barangay' => 'required|string',
            'purok' => 'required|string|max:255',
            'contact_number' => 'required|string|max:15', // ◄-- Added Contact Validation
        ]);

        // 2. If validation fails, return a clean error validation map back to Android
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        // 3. Store the new broken-down record details into your MySQL table rows
        $user = User::create([
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'suffix' => $request->suffix,
            'gender' => $request->gender,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Secure Bcrypt hashing
            'blood_type' => $request->blood_type,
            'barangay' => $request->barangay,
            'purok' => $request->purok,
            'contact_number' => $request->contact_number, // ◄-- Added Contact Database Insertion
            'role' => 'client', // Defaults to client access permission level
        ]);

        // 4. Return success along with complete structured model payload metadata
        return response()->json([
            'status' => 'success',
            'message' => 'User registered successfully!',
            'user' => [
                'id' => $user->id,
                'first_name' => $user->first_name,
                'middle_name' => $user->middle_name,
                'last_name' => $user->last_name,
                'suffix' => $user->suffix,
                'gender' => $user->gender,
                'email' => $user->email,
                'blood_type' => $user->blood_type,
                'barangay' => $user->barangay,
                'purok' => $user->purok,
                'contact_number' => $user->contact_number, // ◄-- Added Contact to Response
                'role' => $user->role
            ]
        ], 201);
    }

    /**
     * Handle incoming login requests from the Android app and dispatch roles.
     */
    public function login(Request $request)
    {
        // 1. Validate incoming login payload properties
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        // 2. Search for the user by their email address matching records
        $user = User::where('email', $request->email)->first();

        // 3. Check if user exists and verify password hash matches signature perfectly
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid email or password.'
            ], 401); // 401 Unauthorized
        }

        // 4. Return success along with complete user metadata profile and gatekeeper role
        return response()->json([
            'status' => 'success',
            'message' => 'Login successful!',
            'user' => [
                'id' => $user->id,
                'first_name' => $user->first_name,
                'middle_name' => $user->middle_name,
                'last_name' => $user->last_name,
                'suffix' => $user->suffix,
                'gender' => $user->gender,
                'email' => $user->email,
                'blood_type' => $user->blood_type,
                'barangay' => $user->barangay,
                'purok' => $user->purok,
                'contact_number' => $user->contact_number, // ◄-- Added Contact to Login Response
                'role' => $user->role // Critical for Android UI screen dispatcher routing logic
            ]
        ], 200);
    }
}