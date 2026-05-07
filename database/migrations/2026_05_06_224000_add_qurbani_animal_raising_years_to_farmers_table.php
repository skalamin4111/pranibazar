<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('farmers', function (Blueprint $table) {
            if (! Schema::hasColumn('farmers', 'qurbani_animal_raising_years')) {
                $table->unsignedTinyInteger('qurbani_animal_raising_years')->nullable()->after('transport_distance_feet');
            }
        });
    }

    public function down(): void
    {
        Schema::table('farmers', function (Blueprint $table) {
            if (Schema::hasColumn('farmers', 'qurbani_animal_raising_years')) {
                $table->dropColumn('qurbani_animal_raising_years');
            }
        });
    }
};
