<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class HospitalBloodStockSeeder extends Seeder
{
    public function run(): void
    {
        $hospitalCols = array_flip(Schema::getColumnListing('hospitals'));
        $stockCols = array_flip(Schema::getColumnListing('blood_stocks'));

        $hospitals = [
            // Major Hospitals in Valencia City
            [
                'name'           => 'Abella Midway Hospital',
                'barangay'       => 'Poblacion',
                'address'        => 'P. Valero Street, Poblacion, Valencia City',
                'contact_number' => 'N/A',
            ],
            [
                'name'           => 'Adventist Medical Center – Valencia City',
                'barangay'       => 'Poblacion',
                'address'        => 'A. Aguilar Street, Poblacion, Valencia City',
                'contact_number' => 'N/A',
            ],
            [
                'name'           => 'Blanco Clinic General Hospital',
                'barangay'       => 'Poblacion',
                'address'        => 'Palma Street, Poblacion, Valencia City',
                'contact_number' => 'N/A',
            ],
            [
                'name'           => "Bukidnon Doctor's Hospital, Inc.",
                'barangay'       => 'Bagontaas',
                'address'        => 'Bagontaas, Sayre Highway, Valencia City',
                'contact_number' => 'N/A',
            ],
            [
                'name'           => 'Esther Hospital',
                'barangay'       => 'Poblacion',
                'address'        => 'Purok 2, Sayre Highway, Valencia City',
                'contact_number' => 'N/A',
            ],
            [
                'name'           => 'Laviña General Hospital, Inc.',
                'barangay'       => 'Poblacion',
                'address'        => 'M.L. Quezon Street, Valencia City',
                'contact_number' => 'N/A',
            ],
            [
                'name'           => 'Medidas Medical Center, Inc.',
                'barangay'       => 'Poblacion',
                'address'        => 'Guinoyuran Road, Poblacion, Valencia City',
                'contact_number' => 'N/A',
            ],
            [
                'name'           => 'Valencia Polymedic General Hospital',
                'barangay'       => 'Poblacion',
                'address'        => 'Sayre Highway, Valencia City',
                'contact_number' => 'N/A',
            ],
            [
                'name'           => 'Valencia Medical Hospital',
                'barangay'       => 'Poblacion',
                'address'        => 'Sayre Highway, Poblacion, Valencia City',
                'contact_number' => 'N/A',
            ],

            // Other Healthcare Facilities in Valencia City
            [
                'name'           => 'Bukidnon Provincial Hospital – Valencia',
                'barangay'       => 'Poblacion',
                'address'        => 'Public Hospital Facility, Valencia City',
                'contact_number' => 'N/A',
            ],
            [
                'name'           => 'Strahle Memorial Hospital',
                'barangay'       => 'Mt. Nebo',
                'address'        => 'Mountain View College area, Mt. Nebo, Valencia City',
                'contact_number' => 'N/A',
            ],
            [
                'name'           => 'Bukidnon Community Health Care Center',
                'barangay'       => 'Poblacion',
                'address'        => 'Carlos Fortich Street, Poblacion, Valencia City',
                'contact_number' => 'N/A',
            ],
        ];

        $defaultStocks = [
            'A+'  => 12,
            'A-'  => 5,
            'B+'  => 10,
            'B-'  => 4,
            'AB+' => 7,
            'AB-' => 3,
            'O+'  => 15,
            'O-'  => 6,
        ];

        foreach ($hospitals as $h) {
            $existing = DB::table('hospitals')->where('name', $h['name'])->first();

            if ($existing) {
                $hospitalId = $existing->id;
            } else {
                $candidate = array_merge($h, [
                    'latitude'   => 7.9064,
                    'longitude'  => 125.0942,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $insertHospital = array_intersect_key($candidate, $hospitalCols);
                $hospitalId = DB::table('hospitals')->insertGetId($insertHospital);
            }

            foreach ($defaultStocks as $bloodType => $bags) {
                $stockCandidate = [
                    'hospital_id'    => $hospitalId,
                    'blood_type'     => $bloodType,
                    'bags_available' => $bags,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ];
                $insertStock = array_intersect_key($stockCandidate, $stockCols);

                DB::table('blood_stocks')->updateOrInsert(
                    ['hospital_id' => $hospitalId, 'blood_type' => $bloodType],
                    $insertStock
                );
            }
        }
    }
}
