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
        Schema::create('custom_currencies', function (Blueprint $table) {
            $table->id();
            $table->string('code', 3)->unique(); // ISO 4217 currency code
            $table->string('name'); // Currency name
            $table->string('symbol'); // Currency symbol
            $table->string('locale', 10)->nullable(); // Locale for formatting (e.g., 'en_US', 'fr_FR')
            $table->integer('decimal_places')->default(2); // Number of decimal places
            $table->boolean('is_active')->default(true); // Whether currency is active
            $table->text('description')->nullable(); // Description of the currency
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custom_currencies');
    }
};
