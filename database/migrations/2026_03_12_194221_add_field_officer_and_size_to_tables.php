<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update the role enum on users to add 'field_officer'
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('user','field_officer','admin') NOT NULL DEFAULT 'user'");

        // Add extra fields to animals for field officer assessments
        Schema::table('animals', function (Blueprint $table) {
            $table->string('size')->nullable()->after('weight_kg');         // e.g. Small, Medium, Large
            $table->string('body_color')->nullable()->after('size');        // e.g. Black, White, Mixed
            $table->string('health_condition')->nullable()->after('body_color'); // e.g. Lean, Medium, Fattened
        });
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('user','admin') NOT NULL DEFAULT 'user'");

        Schema::table('animals', function (Blueprint $table) {
            $table->dropColumn(['size', 'body_color', 'health_condition']);
        });
    }
};
