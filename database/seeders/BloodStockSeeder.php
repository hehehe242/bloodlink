<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Hospital;
use App\Models\BloodStock;

class BloodStockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
        $hospitals = Hospital::all();

        foreach ($hospitals as $hospital) {
            foreach ($bloodTypes as $type) {
                BloodStock::create([
                    'hospital_id'    => $hospital->id,
                    'blood_type'     => $type,
                    'bags_available' => rand(5, 35), // Initial data quantities for your presentation
                ]);
            }
        }
    }
}