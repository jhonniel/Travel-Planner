<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\SystemSetting;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $defaultCurrency = SystemSetting::getDefaultCurrency();

        // Update existing expenses to use system default currency
        DB::table('expenses')
            ->whereNull('currency')
            ->orWhere('currency', '')
            ->update(['currency' => $defaultCurrency]);

        // Update existing itineraries to use system default currency
        DB::table('itineraries')
            ->whereNull('currency')
            ->orWhere('currency', '')
            ->update(['currency' => $defaultCurrency]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No need to reverse this migration
    }
};
