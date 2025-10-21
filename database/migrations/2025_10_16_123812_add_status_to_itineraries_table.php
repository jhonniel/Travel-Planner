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
        Schema::table('itineraries', function (Blueprint $table) {
            $table->enum('status', ['planned', 'completed', 'skipped', 'missed'])->default('planned')->after('order');
            $table->timestamp('status_updated_at')->nullable()->after('status');
            $table->foreignId('status_updated_by')->nullable()->constrained('users')->onDelete('set null')->after('status_updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('itineraries', function (Blueprint $table) {
            $table->dropForeign(['status_updated_by']);
            $table->dropColumn(['status', 'status_updated_at', 'status_updated_by']);
        });
    }
};
