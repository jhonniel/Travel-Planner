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
        // Drop the existing foreign key constraint that references the wrong table
        Schema::table('messages', function (Blueprint $table) {
            $table->dropForeign(['travel_id']);
        });

        // Re-add the foreign key constraint with the correct table reference
        Schema::table('messages', function (Blueprint $table) {
            $table->foreign('travel_id')->references('id')->on('travels')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop the correct foreign key constraint
        Schema::table('messages', function (Blueprint $table) {
            $table->dropForeign(['travel_id']);
        });

        // Re-add the incorrect foreign key constraint (for rollback)
        Schema::table('messages', function (Blueprint $table) {
            $table->foreign('travel_id')->references('id')->on('travel')->onDelete('cascade');
        });
    }
};
