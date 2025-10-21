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
            $table->boolean('imported_as_expense')->default(false)->after('estimated_cost');
            $table->foreignId('imported_expense_id')->nullable()->constrained('expenses')->onDelete('set null')->after('imported_as_expense');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('itineraries', function (Blueprint $table) {
            $table->dropForeign(['imported_expense_id']);
            $table->dropColumn(['imported_as_expense', 'imported_expense_id']);
        });
    }
};
