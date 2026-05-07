<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('farmers', function (Blueprint $table) {
            if (! Schema::hasColumn('farmers', 'transport_distance_feet')) {
                $table->unsignedInteger('transport_distance_feet')->nullable()->after('transport_facility');
            }
        });
    }

    public function down(): void
    {
        Schema::table('farmers', function (Blueprint $table) {
            if (Schema::hasColumn('farmers', 'transport_distance_feet')) {
                $table->dropColumn('transport_distance_feet');
            }
        });
    }
};
