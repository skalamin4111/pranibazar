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
            'ধামালিয়া ইউনিয়ন',
            'রঘুনাথপুর ইউনিয়ন',
            'রুদাঘরা ইউনিয়ন',
            'খর্ণিয়া ইউনিয়ন',
            'আটলিয়া ইউনিয়ন',
            'মাগুরাঘোনা ইউনিয়ন',
            'শোভনা ইউনিয়ন',
            'শরাফপুর ইউনিয়ন',
            'সাহস ইউনিয়ন',
            'ভান্ডারপাড়া ইউনিয়ন',
            'ডুমুরিয়া ইউনিয়ন',
            'রংপুর ইউনিয়ন',
            'গুটুদিয়া ইউনিয়ন',
            'মাগুরখালী ইউনিয়ন',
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
