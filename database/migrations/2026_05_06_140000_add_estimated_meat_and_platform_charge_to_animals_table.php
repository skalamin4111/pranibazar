<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('animals', function (Blueprint $table) {
            if (!Schema::hasColumn('animals', 'estimated_meat_kg')) {
                $table->decimal('estimated_meat_kg', 8, 2)->nullable()->after('weight_mon');
            }

            if (!Schema::hasColumn('animals', 'platform_charge')) {
                $table->decimal('platform_charge', 12, 2)->nullable()->after('price');
            }
        });
    }

    public function down(): void
    {
        Schema::table('animals', function (Blueprint $table) {
            if (Schema::hasColumn('animals', 'estimated_meat_kg')) {
                $table->dropColumn('estimated_meat_kg');
            }

            if (Schema::hasColumn('animals', 'platform_charge')) {
                $table->dropColumn('platform_charge');
            }
        });
    }
};
