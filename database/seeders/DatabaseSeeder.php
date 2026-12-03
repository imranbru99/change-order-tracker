<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ChangeOrderTrackerRecord;
use App\Models\ChangeOrderTrackerParty;
use App\Models\ChangeOrderTrackerCash;
use App\Models\ChangeOrderTrackerCrew;
use App\Models\ChangeOrderTrackerSupply;
use App\Models\ChangeOrderTrackerDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Pebbleforge Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5600000242',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@change-order-tracker.test'],
            [
                'name' => 'Mateo Costa Pebbleforge',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+56000002421',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@change-order-tracker.test'],
            [
                'name' => 'Sofia Almeida Pebbleforge',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+56000002422',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pebbleforge',
            'legal_name' => 'Pebbleforge Change Order Tracker',
            'tagline' => 'Change Order Tracker in Santiago',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Chile',
            'city' => 'Santiago',
            'currency' => 'CLP',
            'address' => '342 Avenida Providencia, Santiago, Chile',
            'timezone' => 'America/Santiago',
            'locale' => 'es_CL',
            'company_phone' => '+5600000242',
            'company_email' => 'hello@change-order-tracker.test',
            'whatsapp' => '5600000242',
            'service_area' => 'Santiago, Chile',
            'tax_name' => 'IVA',
            'tax_rate' => '19',
            'invoice_prefix' => 'PEBB-0242',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ChangeOrderTrackerRecord::query()->updateOrCreate(
            ['job_code' => 'Change Order Tracker record 1 · Mateo Costa Pebbleforge · Pebbleforge'],
            [
                'job_code' => 'Change Order Tracker record 1 · Mateo Costa Pebbleforge · Pebbleforge',
                'site_name' => 'Mateo Costa Pebbleforge',
                'percent_done' => 64,
                'quantity_count' => 64,
                'external_ref' => 'Santiago External reference 1',
                'sequence_no' => 64
            ]
        );
        ChangeOrderTrackerRecord::query()->updateOrCreate(
            ['job_code' => 'Change Order Tracker record 2 · Sofia Almeida Pebbleforge · Pebbleforge'],
            [
                'job_code' => 'Change Order Tracker record 2 · Sofia Almeida Pebbleforge · Pebbleforge',
                'site_name' => 'Sofia Almeida Pebbleforge',
                'percent_done' => 69,
                'quantity_count' => 69,
                'external_ref' => 'Santiago External reference 2',
                'sequence_no' => 69
            ]
        );
        ChangeOrderTrackerRecord::query()->updateOrCreate(
            ['job_code' => 'Change Order Tracker record 3 · Camila Costa Pebbleforge · Pebbleforge'],
            [
                'job_code' => 'Change Order Tracker record 3 · Camila Costa Pebbleforge · Pebbleforge',
                'site_name' => 'Camila Costa Pebbleforge',
                'percent_done' => 74,
                'quantity_count' => 74,
                'external_ref' => 'Santiago External reference 3',
                'sequence_no' => 74
            ]
        );
        ChangeOrderTrackerRecord::query()->updateOrCreate(
            ['job_code' => 'Change Order Tracker record 4 · Andre Almeida Pebbleforge · Pebbleforge'],
            [
                'job_code' => 'Change Order Tracker record 4 · Andre Almeida Pebbleforge · Pebbleforge',
                'site_name' => 'Andre Almeida Pebbleforge',
                'percent_done' => 79,
                'quantity_count' => 79,
                'external_ref' => 'Santiago External reference 4',
                'sequence_no' => 79
            ]
        );
        ChangeOrderTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Change Order Tracker party 1 · Lucia Costa Pebbleforge · Pebbleforge'],
            [
                'account_name' => 'Change Order Tracker party 1 · Lucia Costa Pebbleforge · Pebbleforge',
                'contact_name' => 'Lucia Costa Pebbleforge',
                'city_name' => 'Lucia Costa Pebbleforge',
                'window_start' => '2026-12-27 08:15:00',
                'approved_flag' => true,
                'source_name' => 'Lucia Costa Pebbleforge'
            ]
        );
        ChangeOrderTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Change Order Tracker party 2 · Diego Almeida Pebbleforge · Pebbleforge'],
            [
                'account_name' => 'Change Order Tracker party 2 · Diego Almeida Pebbleforge · Pebbleforge',
                'contact_name' => 'Diego Almeida Pebbleforge',
                'city_name' => 'Diego Almeida Pebbleforge',
                'window_start' => '2026-12-01 09:15:00',
                'approved_flag' => false,
                'source_name' => 'Diego Almeida Pebbleforge'
            ]
        );
        ChangeOrderTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Change Order Tracker party 3 · Valentina Costa Pebbleforge · Pebbleforge'],
            [
                'account_name' => 'Change Order Tracker party 3 · Valentina Costa Pebbleforge · Pebbleforge',
                'contact_name' => 'Valentina Costa Pebbleforge',
                'city_name' => 'Valentina Costa Pebbleforge',
                'window_start' => '2026-12-02 10:15:00',
                'approved_flag' => true,
                'source_name' => 'Valentina Costa Pebbleforge'
            ]
        );
        ChangeOrderTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Change Order Tracker party 4 · Noah Almeida Pebbleforge · Pebbleforge'],
            [
                'account_name' => 'Change Order Tracker party 4 · Noah Almeida Pebbleforge · Pebbleforge',
                'contact_name' => 'Noah Almeida Pebbleforge',
                'city_name' => 'Noah Almeida Pebbleforge',
                'window_start' => '2026-12-03 11:15:00',
                'approved_flag' => false,
                'source_name' => 'Noah Almeida Pebbleforge'
            ]
        );
        ChangeOrderTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Change Order Tracker cash 1 · Isabella Costa Pebbleforge · Pebbleforge'],
            [
                'payer_name' => 'Change Order Tracker cash 1 · Isabella Costa Pebbleforge · Pebbleforge',
                'net_amount' => 4660.00,
                'paid_amount' => 4660.00,
                'method_name' => 'cash',
                'late_fee' => 4660.00,
                'money_note' => 'Change Order Tracker cash 1 · Isabella Costa Pebbleforge · Pebbleforge is a construction row for Pebbleforge in Santiago, Chile. The amount on this row is 4660.00 CLP. It belongs on the Money · Pebbleforge book and is not reused by another application.'
            ]
        );
        ChangeOrderTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Change Order Tracker cash 2 · Leo Almeida Pebbleforge · Pebbleforge'],
            [
                'payer_name' => 'Change Order Tracker cash 2 · Leo Almeida Pebbleforge · Pebbleforge',
                'net_amount' => 4684.00,
                'paid_amount' => 4684.00,
                'method_name' => 'card',
                'late_fee' => 4684.00,
                'money_note' => 'Change Order Tracker cash 2 · Leo Almeida Pebbleforge · Pebbleforge is a construction row for Pebbleforge in Santiago, Chile. The amount on this row is 4684.00 CLP. It belongs on the Money · Pebbleforge book and is not reused by another application.'
            ]
        );
        ChangeOrderTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Change Order Tracker cash 3 · Maya Costa Pebbleforge · Pebbleforge'],
            [
                'payer_name' => 'Change Order Tracker cash 3 · Maya Costa Pebbleforge · Pebbleforge',
                'net_amount' => 4708.00,
                'paid_amount' => 4708.00,
                'method_name' => 'transfer',
                'late_fee' => 4708.00,
                'money_note' => 'Change Order Tracker cash 3 · Maya Costa Pebbleforge · Pebbleforge is a construction row for Pebbleforge in Santiago, Chile. The amount on this row is 4708.00 CLP. It belongs on the Money · Pebbleforge book and is not reused by another application.'
            ]
        );
        ChangeOrderTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Change Order Tracker cash 4 · Owen Almeida Pebbleforge · Pebbleforge'],
            [
                'payer_name' => 'Change Order Tracker cash 4 · Owen Almeida Pebbleforge · Pebbleforge',
                'net_amount' => 4732.00,
                'paid_amount' => 4732.00,
                'method_name' => 'credit',
                'late_fee' => 4732.00,
                'money_note' => 'Change Order Tracker cash 4 · Owen Almeida Pebbleforge · Pebbleforge is a construction row for Pebbleforge in Santiago, Chile. The amount on this row is 4732.00 CLP. It belongs on the Money · Pebbleforge book and is not reused by another application.'
            ]
        );
        ChangeOrderTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Change Order Tracker crew 1 · Mateo Costa Pebbleforge · Pebbleforge'],
            [
                'role_title' => 'Change Order Tracker crew 1 · Mateo Costa Pebbleforge · Pebbleforge',
                'phone_no' => 'Santiago Phone 1',
                'station_name' => 'Mateo Costa Pebbleforge',
                'review_on' => '2026-12-27',
                'overtime_ok' => true,
                'emergency_name' => 'Mateo Costa Pebbleforge'
            ]
        );
        ChangeOrderTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Change Order Tracker crew 2 · Sofia Almeida Pebbleforge · Pebbleforge'],
            [
                'role_title' => 'Change Order Tracker crew 2 · Sofia Almeida Pebbleforge · Pebbleforge',
                'phone_no' => 'Santiago Phone 2',
                'station_name' => 'Sofia Almeida Pebbleforge',
                'review_on' => '2026-12-01',
                'overtime_ok' => false,
                'emergency_name' => 'Sofia Almeida Pebbleforge'
            ]
        );
        ChangeOrderTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Change Order Tracker crew 3 · Camila Costa Pebbleforge · Pebbleforge'],
            [
                'role_title' => 'Change Order Tracker crew 3 · Camila Costa Pebbleforge · Pebbleforge',
                'phone_no' => 'Santiago Phone 3',
                'station_name' => 'Camila Costa Pebbleforge',
                'review_on' => '2026-12-02',
                'overtime_ok' => true,
                'emergency_name' => 'Camila Costa Pebbleforge'
            ]
        );
        ChangeOrderTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Change Order Tracker crew 4 · Andre Almeida Pebbleforge · Pebbleforge'],
            [
                'role_title' => 'Change Order Tracker crew 4 · Andre Almeida Pebbleforge · Pebbleforge',
                'phone_no' => 'Santiago Phone 4',
                'station_name' => 'Andre Almeida Pebbleforge',
                'review_on' => '2026-12-03',
                'overtime_ok' => false,
                'emergency_name' => 'Andre Almeida Pebbleforge'
            ]
        );
        ChangeOrderTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Change Order Tracker supply 1 · Lucia Costa Pebbleforge · Pebbleforge'],
            [
                'item_name' => 'Change Order Tracker supply 1 · Lucia Costa Pebbleforge · Pebbleforge',
                'lead_days' => 64,
                'next_delivery' => '2026-12-27',
                'quality_ok' => true,
                'supply_note' => 'Change Order Tracker supply 1 · Lucia Costa Pebbleforge · Pebbleforge is a construction row for Pebbleforge in Santiago, Chile. The amount on this row is 4682.00 CLP. It belongs on the Suppliers · Change Order Tracker book and is not reused by another application.',
                'currency_code' => 'Santiago Currency 1'
            ]
        );
        ChangeOrderTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Change Order Tracker supply 2 · Diego Almeida Pebbleforge · Pebbleforge'],
            [
                'item_name' => 'Change Order Tracker supply 2 · Diego Almeida Pebbleforge · Pebbleforge',
                'lead_days' => 69,
                'next_delivery' => '2026-12-01',
                'quality_ok' => false,
                'supply_note' => 'Change Order Tracker supply 2 · Diego Almeida Pebbleforge · Pebbleforge is a construction row for Pebbleforge in Santiago, Chile. The amount on this row is 4706.00 CLP. It belongs on the Suppliers · Change Order Tracker book and is not reused by another application.',
                'currency_code' => 'Santiago Currency 2'
            ]
        );
        ChangeOrderTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Change Order Tracker supply 3 · Valentina Costa Pebbleforge · Pebbleforge'],
            [
                'item_name' => 'Change Order Tracker supply 3 · Valentina Costa Pebbleforge · Pebbleforge',
                'lead_days' => 74,
                'next_delivery' => '2026-12-02',
                'quality_ok' => true,
                'supply_note' => 'Change Order Tracker supply 3 · Valentina Costa Pebbleforge · Pebbleforge is a construction row for Pebbleforge in Santiago, Chile. The amount on this row is 4730.00 CLP. It belongs on the Suppliers · Change Order Tracker book and is not reused by another application.',
                'currency_code' => 'Santiago Currency 3'
            ]
        );
        ChangeOrderTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Change Order Tracker supply 4 · Noah Almeida Pebbleforge · Pebbleforge'],
            [
                'item_name' => 'Change Order Tracker supply 4 · Noah Almeida Pebbleforge · Pebbleforge',
                'lead_days' => 79,
                'next_delivery' => '2026-12-03',
                'quality_ok' => false,
                'supply_note' => 'Change Order Tracker supply 4 · Noah Almeida Pebbleforge · Pebbleforge is a construction row for Pebbleforge in Santiago, Chile. The amount on this row is 4754.00 CLP. It belongs on the Suppliers · Change Order Tracker book and is not reused by another application.',
                'currency_code' => 'Santiago Currency 4'
            ]
        );
        ChangeOrderTrackerDiary::query()->updateOrCreate(
            ['next_step' => 'Change Order Tracker diary 1 · Isabella Costa Pebbleforge · Pebbleforge'],
            [
                'next_step' => 'Change Order Tracker diary 1 · Isabella Costa Pebbleforge · Pebbleforge',
                'diary_note' => 'Change Order Tracker diary 1 · Isabella Costa Pebbleforge · Pebbleforge is a construction row for Pebbleforge in Santiago, Chile. The amount on this row is 4693.00 CLP. It belongs on the Diary · Pebbleforge book and is not reused by another application.',
                'happened_on' => '2026-12-27',
                'follow_up_on' => '2026-12-27',
                'cost_impact' => 4693.00,
                'public_flag' => true
            ]
        );
        ChangeOrderTrackerDiary::query()->updateOrCreate(
            ['next_step' => 'Change Order Tracker diary 2 · Leo Almeida Pebbleforge · Pebbleforge'],
            [
                'next_step' => 'Change Order Tracker diary 2 · Leo Almeida Pebbleforge · Pebbleforge',
                'diary_note' => 'Change Order Tracker diary 2 · Leo Almeida Pebbleforge · Pebbleforge is a construction row for Pebbleforge in Santiago, Chile. The amount on this row is 4717.00 CLP. It belongs on the Diary · Pebbleforge book and is not reused by another application.',
                'happened_on' => '2026-12-01',
                'follow_up_on' => '2026-12-01',
                'cost_impact' => 4717.00,
                'public_flag' => false
            ]
        );
        ChangeOrderTrackerDiary::query()->updateOrCreate(
            ['next_step' => 'Change Order Tracker diary 3 · Maya Costa Pebbleforge · Pebbleforge'],
            [
                'next_step' => 'Change Order Tracker diary 3 · Maya Costa Pebbleforge · Pebbleforge',
                'diary_note' => 'Change Order Tracker diary 3 · Maya Costa Pebbleforge · Pebbleforge is a construction row for Pebbleforge in Santiago, Chile. The amount on this row is 4741.00 CLP. It belongs on the Diary · Pebbleforge book and is not reused by another application.',
                'happened_on' => '2026-12-02',
                'follow_up_on' => '2026-12-02',
                'cost_impact' => 4741.00,
                'public_flag' => true
            ]
        );
        ChangeOrderTrackerDiary::query()->updateOrCreate(
            ['next_step' => 'Change Order Tracker diary 4 · Owen Almeida Pebbleforge · Pebbleforge'],
            [
                'next_step' => 'Change Order Tracker diary 4 · Owen Almeida Pebbleforge · Pebbleforge',
                'diary_note' => 'Change Order Tracker diary 4 · Owen Almeida Pebbleforge · Pebbleforge is a construction row for Pebbleforge in Santiago, Chile. The amount on this row is 4765.00 CLP. It belongs on the Diary · Pebbleforge book and is not reused by another application.',
                'happened_on' => '2026-12-03',
                'follow_up_on' => '2026-12-03',
                'cost_impact' => 4765.00,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'change-order-tracker-open'],
            [
                'title' => 'How Pebbleforge opens Change Order Tracker',
                'excerpt' => 'In Santiago, Pebbleforge runs Change Order Tracker as the daily book of the site, from the first quote to the paid invoice.',
                'body' => 'Pebbleforge in Santiago runs Change Order Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'change-order-tracker-monday'],
            [
                'title' => 'Change Order Tracker Monday checklist',
                'category' => 'construction',
                'body' => 'Open Change Order Tracker, then Money · Pebbleforge, then Diary · Pebbleforge. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
