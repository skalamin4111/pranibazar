<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('animals', function (Blueprint $table) {
            if (!Schema::hasColumn('animals', 'teeth_count')) {
                $table->unsignedTinyInteger('teeth_count')->nullable()->after('age_months');
            }

            if (!Schema::hasColumn('animals', 'length')) {
                $table->decimal('length', 8, 2)->nullable()->after('teeth_count');
            }

            if (!Schema::hasColumn('animals', 'chest_girth')) {
                $table->decimal('chest_girth', 8, 2)->nullable()->after('length');
            }

            if (!Schema::hasColumn('animals', 'weight_mon')) {
                $table->decimal('weight_mon', 8, 2)->nullable()->after('weight_kg');
            }

            if (!Schema::hasColumn('animals', 'estimated_meat_kg')) {
                $table->decimal('estimated_meat_kg', 8, 2)->nullable()->after('weight_mon');
            }

            if (!Schema::hasColumn('animals', 'platform_charge')) {
                $table->decimal('platform_charge', 12, 2)->nullable()->after('price');
            }

            if (!Schema::hasColumn('animals', 'farmer_agreed_platform_charge')) {
                $table->boolean('farmer_agreed_platform_charge')->nullable()->after('farmer_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('animals', function (Blueprint $table) {
            $table->dropColumn([
                'teeth_count',
                'length',
                'chest_girth',
                'weight_mon',
                'estimated_meat_kg',
                'platform_charge',
                'farmer_agreed_platform_charge',
            ]);
        });
    }
};
