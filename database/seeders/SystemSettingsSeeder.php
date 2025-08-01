<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SystemSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            [
                'key' => 'app_name',
                'value' => 'ACME CSR Platform',
                'type' => 'string',
                'description' => 'Application name displayed to users',
                'is_public' => true,
            ],
            [
                'key' => 'company_name',
                'value' => 'ACME Corp',
                'type' => 'string',
                'description' => 'Company name',
                'is_public' => true,
            ],
            [
                'key' => 'max_campaign_duration_days',
                'value' => '365',
                'type' => 'integer',
                'description' => 'Maximum duration for campaigns in days',
                'is_public' => false,
            ],
            [
                'key' => 'min_donation_amount',
                'value' => '5.00',
                'type' => 'decimal',
                'description' => 'Minimum donation amount',
                'is_public' => true,
            ],
            [
                'key' => 'max_donation_amount',
                'value' => '10000.00',
                'type' => 'decimal',
                'description' => 'Maximum donation amount per transaction',
                'is_public' => true,
            ],
            [
                'key' => 'campaign_approval_required',
                'value' => 'true',
                'type' => 'boolean',
                'description' => 'Whether campaigns require admin approval',
                'is_public' => false,
            ],
            [
                'key' => 'featured_campaigns_limit',
                'value' => '6',
                'type' => 'integer',
                'description' => 'Maximum number of featured campaigns on homepage',
                'is_public' => false,
            ],
            [
                'key' => 'payment_gateway',
                'value' => 'stripe',
                'type' => 'string',
                'description' => 'Default payment gateway',
                'is_public' => false,
            ],
            [
                'key' => 'email_notifications_enabled',
                'value' => 'true',
                'type' => 'boolean',
                'description' => 'Enable email notifications',
                'is_public' => false,
            ],
            [
                'key' => 'maintenance_mode',
                'value' => 'false',
                'type' => 'boolean',
                'description' => 'Enable maintenance mode',
                'is_public' => true,
            ],
        ];

        foreach ($settings as $setting) {
            DB::table('system_settings')->updateOrInsert(
                ['key' => $setting['key']],
                array_merge($setting, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
