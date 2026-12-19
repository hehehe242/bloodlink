<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $cols = array_flip(Schema::getColumnListing('users'));
        $accounts = [
            [
                'email'      => 'admin@bloodlink.ph',
                'first_name' => 'System',
                'last_name'  => 'Admin',
                'name'       => 'System Admin',
                'role'       => 'admin',
                'password'   => 'Admin12345!',
            ],
            [
                'email'      => 'rider@bloodlink.ph',
                'first_name' => 'Dispatch',
                'last_name'  => 'Rider',
                'name'       => 'Dispatch Rider',
                'role'       => 'rider',
                'password'   => 'Rider12345!',
            ],
        ];

        foreach ($accounts as $acc) {
            $candidate = [
                'name'           => $acc['name'],
                'first_name'     => $acc['first_name'],
                'last_name'      => $acc['last_name'],
                'email'          => $acc['email'],
                'password'       => Hash::make($acc['password']),
                'role'           => $acc['role'],
                'gender'         => 'Other',
                'blood_type'     => 'O+',
                'contact_number' => '09000000000',
                'purok'          => 'Purok 1',
                'barangay'       => 'Poblacion',
                'created_at'     => now(),
                'updated_at'     => now(),
            ];

            DB::table('users')->updateOrInsert(
                ['email' => $acc['email']],
                array_intersect_key($candidate, $cols)
            );
        }
    }
}
