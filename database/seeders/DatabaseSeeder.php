<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StaffPerformanceFoodRecord;
use App\Models\StaffPerformanceFoodParty;
use App\Models\StaffPerformanceFoodCash;
use App\Models\StaffPerformanceFoodCrew;
use App\Models\StaffPerformanceFoodSupply;
use App\Models\StaffPerformanceFoodDiary;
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
                'name' => 'Sabledesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+100000145',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@staff-performance-food.test'],
            [
                'name' => 'Mateo Duarte Sabledesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+1000001451',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@staff-performance-food.test'],
            [
                'name' => 'Sofia Cunha Sabledesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+1000001452',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Sabledesk',
            'legal_name' => 'Sabledesk Staff Performance Food',
            'tagline' => 'Staff Performance Food in Toronto',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Canada',
            'city' => 'Toronto',
            'currency' => 'CAD',
            'address' => '245 Queen Street, Toronto, Canada',
            'timezone' => 'America/Toronto',
            'locale' => 'en_CA',
            'company_phone' => '+100000145',
            'company_email' => 'hello@staff-performance-food.test',
            'whatsapp' => '100000145',
            'service_area' => 'Toronto, Canada',
            'tax_name' => 'HST',
            'tax_rate' => '13',
            'invoice_prefix' => 'SABL-0145',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                StaffPerformanceFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Staff Performance Food record 1 · Mateo Duarte Sabledesk · Sabledesk'],
            [
                'ticket_no' => 'Staff Performance Food record 1 · Mateo Duarte Sabledesk · Sabledesk',
                'table_code' => 'Toronto Table 1',
                'course_name' => 'Mateo Duarte Sabledesk',
                'bill_total' => 2795.00,
                'channel_name' => 'Mateo Duarte Sabledesk',
                'location_name' => 'Mateo Duarte Sabledesk'
            ]
        );
        StaffPerformanceFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Staff Performance Food record 2 · Sofia Cunha Sabledesk · Sabledesk'],
            [
                'ticket_no' => 'Staff Performance Food record 2 · Sofia Cunha Sabledesk · Sabledesk',
                'table_code' => 'Toronto Table 2',
                'course_name' => 'Sofia Cunha Sabledesk',
                'bill_total' => 2819.00,
                'channel_name' => 'Sofia Cunha Sabledesk',
                'location_name' => 'Sofia Cunha Sabledesk'
            ]
        );
        StaffPerformanceFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Staff Performance Food record 3 · Camila Duarte Sabledesk · Sabledesk'],
            [
                'ticket_no' => 'Staff Performance Food record 3 · Camila Duarte Sabledesk · Sabledesk',
                'table_code' => 'Toronto Table 3',
                'course_name' => 'Camila Duarte Sabledesk',
                'bill_total' => 2843.00,
                'channel_name' => 'Camila Duarte Sabledesk',
                'location_name' => 'Camila Duarte Sabledesk'
            ]
        );
        StaffPerformanceFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Staff Performance Food record 4 · Andre Cunha Sabledesk · Sabledesk'],
            [
                'ticket_no' => 'Staff Performance Food record 4 · Andre Cunha Sabledesk · Sabledesk',
                'table_code' => 'Toronto Table 4',
                'course_name' => 'Andre Cunha Sabledesk',
                'bill_total' => 2867.00,
                'channel_name' => 'Andre Cunha Sabledesk',
                'location_name' => 'Andre Cunha Sabledesk'
            ]
        );
        StaffPerformanceFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Staff Performance Food party 1 · Lucia Duarte Sabledesk · Sabledesk'],
            [
                'guest_name' => 'Staff Performance Food party 1 · Lucia Duarte Sabledesk · Sabledesk',
                'favourite_dish' => 'Toronto Favourite dish 1',
                'cover_count' => 57,
                'contact_name' => 'Lucia Duarte Sabledesk',
                'city_name' => 'Lucia Duarte Sabledesk',
                'sequence_no' => 57
            ]
        );
        StaffPerformanceFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Staff Performance Food party 2 · Diego Cunha Sabledesk · Sabledesk'],
            [
                'guest_name' => 'Staff Performance Food party 2 · Diego Cunha Sabledesk · Sabledesk',
                'favourite_dish' => 'Toronto Favourite dish 2',
                'cover_count' => 62,
                'contact_name' => 'Diego Cunha Sabledesk',
                'city_name' => 'Diego Cunha Sabledesk',
                'sequence_no' => 62
            ]
        );
        StaffPerformanceFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Staff Performance Food party 3 · Valentina Duarte Sabledesk · Sabledesk'],
            [
                'guest_name' => 'Staff Performance Food party 3 · Valentina Duarte Sabledesk · Sabledesk',
                'favourite_dish' => 'Toronto Favourite dish 3',
                'cover_count' => 67,
                'contact_name' => 'Valentina Duarte Sabledesk',
                'city_name' => 'Valentina Duarte Sabledesk',
                'sequence_no' => 67
            ]
        );
        StaffPerformanceFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Staff Performance Food party 4 · Noah Cunha Sabledesk · Sabledesk'],
            [
                'guest_name' => 'Staff Performance Food party 4 · Noah Cunha Sabledesk · Sabledesk',
                'favourite_dish' => 'Toronto Favourite dish 4',
                'cover_count' => 72,
                'contact_name' => 'Noah Cunha Sabledesk',
                'city_name' => 'Noah Cunha Sabledesk',
                'sequence_no' => 72
            ]
        );
        StaffPerformanceFoodCash::query()->updateOrCreate(
            ['money_title' => 'Staff Performance Food cash 1 · Isabella Duarte Sabledesk · Sabledesk'],
            [
                'money_title' => 'Staff Performance Food cash 1 · Isabella Duarte Sabledesk · Sabledesk',
                'tax_amount' => 2817.00,
                'money_state' => 'draft',
                'receipt_sent' => true,
                'late_fee' => 2817.00,
                'money_note' => 'Staff Performance Food cash 1 · Isabella Duarte Sabledesk · Sabledesk is a restaurant row for Sabledesk in Toronto, Canada. The amount on this row is 2817.00 CAD. It belongs on the Money · Sabledesk book and is not reused by another application.'
            ]
        );
        StaffPerformanceFoodCash::query()->updateOrCreate(
            ['money_title' => 'Staff Performance Food cash 2 · Leo Cunha Sabledesk · Sabledesk'],
            [
                'money_title' => 'Staff Performance Food cash 2 · Leo Cunha Sabledesk · Sabledesk',
                'tax_amount' => 2841.00,
                'money_state' => 'sent',
                'receipt_sent' => false,
                'late_fee' => 2841.00,
                'money_note' => 'Staff Performance Food cash 2 · Leo Cunha Sabledesk · Sabledesk is a restaurant row for Sabledesk in Toronto, Canada. The amount on this row is 2841.00 CAD. It belongs on the Money · Sabledesk book and is not reused by another application.'
            ]
        );
        StaffPerformanceFoodCash::query()->updateOrCreate(
            ['money_title' => 'Staff Performance Food cash 3 · Maya Duarte Sabledesk · Sabledesk'],
            [
                'money_title' => 'Staff Performance Food cash 3 · Maya Duarte Sabledesk · Sabledesk',
                'tax_amount' => 2865.00,
                'money_state' => 'partial',
                'receipt_sent' => true,
                'late_fee' => 2865.00,
                'money_note' => 'Staff Performance Food cash 3 · Maya Duarte Sabledesk · Sabledesk is a restaurant row for Sabledesk in Toronto, Canada. The amount on this row is 2865.00 CAD. It belongs on the Money · Sabledesk book and is not reused by another application.'
            ]
        );
        StaffPerformanceFoodCash::query()->updateOrCreate(
            ['money_title' => 'Staff Performance Food cash 4 · Owen Cunha Sabledesk · Sabledesk'],
            [
                'money_title' => 'Staff Performance Food cash 4 · Owen Cunha Sabledesk · Sabledesk',
                'tax_amount' => 2889.00,
                'money_state' => 'paid',
                'receipt_sent' => false,
                'late_fee' => 2889.00,
                'money_note' => 'Staff Performance Food cash 4 · Owen Cunha Sabledesk · Sabledesk is a restaurant row for Sabledesk in Toronto, Canada. The amount on this row is 2889.00 CAD. It belongs on the Money · Sabledesk book and is not reused by another application.'
            ]
        );
        StaffPerformanceFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Staff Performance Food crew 1 · Mateo Duarte Sabledesk · Sabledesk'],
            [
                'crew_name' => 'Staff Performance Food crew 1 · Mateo Duarte Sabledesk · Sabledesk',
                'hours_week' => 57,
                'station_name' => 'Mateo Duarte Sabledesk',
                'crew_note' => 'Staff Performance Food crew 1 · Mateo Duarte Sabledesk · Sabledesk is a restaurant row for Sabledesk in Toronto, Canada. The amount on this row is 2828.00 CAD. It belongs on the Crew · Toronto book and is not reused by another application.',
                'emergency_name' => 'Mateo Duarte Sabledesk',
                'language_name' => 'Mateo Duarte Sabledesk'
            ]
        );
        StaffPerformanceFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Staff Performance Food crew 2 · Sofia Cunha Sabledesk · Sabledesk'],
            [
                'crew_name' => 'Staff Performance Food crew 2 · Sofia Cunha Sabledesk · Sabledesk',
                'hours_week' => 62,
                'station_name' => 'Sofia Cunha Sabledesk',
                'crew_note' => 'Staff Performance Food crew 2 · Sofia Cunha Sabledesk · Sabledesk is a restaurant row for Sabledesk in Toronto, Canada. The amount on this row is 2852.00 CAD. It belongs on the Crew · Toronto book and is not reused by another application.',
                'emergency_name' => 'Sofia Cunha Sabledesk',
                'language_name' => 'Sofia Cunha Sabledesk'
            ]
        );
        StaffPerformanceFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Staff Performance Food crew 3 · Camila Duarte Sabledesk · Sabledesk'],
            [
                'crew_name' => 'Staff Performance Food crew 3 · Camila Duarte Sabledesk · Sabledesk',
                'hours_week' => 67,
                'station_name' => 'Camila Duarte Sabledesk',
                'crew_note' => 'Staff Performance Food crew 3 · Camila Duarte Sabledesk · Sabledesk is a restaurant row for Sabledesk in Toronto, Canada. The amount on this row is 2876.00 CAD. It belongs on the Crew · Toronto book and is not reused by another application.',
                'emergency_name' => 'Camila Duarte Sabledesk',
                'language_name' => 'Camila Duarte Sabledesk'
            ]
        );
        StaffPerformanceFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Staff Performance Food crew 4 · Andre Cunha Sabledesk · Sabledesk'],
            [
                'crew_name' => 'Staff Performance Food crew 4 · Andre Cunha Sabledesk · Sabledesk',
                'hours_week' => 72,
                'station_name' => 'Andre Cunha Sabledesk',
                'crew_note' => 'Staff Performance Food crew 4 · Andre Cunha Sabledesk · Sabledesk is a restaurant row for Sabledesk in Toronto, Canada. The amount on this row is 2900.00 CAD. It belongs on the Crew · Toronto book and is not reused by another application.',
                'emergency_name' => 'Andre Cunha Sabledesk',
                'language_name' => 'Andre Cunha Sabledesk'
            ]
        );
        StaffPerformanceFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Staff Performance Food supply 1 · Lucia Duarte Sabledesk · Sabledesk'],
            [
                'supplier_name' => 'Staff Performance Food supply 1 · Lucia Duarte Sabledesk · Sabledesk',
                'contact_name' => 'Lucia Duarte Sabledesk',
                'contract_until' => '2026-12-11',
                'quality_ok' => true,
                'tax_number' => 'Toronto Tax number 1',
                'currency_code' => 'Toronto Currency 1'
            ]
        );
        StaffPerformanceFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Staff Performance Food supply 2 · Diego Cunha Sabledesk · Sabledesk'],
            [
                'supplier_name' => 'Staff Performance Food supply 2 · Diego Cunha Sabledesk · Sabledesk',
                'contact_name' => 'Diego Cunha Sabledesk',
                'contract_until' => '2026-12-12',
                'quality_ok' => false,
                'tax_number' => 'Toronto Tax number 2',
                'currency_code' => 'Toronto Currency 2'
            ]
        );
        StaffPerformanceFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Staff Performance Food supply 3 · Valentina Duarte Sabledesk · Sabledesk'],
            [
                'supplier_name' => 'Staff Performance Food supply 3 · Valentina Duarte Sabledesk · Sabledesk',
                'contact_name' => 'Valentina Duarte Sabledesk',
                'contract_until' => '2026-12-13',
                'quality_ok' => true,
                'tax_number' => 'Toronto Tax number 3',
                'currency_code' => 'Toronto Currency 3'
            ]
        );
        StaffPerformanceFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Staff Performance Food supply 4 · Noah Cunha Sabledesk · Sabledesk'],
            [
                'supplier_name' => 'Staff Performance Food supply 4 · Noah Cunha Sabledesk · Sabledesk',
                'contact_name' => 'Noah Cunha Sabledesk',
                'contract_until' => '2026-12-14',
                'quality_ok' => false,
                'tax_number' => 'Toronto Tax number 4',
                'currency_code' => 'Toronto Currency 4'
            ]
        );
        StaffPerformanceFoodDiary::query()->updateOrCreate(
            ['owner_name' => 'Staff Performance Food diary 1 · Isabella Duarte Sabledesk · Sabledesk'],
            [
                'owner_name' => 'Staff Performance Food diary 1 · Isabella Duarte Sabledesk · Sabledesk',
                'closed_flag' => true,
                'entry_body' => 'Staff Performance Food diary 1 · Isabella Duarte Sabledesk · Sabledesk is a restaurant row for Sabledesk in Toronto, Canada. The amount on this row is 2850.00 CAD. It belongs on the Diary · Sabledesk book and is not reused by another application.',
                'severity' => 'info',
                'happened_on' => '2026-12-11',
                'happened_at' => '2026-12-11 08:15:00'
            ]
        );
        StaffPerformanceFoodDiary::query()->updateOrCreate(
            ['owner_name' => 'Staff Performance Food diary 2 · Leo Cunha Sabledesk · Sabledesk'],
            [
                'owner_name' => 'Staff Performance Food diary 2 · Leo Cunha Sabledesk · Sabledesk',
                'closed_flag' => false,
                'entry_body' => 'Staff Performance Food diary 2 · Leo Cunha Sabledesk · Sabledesk is a restaurant row for Sabledesk in Toronto, Canada. The amount on this row is 2874.00 CAD. It belongs on the Diary · Sabledesk book and is not reused by another application.',
                'severity' => 'watch',
                'happened_on' => '2026-12-12',
                'happened_at' => '2026-12-12 09:15:00'
            ]
        );
        StaffPerformanceFoodDiary::query()->updateOrCreate(
            ['owner_name' => 'Staff Performance Food diary 3 · Maya Duarte Sabledesk · Sabledesk'],
            [
                'owner_name' => 'Staff Performance Food diary 3 · Maya Duarte Sabledesk · Sabledesk',
                'closed_flag' => true,
                'entry_body' => 'Staff Performance Food diary 3 · Maya Duarte Sabledesk · Sabledesk is a restaurant row for Sabledesk in Toronto, Canada. The amount on this row is 2898.00 CAD. It belongs on the Diary · Sabledesk book and is not reused by another application.',
                'severity' => 'act',
                'happened_on' => '2026-12-13',
                'happened_at' => '2026-12-13 10:15:00'
            ]
        );
        StaffPerformanceFoodDiary::query()->updateOrCreate(
            ['owner_name' => 'Staff Performance Food diary 4 · Owen Cunha Sabledesk · Sabledesk'],
            [
                'owner_name' => 'Staff Performance Food diary 4 · Owen Cunha Sabledesk · Sabledesk',
                'closed_flag' => false,
                'entry_body' => 'Staff Performance Food diary 4 · Owen Cunha Sabledesk · Sabledesk is a restaurant row for Sabledesk in Toronto, Canada. The amount on this row is 2922.00 CAD. It belongs on the Diary · Sabledesk book and is not reused by another application.',
                'severity' => 'stop',
                'happened_on' => '2026-12-14',
                'happened_at' => '2026-12-14 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'staff-performance-food-open'],
            [
                'title' => 'How Sabledesk opens Staff Performance Food',
                'excerpt' => 'Staff Performance Food is the operating desk Sabledesk uses in Toronto for restaurant work: customers, stock, money, and the people on the kitchen.',
                'body' => 'Sabledesk in Toronto runs Staff Performance Food from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'staff-performance-food-monday'],
            [
                'title' => 'Staff Performance Food Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Staff Performance Food, then Money · Sabledesk, then Diary · Sabledesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
