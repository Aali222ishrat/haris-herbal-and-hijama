<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WebsiteSetting;

class WebsiteSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        WebsiteSetting::firstOrCreate(
            ['id' => 1],
            [

                // General
                'site_name' => 'Haris Herbal',
                'site_email' => 'info@example.com',
                'phone' => '+92 300 1234567',
                'whatsapp' => '+92 300 1234567',
                'address' => 'Pakistan',

                // Social Links
                'facebook' => '#',
                'facebook2' => '#',
                'instagram' => '#',
                'youtube' => '#',
                'linkedin' => '#',
                'twitter' => '#',

                // Payment
                'jazzcash_number' => '',
                'easypaisa_number' => '',
                'bank_name' => '',
                'account_title' => '',
                'account_number' => '',
                'iban' => '',
            ]
        );
    }
}