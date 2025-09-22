<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::set('default_commission_fee_per_box', 2500, 'number', 'Default commission fee per box (max 5000)');
        Setting::set('company_name', 'Your Company Name', 'string', 'Company name for invoices');
        Setting::set('company_address', 'Your Company Address', 'string', 'Company address for invoices');
        Setting::set('company_phone', 'Your Company Phone', 'string', 'Company phone for invoices');
    }
}
