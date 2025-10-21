<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class SystemSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Set default currency
        SystemSetting::setDefaultCurrency('USD');

        // Add other system settings as needed
        SystemSetting::set('app_name', 'Travel Planner', 'string', 'Application name');
        SystemSetting::set('max_travel_participants', '10', 'number', 'Maximum number of participants per travel');
        SystemSetting::set('max_file_size', '10240', 'number', 'Maximum file upload size in KB');
    }
}
