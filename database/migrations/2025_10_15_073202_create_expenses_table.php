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
            $table->foreignId('payer_id')->constrained('users')->after('amount');
            $table->enum('split_type', ['equal', 'per_person', 'custom'])->default('equal')->after('payer_id');
            $table->json('split_meta')->nullable()->after('split_type');
            $table->text('notes')->nullable()->after('split_meta');
            $table->foreignId('created_by')->constrained('users')->after('notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropColumn(['payer_id', 'split_type', 'split_meta', 'notes', 'created_by']);
        });
    }
};
