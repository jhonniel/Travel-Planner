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
        Schema::table('system_settings', function (Blueprint $table) {
            $table->string('system_name')->default('Travel Planner')->after('id');
            $table->string('system_logo')->nullable()->after('system_name');
            $table->string('system_icon')->nullable()->after('system_logo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('system_settings', function (Blueprint $table) {
            $table->dropColumn(['system_name', 'system_logo', 'system_icon']);
        });
    }
};
