<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('animals', function (Blueprint $table) {
            $table->string('unique_id')->nullable()->unique()->after('id');
            $table->unsignedBigInteger('farmer_id')->nullable()->after('category_id');

            $table->foreign('farmer_id')->references('id')->on('farmers')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('animals', function (Blueprint $table) {
            $table->dropForeign(['farmer_id']);
            $table->dropColumn(['unique_id', 'farmer_id']);
        });
    }
};
