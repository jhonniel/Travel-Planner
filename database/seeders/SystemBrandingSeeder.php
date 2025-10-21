<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SystemSetting;

class SystemBrandingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Set up initial system branding
        SystemSetting::setSystemBranding(
            'Travel Planner', // system_name
            null, // system_logo (will be null initially)
            null  // system_icon (will be null initially)
        );

        // Set up default currency if not exists
        if (!SystemSetting::where('key', 'default_currency')->exists()) {
            SystemSetting::setDefaultCurrency('USD');
        }
    }
}
