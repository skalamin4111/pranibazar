<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $names = [
            'Dhamalia' => 'ধামালিয়া ইউনিয়ন',
            'Raghunathpur' => 'রঘুনাথপুর ইউনিয়ন',
            'Rudaghara' => 'রুদাঘরা ইউনিয়ন',
            'Kharnia' => 'খর্ণিয়া ইউনিয়ন',
            'Atalia' => 'আটলিয়া ইউনিয়ন',
            'Maguraghona' => 'মাগুরাঘোনা ইউনিয়ন',
            'Shovna' => 'শোভনা ইউনিয়ন',
            'Sharafpur' => 'শরাফপুর ইউনিয়ন',
            'Sahos' => 'সাহস ইউনিয়ন',
            'Bhandarpara' => 'ভান্ডারপাড়া ইউনিয়ন',
            'Dumuria' => 'ডুমুরিয়া ইউনিয়ন',
            'Rangpur' => 'রংপুর ইউনিয়ন',
            'Gutudia' => 'গুটুদিয়া ইউনিয়ন',
            'Magurkhali' => 'মাগুরখালী ইউনিয়ন',
        ];

        foreach ($names as $oldName => $newName) {
            DB::table('locations')
                ->where('union_name', $oldName)
                ->update(['union_name' => $newName]);
        }
    }

    public function down(): void
    {
        $names = [
            'ধামালিয়া ইউনিয়ন' => 'Dhamalia',
            'রঘুনাথপুর ইউনিয়ন' => 'Raghunathpur',
            'রুদাঘরা ইউনিয়ন' => 'Rudaghara',
            'খর্ণিয়া ইউনিয়ন' => 'Kharnia',
            'আটলিয়া ইউনিয়ন' => 'Atalia',
            'মাগুরাঘোনা ইউনিয়ন' => 'Maguraghona',
            'শোভনা ইউনিয়ন' => 'Shovna',
            'শরাফপুর ইউনিয়ন' => 'Sharafpur',
            'সাহস ইউনিয়ন' => 'Sahos',
            'ভান্ডারপাড়া ইউনিয়ন' => 'Bhandarpara',
            'ডুমুরিয়া ইউনিয়ন' => 'Dumuria',
            'রংপুর ইউনিয়ন' => 'Rangpur',
            'গুটুদিয়া ইউনিয়ন' => 'Gutudia',
            'মাগুরখালী ইউনিয়ন' => 'Magurkhali',
        ];

        foreach ($names as $newName => $oldName) {
            DB::table('locations')
                ->where('union_name', $newName)
                ->update(['union_name' => $oldName]);
        }
    }
};
