<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HospitalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hospitals = [
            [
                'name' => 'Adventist Medical Center - Valencia City',
                'barangay' => 'Poblacion',
                'address' => 'A. Aguilar St., Poblacion, Valencia City, 8709 Bukidnon, Philippines',
                'latitude' => 7.9068,
                'longitude' => 125.0925,
            ],
            [
                'name' => 'Valencia Polymedic General Hospital',
                'barangay' => 'Poblacion',
                'address' => 'Sayre Highway, Valencia City, 8709 Bukidnon, Philippines',
                'latitude' => 7.9125,
                'longitude' => 125.0955,
            ],
            [
                'name' => 'Laviña General Hospital, Inc.',
                'barangay' => 'Poblacion',
                'address' => 'M.L. Quezon St., Valencia City, 8709 Bukidnon, Philippines',
                'latitude' => 7.9085,
                'longitude' => 125.0940,
            ],
            [
                'name' => 'Abella Midway Hospital',
                'barangay' => 'Poblacion',
                'address' => 'P. Valero St., Valencia City, 8709 Bukidnon, Philippines',
                'latitude' => 7.9052,
                'longitude' => 125.0910,
            ],
            [
                'name' => 'Esther Hospital',
                'barangay' => 'Poblacion',
                'address' => 'Purok 2, Sayre Highway, Valencia City, Bukidnon, Philippines',
                'latitude' => 7.9038,
                'longitude' => 125.0915,
            ],
            [
                'name' => 'Valencia Medical Hospital',
                'barangay' => 'Poblacion',
                'address' => '13 Sayre Highway, Poblacion, Valencia City, 8709 Bukidnon, Philippines',
                'latitude' => 7.9070,
                'longitude' => 125.0935,
            ],
            [
                'name' => 'Medidas Medical Center',
                'barangay' => 'Poblacion',
                'address' => 'Guinoyuran Road area, Valencia City, Bukidnon, Philippines',
                'latitude' => 7.9020,
                'longitude' => 125.0850,
            ],
            [
                'name' => 'Bukidnon Doctor\'s Hospital, Inc.',
                'barangay' => 'Bagontaas',
                'address' => 'Sayre Highway, Bagontaas, Valencia City, Bukidnon, Philippines',
                'latitude' => 7.9405,
                'longitude' => 125.0990,
            ],
            [
                'name' => 'Valencia City Health Center',
                'barangay' => 'Poblacion',
                'address' => 'Valencia City proper, Bukidnon, Philippines',
                'latitude' => 7.9060,
                'longitude' => 125.0930,
            ],
            [
                'name' => 'Strahle Memorial Hospital',
                'barangay' => 'Mt. Nebo',
                'address' => 'Mountain View College, Valencia City, Bukidnon, Philippines',
                'latitude' => 7.9733,
                'longitude' => 125.0114,
            ],
            [
                'name' => 'Shalom Hospital',
                'barangay' => 'Poblacion',
                'address' => 'Valencia City, Bukidnon, Philippines',
                'latitude' => 7.9100,
                'longitude' => 125.0950,
            ]
        ];

        foreach ($hospitals as $hospital) {
            DB::table('hospitals')->insert([
                'name' => $hospital['name'],
                'barangay' => $hospital['barangay'],
                'address' => $hospital['address'],
                'latitude' => $hospital['latitude'],
                'longitude' => $hospital['longitude'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}