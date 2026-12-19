<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. 👑 CREATE THE IMMORTAL MASTER ADMIN ACCOUNT
        User::create([
            'first_name' => 'Arjay',
            'last_name' => 'Pasaporte',
            'email' => 'admin@bloodlink.sys',
            'password' => Hash::make('password'), 
            'role' => 'admin',
            'gender' => 'Male',
            'blood_type' => 'O+',
            'barangay' => 'Poblacion',
            'purok' => 'Purok 1',
            'contact_number' => '09170000000',
        ]);

        // (The 15 fake users have been permanently removed for production)

        // 2. 🏥 GENERATE THE HOSPITALS (and Blood Stocks)
        $this->call([
            HospitalSeeder::class,
            BloodStockSeeder::class, 
        ]);
    }
}