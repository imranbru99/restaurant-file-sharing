<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RestaurantFileSharingRecord;
use App\Models\RestaurantFileSharingParty;
use App\Models\RestaurantFileSharingCash;
use App\Models\RestaurantFileSharingCrew;
use App\Models\RestaurantFileSharingSupply;
use App\Models\RestaurantFileSharingDiary;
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
                'name' => 'Timberdesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5200000146',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@restaurant-file-sharing.test'],
            [
                'name' => 'Mateo Pereira Timberdesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+52000001461',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@restaurant-file-sharing.test'],
            [
                'name' => 'Sofia Silva Timberdesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+52000001462',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Timberdesk',
            'legal_name' => 'Timberdesk Restaurant File Sharing',
            'tagline' => 'Restaurant File Sharing in Mexico City',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Mexico',
            'city' => 'Mexico City',
            'currency' => 'MXN',
            'address' => '246 Avenida Reforma, Mexico City, Mexico',
            'timezone' => 'America/Mexico_City',
            'locale' => 'es_MX',
            'company_phone' => '+5200000146',
            'company_email' => 'hello@restaurant-file-sharing.test',
            'whatsapp' => '5200000146',
            'service_area' => 'Mexico City, Mexico',
            'tax_name' => 'IVA',
            'tax_rate' => '16',
            'invoice_prefix' => 'TIMB-0146',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RestaurantFileSharingRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant File Sharing record 1 · Mateo Pereira Timberdesk · Timberdesk'],
            [
                'ticket_no' => 'Restaurant File Sharing record 1 · Mateo Pereira Timberdesk · Timberdesk',
                'table_code' => 'Mexico City Table 1',
                'course_name' => 'Mateo Pereira Timberdesk',
                'bill_total' => 2814.00,
                'location_name' => 'Mateo Pereira Timberdesk',
                'window_start' => '2026-12-12 08:15:00'
            ]
        );
        RestaurantFileSharingRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant File Sharing record 2 · Sofia Silva Timberdesk · Timberdesk'],
            [
                'ticket_no' => 'Restaurant File Sharing record 2 · Sofia Silva Timberdesk · Timberdesk',
                'table_code' => 'Mexico City Table 2',
                'course_name' => 'Sofia Silva Timberdesk',
                'bill_total' => 2838.00,
                'location_name' => 'Sofia Silva Timberdesk',
                'window_start' => '2026-12-13 09:15:00'
            ]
        );
        RestaurantFileSharingRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant File Sharing record 3 · Camila Pereira Timberdesk · Timberdesk'],
            [
                'ticket_no' => 'Restaurant File Sharing record 3 · Camila Pereira Timberdesk · Timberdesk',
                'table_code' => 'Mexico City Table 3',
                'course_name' => 'Camila Pereira Timberdesk',
                'bill_total' => 2862.00,
                'location_name' => 'Camila Pereira Timberdesk',
                'window_start' => '2026-12-14 10:15:00'
            ]
        );
        RestaurantFileSharingRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant File Sharing record 4 · Andre Silva Timberdesk · Timberdesk'],
            [
                'ticket_no' => 'Restaurant File Sharing record 4 · Andre Silva Timberdesk · Timberdesk',
                'table_code' => 'Mexico City Table 4',
                'course_name' => 'Andre Silva Timberdesk',
                'bill_total' => 2886.00,
                'location_name' => 'Andre Silva Timberdesk',
                'window_start' => '2026-12-15 11:15:00'
            ]
        );
        RestaurantFileSharingParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant File Sharing party 1 · Lucia Pereira Timberdesk · Timberdesk'],
            [
                'guest_name' => 'Restaurant File Sharing party 1 · Lucia Pereira Timberdesk · Timberdesk',
                'favourite_dish' => 'Mexico City Favourite dish 1',
                'cover_count' => 58,
                'contact_name' => 'Lucia Pereira Timberdesk',
                'open_balance' => 2825.00,
                'balance_due' => 2825.00
            ]
        );
        RestaurantFileSharingParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant File Sharing party 2 · Diego Silva Timberdesk · Timberdesk'],
            [
                'guest_name' => 'Restaurant File Sharing party 2 · Diego Silva Timberdesk · Timberdesk',
                'favourite_dish' => 'Mexico City Favourite dish 2',
                'cover_count' => 63,
                'contact_name' => 'Diego Silva Timberdesk',
                'open_balance' => 2849.00,
                'balance_due' => 2849.00
            ]
        );
        RestaurantFileSharingParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant File Sharing party 3 · Valentina Pereira Timberdesk · Timberdesk'],
            [
                'guest_name' => 'Restaurant File Sharing party 3 · Valentina Pereira Timberdesk · Timberdesk',
                'favourite_dish' => 'Mexico City Favourite dish 3',
                'cover_count' => 68,
                'contact_name' => 'Valentina Pereira Timberdesk',
                'open_balance' => 2873.00,
                'balance_due' => 2873.00
            ]
        );
        RestaurantFileSharingParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant File Sharing party 4 · Noah Silva Timberdesk · Timberdesk'],
            [
                'guest_name' => 'Restaurant File Sharing party 4 · Noah Silva Timberdesk · Timberdesk',
                'favourite_dish' => 'Mexico City Favourite dish 4',
                'cover_count' => 73,
                'contact_name' => 'Noah Silva Timberdesk',
                'open_balance' => 2897.00,
                'balance_due' => 2897.00
            ]
        );
        RestaurantFileSharingCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant File Sharing cash 1 · Isabella Pereira Timberdesk · Timberdesk'],
            [
                'money_title' => 'Restaurant File Sharing cash 1 · Isabella Pereira Timberdesk · Timberdesk',
                'tax_amount' => 2836.00,
                'reference_code' => 'Mexico City Reference 1',
                'receipt_sent' => true,
                'currency_code' => 'Mexico City Currency 1',
                'approved_flag' => true
            ]
        );
        RestaurantFileSharingCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant File Sharing cash 2 · Leo Silva Timberdesk · Timberdesk'],
            [
                'money_title' => 'Restaurant File Sharing cash 2 · Leo Silva Timberdesk · Timberdesk',
                'tax_amount' => 2860.00,
                'reference_code' => 'Mexico City Reference 2',
                'receipt_sent' => false,
                'currency_code' => 'Mexico City Currency 2',
                'approved_flag' => false
            ]
        );
        RestaurantFileSharingCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant File Sharing cash 3 · Maya Pereira Timberdesk · Timberdesk'],
            [
                'money_title' => 'Restaurant File Sharing cash 3 · Maya Pereira Timberdesk · Timberdesk',
                'tax_amount' => 2884.00,
                'reference_code' => 'Mexico City Reference 3',
                'receipt_sent' => true,
                'currency_code' => 'Mexico City Currency 3',
                'approved_flag' => true
            ]
        );
        RestaurantFileSharingCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant File Sharing cash 4 · Owen Silva Timberdesk · Timberdesk'],
            [
                'money_title' => 'Restaurant File Sharing cash 4 · Owen Silva Timberdesk · Timberdesk',
                'tax_amount' => 2908.00,
                'reference_code' => 'Mexico City Reference 4',
                'receipt_sent' => false,
                'currency_code' => 'Mexico City Currency 4',
                'approved_flag' => false
            ]
        );
        RestaurantFileSharingCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant File Sharing crew 1 · Mateo Pereira Timberdesk · Timberdesk'],
            [
                'crew_name' => 'Restaurant File Sharing crew 1 · Mateo Pereira Timberdesk · Timberdesk',
                'hours_week' => 58,
                'skill_name' => 'Mateo Pereira Timberdesk',
                'badge_code' => 'Mexico City Badge 1',
                'crew_note' => 'Restaurant File Sharing crew 1 · Mateo Pereira Timberdesk · Timberdesk is a restaurant row for Timberdesk in Mexico City, Mexico. The amount on this row is 2847.00 MXN. It belongs on the Crew · Mexico City book and is not reused by another application.',
                'emergency_name' => 'Mateo Pereira Timberdesk'
            ]
        );
        RestaurantFileSharingCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant File Sharing crew 2 · Sofia Silva Timberdesk · Timberdesk'],
            [
                'crew_name' => 'Restaurant File Sharing crew 2 · Sofia Silva Timberdesk · Timberdesk',
                'hours_week' => 63,
                'skill_name' => 'Sofia Silva Timberdesk',
                'badge_code' => 'Mexico City Badge 2',
                'crew_note' => 'Restaurant File Sharing crew 2 · Sofia Silva Timberdesk · Timberdesk is a restaurant row for Timberdesk in Mexico City, Mexico. The amount on this row is 2871.00 MXN. It belongs on the Crew · Mexico City book and is not reused by another application.',
                'emergency_name' => 'Sofia Silva Timberdesk'
            ]
        );
        RestaurantFileSharingCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant File Sharing crew 3 · Camila Pereira Timberdesk · Timberdesk'],
            [
                'crew_name' => 'Restaurant File Sharing crew 3 · Camila Pereira Timberdesk · Timberdesk',
                'hours_week' => 68,
                'skill_name' => 'Camila Pereira Timberdesk',
                'badge_code' => 'Mexico City Badge 3',
                'crew_note' => 'Restaurant File Sharing crew 3 · Camila Pereira Timberdesk · Timberdesk is a restaurant row for Timberdesk in Mexico City, Mexico. The amount on this row is 2895.00 MXN. It belongs on the Crew · Mexico City book and is not reused by another application.',
                'emergency_name' => 'Camila Pereira Timberdesk'
            ]
        );
        RestaurantFileSharingCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant File Sharing crew 4 · Andre Silva Timberdesk · Timberdesk'],
            [
                'crew_name' => 'Restaurant File Sharing crew 4 · Andre Silva Timberdesk · Timberdesk',
                'hours_week' => 73,
                'skill_name' => 'Andre Silva Timberdesk',
                'badge_code' => 'Mexico City Badge 4',
                'crew_note' => 'Restaurant File Sharing crew 4 · Andre Silva Timberdesk · Timberdesk is a restaurant row for Timberdesk in Mexico City, Mexico. The amount on this row is 2919.00 MXN. It belongs on the Crew · Mexico City book and is not reused by another application.',
                'emergency_name' => 'Andre Silva Timberdesk'
            ]
        );
        RestaurantFileSharingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant File Sharing supply 1 · Lucia Pereira Timberdesk · Timberdesk'],
            [
                'supplier_name' => 'Restaurant File Sharing supply 1 · Lucia Pereira Timberdesk · Timberdesk',
                'min_order' => 58,
                'contract_until' => '2026-12-12',
                'warehouse_name' => 'Lucia Pereira Timberdesk',
                'supply_note' => 'Restaurant File Sharing supply 1 · Lucia Pereira Timberdesk · Timberdesk is a restaurant row for Timberdesk in Mexico City, Mexico. The amount on this row is 2858.00 MXN. It belongs on the Suppliers · Restaurant File Sharing book and is not reused by another application.',
                'currency_code' => 'Mexico City Currency 1'
            ]
        );
        RestaurantFileSharingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant File Sharing supply 2 · Diego Silva Timberdesk · Timberdesk'],
            [
                'supplier_name' => 'Restaurant File Sharing supply 2 · Diego Silva Timberdesk · Timberdesk',
                'min_order' => 63,
                'contract_until' => '2026-12-13',
                'warehouse_name' => 'Diego Silva Timberdesk',
                'supply_note' => 'Restaurant File Sharing supply 2 · Diego Silva Timberdesk · Timberdesk is a restaurant row for Timberdesk in Mexico City, Mexico. The amount on this row is 2882.00 MXN. It belongs on the Suppliers · Restaurant File Sharing book and is not reused by another application.',
                'currency_code' => 'Mexico City Currency 2'
            ]
        );
        RestaurantFileSharingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant File Sharing supply 3 · Valentina Pereira Timberdesk · Timberdesk'],
            [
                'supplier_name' => 'Restaurant File Sharing supply 3 · Valentina Pereira Timberdesk · Timberdesk',
                'min_order' => 68,
                'contract_until' => '2026-12-14',
                'warehouse_name' => 'Valentina Pereira Timberdesk',
                'supply_note' => 'Restaurant File Sharing supply 3 · Valentina Pereira Timberdesk · Timberdesk is a restaurant row for Timberdesk in Mexico City, Mexico. The amount on this row is 2906.00 MXN. It belongs on the Suppliers · Restaurant File Sharing book and is not reused by another application.',
                'currency_code' => 'Mexico City Currency 3'
            ]
        );
        RestaurantFileSharingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant File Sharing supply 4 · Noah Silva Timberdesk · Timberdesk'],
            [
                'supplier_name' => 'Restaurant File Sharing supply 4 · Noah Silva Timberdesk · Timberdesk',
                'min_order' => 73,
                'contract_until' => '2026-12-15',
                'warehouse_name' => 'Noah Silva Timberdesk',
                'supply_note' => 'Restaurant File Sharing supply 4 · Noah Silva Timberdesk · Timberdesk is a restaurant row for Timberdesk in Mexico City, Mexico. The amount on this row is 2930.00 MXN. It belongs on the Suppliers · Restaurant File Sharing book and is not reused by another application.',
                'currency_code' => 'Mexico City Currency 4'
            ]
        );
        RestaurantFileSharingDiary::query()->updateOrCreate(
            ['owner_name' => 'Restaurant File Sharing diary 1 · Isabella Pereira Timberdesk · Timberdesk'],
            [
                'owner_name' => 'Restaurant File Sharing diary 1 · Isabella Pereira Timberdesk · Timberdesk',
                'closed_flag' => true,
                'witness_name' => 'Isabella Pereira Timberdesk',
                'cost_impact' => 2869.00,
                'happened_on' => '2026-12-12',
                'happened_at' => '2026-12-12 08:15:00'
            ]
        );
        RestaurantFileSharingDiary::query()->updateOrCreate(
            ['owner_name' => 'Restaurant File Sharing diary 2 · Leo Silva Timberdesk · Timberdesk'],
            [
                'owner_name' => 'Restaurant File Sharing diary 2 · Leo Silva Timberdesk · Timberdesk',
                'closed_flag' => false,
                'witness_name' => 'Leo Silva Timberdesk',
                'cost_impact' => 2893.00,
                'happened_on' => '2026-12-13',
                'happened_at' => '2026-12-13 09:15:00'
            ]
        );
        RestaurantFileSharingDiary::query()->updateOrCreate(
            ['owner_name' => 'Restaurant File Sharing diary 3 · Maya Pereira Timberdesk · Timberdesk'],
            [
                'owner_name' => 'Restaurant File Sharing diary 3 · Maya Pereira Timberdesk · Timberdesk',
                'closed_flag' => true,
                'witness_name' => 'Maya Pereira Timberdesk',
                'cost_impact' => 2917.00,
                'happened_on' => '2026-12-14',
                'happened_at' => '2026-12-14 10:15:00'
            ]
        );
        RestaurantFileSharingDiary::query()->updateOrCreate(
            ['owner_name' => 'Restaurant File Sharing diary 4 · Owen Silva Timberdesk · Timberdesk'],
            [
                'owner_name' => 'Restaurant File Sharing diary 4 · Owen Silva Timberdesk · Timberdesk',
                'closed_flag' => false,
                'witness_name' => 'Owen Silva Timberdesk',
                'cost_impact' => 2941.00,
                'happened_on' => '2026-12-15',
                'happened_at' => '2026-12-15 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'restaurant-file-sharing-open'],
            [
                'title' => 'How Timberdesk opens Restaurant File Sharing',
                'excerpt' => 'In Mexico City, Timberdesk runs Restaurant File Sharing as the daily book of the kitchen, from the first quote to the paid invoice.',
                'body' => 'Timberdesk in Mexico City runs Restaurant File Sharing from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'restaurant-file-sharing-monday'],
            [
                'title' => 'Restaurant File Sharing Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Restaurant File Sharing, then Money · Timberdesk, then Diary · Timberdesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
