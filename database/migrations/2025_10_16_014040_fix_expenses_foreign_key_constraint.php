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
        Schema::table('expenses', function (Blueprint $table) {
            // Drop the incorrect foreign key constraint
            $table->dropForeign(['travel_id']);

            // Add the correct foreign key constraint
            $table->foreign('travel_id')->references('id')->on('travels')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            // Drop the correct foreign key constraint
            $table->dropForeign(['travel_id']);

            // Add back the incorrect foreign key constraint (for rollback)
            $table->foreign('travel_id')->references('id')->on('travel')->onDelete('cascade');
        });
    }
};
