<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        Location::query()->delete();

        $unions = [
            "Dumuria", "Maguraghona", "Bhandarpara", "Sahos", "Rudaghara", 
            "Gutudia", "Shovna", "Kharnia", "Atalia", "Dhamalia", 
            "Magurkhali", "Raghunathpur", "Rangpur", "Sharafpur"
        ];

        foreach ($unions as $union) {
            for ($ward = 1; $ward <= 9; $ward++) {
                Location::create([
                    'union_name' => $union,
                    'ward' => $ward
                ]);
            }
        }
    }
}
