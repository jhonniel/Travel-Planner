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
        Schema::table('lents', function (Blueprint $table) {
            // Add payment confirmation fields
            $table->decimal('pending_payment_amount', 10, 2)->default(0.00)->after('paid_amount');
            $table->text('pending_payment_notes')->nullable()->after('pending_payment_amount');
            $table->timestamp('pending_payment_date')->nullable()->after('pending_payment_notes');
            $table->boolean('has_pending_payment')->default(false)->after('pending_payment_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lents', function (Blueprint $table) {
            $table->dropColumn([
                'pending_payment_amount',
                'pending_payment_notes',
                'pending_payment_date',
                'has_pending_payment'
            ]);
        });
    }
};
