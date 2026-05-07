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
        // Add survey_officer to ENUM
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('user','field_officer','admin','survey_officer') NOT NULL DEFAULT 'user'");
        
        // Update existing records
        \Illuminate\Support\Facades\DB::table('users')->where('role', 'field_officer')->update(['role' => 'survey_officer']);
        
        // Remove field_officer from ENUM
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('user','survey_officer','admin') NOT NULL DEFAULT 'user'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Re-add field_officer to ENUM
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('user','survey_officer','admin','field_officer') NOT NULL DEFAULT 'user'");
        
        // Revert records
        \Illuminate\Support\Facades\DB::table('users')->where('role', 'survey_officer')->update(['role' => 'field_officer']);
        
        // Remove survey_officer from ENUM
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('user','field_officer','admin') NOT NULL DEFAULT 'user'");
    }
};
