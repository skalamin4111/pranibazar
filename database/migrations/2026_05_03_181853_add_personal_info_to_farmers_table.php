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
        Schema::table('farmers', function (Blueprint $table) {
            $table->string('fathers_name')->nullable()->after('name');
            $table->string('mothers_name')->nullable()->after('fathers_name');
            $table->date('date_of_birth')->nullable()->after('mothers_name');
            $table->text('address')->nullable()->after('date_of_birth');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('farmers', function (Blueprint $table) {
            $table->dropColumn(['fathers_name', 'mothers_name', 'date_of_birth', 'address']);
        });
    }
};
