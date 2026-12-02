<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RetailTrainingTrackerRecord;
use App\Models\RetailTrainingTrackerParty;
use App\Models\RetailTrainingTrackerCash;
use App\Models\RetailTrainingTrackerCrew;
use App\Models\RetailTrainingTrackerSupply;
use App\Models\RetailTrainingTrackerDiary;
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
                'name' => 'Fablelane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+23300000032',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@retail-training-tracker.test'],
            [
                'name' => 'Amara Mensah Fablelane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+233000000321',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@retail-training-tracker.test'],
            [
                'name' => 'Chika Nkrumah Fablelane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+233000000322',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fablelane',
            'legal_name' => 'Fablelane Retail Training Tracker',
            'tagline' => 'Retail Training Tracker in Accra',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ghana',
            'city' => 'Accra',
            'currency' => 'GHS',
            'address' => '132 Oxford Street, Accra, Ghana',
            'timezone' => 'Africa/Accra',
            'locale' => 'en_GH',
            'company_phone' => '+23300000032',
            'company_email' => 'hello@retail-training-tracker.test',
            'whatsapp' => '23300000032',
            'service_area' => 'Accra, Ghana',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'FABL-0032',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RetailTrainingTrackerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Training Tracker record 1 · Amara Mensah · Fablelane'],
            [
                'counter_name' => 'Retail Training Tracker record 1 · Amara Mensah · Fablelane',
                'sku_code' => 'Accra SKU 1',
                'aisle_code' => 'Accra Aisle 1',
                'shelf_price' => 648.00,
                'renewal_on' => '2026-12-06',
                'sequence_no' => 34
            ]
        );
        RetailTrainingTrackerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Training Tracker record 2 · Chika Nkrumah · Fablelane'],
            [
                'counter_name' => 'Retail Training Tracker record 2 · Chika Nkrumah · Fablelane',
                'sku_code' => 'Accra SKU 2',
                'aisle_code' => 'Accra Aisle 2',
                'shelf_price' => 672.00,
                'renewal_on' => '2026-12-07',
                'sequence_no' => 39
            ]
        );
        RetailTrainingTrackerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Training Tracker record 3 · Kwame Mensah · Fablelane'],
            [
                'counter_name' => 'Retail Training Tracker record 3 · Kwame Mensah · Fablelane',
                'sku_code' => 'Accra SKU 3',
                'aisle_code' => 'Accra Aisle 3',
                'shelf_price' => 696.00,
                'renewal_on' => '2026-12-08',
                'sequence_no' => 44
            ]
        );
        RetailTrainingTrackerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Training Tracker record 4 · Amina Nkrumah · Fablelane'],
            [
                'counter_name' => 'Retail Training Tracker record 4 · Amina Nkrumah · Fablelane',
                'sku_code' => 'Accra SKU 4',
                'aisle_code' => 'Accra Aisle 4',
                'shelf_price' => 720.00,
                'renewal_on' => '2026-12-09',
                'sequence_no' => 49
            ]
        );
        RetailTrainingTrackerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Training Tracker party 1 · Jelani Mensah · Fablelane'],
            [
                'shopper_name' => 'Retail Training Tracker party 1 · Jelani Mensah · Fablelane',
                'loyalty_code' => 'Accra Loyalty code 1',
                'visit_count' => 34,
                'preferred_aisle' => 'Accra Preferred aisle 1',
                'phone_no' => 'Accra Phone 1',
                'renewal_on' => '2026-12-06'
            ]
        );
        RetailTrainingTrackerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Training Tracker party 2 · Zuri Nkrumah · Fablelane'],
            [
                'shopper_name' => 'Retail Training Tracker party 2 · Zuri Nkrumah · Fablelane',
                'loyalty_code' => 'Accra Loyalty code 2',
                'visit_count' => 39,
                'preferred_aisle' => 'Accra Preferred aisle 2',
                'phone_no' => 'Accra Phone 2',
                'renewal_on' => '2026-12-07'
            ]
        );
        RetailTrainingTrackerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Training Tracker party 3 · Kofi Mensah · Fablelane'],
            [
                'shopper_name' => 'Retail Training Tracker party 3 · Kofi Mensah · Fablelane',
                'loyalty_code' => 'Accra Loyalty code 3',
                'visit_count' => 44,
                'preferred_aisle' => 'Accra Preferred aisle 3',
                'phone_no' => 'Accra Phone 3',
                'renewal_on' => '2026-12-08'
            ]
        );
        RetailTrainingTrackerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Training Tracker party 4 · Ayo Nkrumah · Fablelane'],
            [
                'shopper_name' => 'Retail Training Tracker party 4 · Ayo Nkrumah · Fablelane',
                'loyalty_code' => 'Accra Loyalty code 4',
                'visit_count' => 49,
                'preferred_aisle' => 'Accra Preferred aisle 4',
                'phone_no' => 'Accra Phone 4',
                'renewal_on' => '2026-12-09'
            ]
        );
        RetailTrainingTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Training Tracker cash 1 · Imani Mensah · Fablelane'],
            [
                'money_title' => 'Retail Training Tracker cash 1 · Imani Mensah · Fablelane',
                'payer_name' => 'Imani Mensah',
                'tax_amount' => 670.00,
                'currency_code' => 'Accra Currency 1',
                'approved_flag' => true,
                'money_note' => 'Retail Training Tracker cash 1 · Imani Mensah · Fablelane is a retail row for Fablelane in Accra, Ghana. The amount on this row is 670.00 GHS. It belongs on the Money · Fablelane book and is not reused by another application.'
            ]
        );
        RetailTrainingTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Training Tracker cash 2 · Thabo Nkrumah · Fablelane'],
            [
                'money_title' => 'Retail Training Tracker cash 2 · Thabo Nkrumah · Fablelane',
                'payer_name' => 'Thabo Nkrumah',
                'tax_amount' => 694.00,
                'currency_code' => 'Accra Currency 2',
                'approved_flag' => false,
                'money_note' => 'Retail Training Tracker cash 2 · Thabo Nkrumah · Fablelane is a retail row for Fablelane in Accra, Ghana. The amount on this row is 694.00 GHS. It belongs on the Money · Fablelane book and is not reused by another application.'
            ]
        );
        RetailTrainingTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Training Tracker cash 3 · Nia Mensah · Fablelane'],
            [
                'money_title' => 'Retail Training Tracker cash 3 · Nia Mensah · Fablelane',
                'payer_name' => 'Nia Mensah',
                'tax_amount' => 718.00,
                'currency_code' => 'Accra Currency 3',
                'approved_flag' => true,
                'money_note' => 'Retail Training Tracker cash 3 · Nia Mensah · Fablelane is a retail row for Fablelane in Accra, Ghana. The amount on this row is 718.00 GHS. It belongs on the Money · Fablelane book and is not reused by another application.'
            ]
        );
        RetailTrainingTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Training Tracker cash 4 · Sefu Nkrumah · Fablelane'],
            [
                'money_title' => 'Retail Training Tracker cash 4 · Sefu Nkrumah · Fablelane',
                'payer_name' => 'Sefu Nkrumah',
                'tax_amount' => 742.00,
                'currency_code' => 'Accra Currency 4',
                'approved_flag' => false,
                'money_note' => 'Retail Training Tracker cash 4 · Sefu Nkrumah · Fablelane is a retail row for Fablelane in Accra, Ghana. The amount on this row is 742.00 GHS. It belongs on the Money · Fablelane book and is not reused by another application.'
            ]
        );
        RetailTrainingTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Training Tracker crew 1 · Amara Mensah Fablelane · Fablelane'],
            [
                'crew_name' => 'Retail Training Tracker crew 1 · Amara Mensah Fablelane · Fablelane',
                'role_title' => 'Accra Role title 1',
                'active_crew' => true,
                'review_on' => '2026-12-06',
                'emergency_name' => 'Amara Mensah Fablelane',
                'language_name' => 'Amara Mensah Fablelane'
            ]
        );
        RetailTrainingTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Training Tracker crew 2 · Chika Nkrumah Fablelane · Fablelane'],
            [
                'crew_name' => 'Retail Training Tracker crew 2 · Chika Nkrumah Fablelane · Fablelane',
                'role_title' => 'Accra Role title 2',
                'active_crew' => false,
                'review_on' => '2026-12-07',
                'emergency_name' => 'Chika Nkrumah Fablelane',
                'language_name' => 'Chika Nkrumah Fablelane'
            ]
        );
        RetailTrainingTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Training Tracker crew 3 · Kwame Mensah Fablelane · Fablelane'],
            [
                'crew_name' => 'Retail Training Tracker crew 3 · Kwame Mensah Fablelane · Fablelane',
                'role_title' => 'Accra Role title 3',
                'active_crew' => true,
                'review_on' => '2026-12-08',
                'emergency_name' => 'Kwame Mensah Fablelane',
                'language_name' => 'Kwame Mensah Fablelane'
            ]
        );
        RetailTrainingTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Training Tracker crew 4 · Amina Nkrumah Fablelane · Fablelane'],
            [
                'crew_name' => 'Retail Training Tracker crew 4 · Amina Nkrumah Fablelane · Fablelane',
                'role_title' => 'Accra Role title 4',
                'active_crew' => false,
                'review_on' => '2026-12-09',
                'emergency_name' => 'Amina Nkrumah Fablelane',
                'language_name' => 'Amina Nkrumah Fablelane'
            ]
        );
        RetailTrainingTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Training Tracker supply 1 · Jelani Mensah Fablelane · Fablelane'],
            [
                'supplier_name' => 'Retail Training Tracker supply 1 · Jelani Mensah Fablelane · Fablelane',
                'sku_code' => 'Accra Supplier SKU 1',
                'pack_qty' => 34,
                'last_cost' => 692.00,
                'warehouse_name' => 'Jelani Mensah Fablelane',
                'tax_number' => 'Accra Tax number 1'
            ]
        );
        RetailTrainingTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Training Tracker supply 2 · Zuri Nkrumah Fablelane · Fablelane'],
            [
                'supplier_name' => 'Retail Training Tracker supply 2 · Zuri Nkrumah Fablelane · Fablelane',
                'sku_code' => 'Accra Supplier SKU 2',
                'pack_qty' => 39,
                'last_cost' => 716.00,
                'warehouse_name' => 'Zuri Nkrumah Fablelane',
                'tax_number' => 'Accra Tax number 2'
            ]
        );
        RetailTrainingTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Training Tracker supply 3 · Kofi Mensah Fablelane · Fablelane'],
            [
                'supplier_name' => 'Retail Training Tracker supply 3 · Kofi Mensah Fablelane · Fablelane',
                'sku_code' => 'Accra Supplier SKU 3',
                'pack_qty' => 44,
                'last_cost' => 740.00,
                'warehouse_name' => 'Kofi Mensah Fablelane',
                'tax_number' => 'Accra Tax number 3'
            ]
        );
        RetailTrainingTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Training Tracker supply 4 · Ayo Nkrumah Fablelane · Fablelane'],
            [
                'supplier_name' => 'Retail Training Tracker supply 4 · Ayo Nkrumah Fablelane · Fablelane',
                'sku_code' => 'Accra Supplier SKU 4',
                'pack_qty' => 49,
                'last_cost' => 764.00,
                'warehouse_name' => 'Ayo Nkrumah Fablelane',
                'tax_number' => 'Accra Tax number 4'
            ]
        );
        RetailTrainingTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Training Tracker diary 1 · Imani Mensah Fablelane · Fablelane'],
            [
                'entry_title' => 'Retail Training Tracker diary 1 · Imani Mensah Fablelane · Fablelane',
                'happened_at' => '2026-12-06 08:15:00',
                'owner_name' => 'Imani Mensah Fablelane',
                'severity' => 'info',
                'cost_impact' => 703.00,
                'diary_note' => 'Retail Training Tracker diary 1 · Imani Mensah Fablelane · Fablelane is a retail row for Fablelane in Accra, Ghana. The amount on this row is 703.00 GHS. It belongs on the Diary · Fablelane book and is not reused by another application.'
            ]
        );
        RetailTrainingTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Training Tracker diary 2 · Thabo Nkrumah Fablelane · Fablelane'],
            [
                'entry_title' => 'Retail Training Tracker diary 2 · Thabo Nkrumah Fablelane · Fablelane',
                'happened_at' => '2026-12-07 09:15:00',
                'owner_name' => 'Thabo Nkrumah Fablelane',
                'severity' => 'watch',
                'cost_impact' => 727.00,
                'diary_note' => 'Retail Training Tracker diary 2 · Thabo Nkrumah Fablelane · Fablelane is a retail row for Fablelane in Accra, Ghana. The amount on this row is 727.00 GHS. It belongs on the Diary · Fablelane book and is not reused by another application.'
            ]
        );
        RetailTrainingTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Training Tracker diary 3 · Nia Mensah Fablelane · Fablelane'],
            [
                'entry_title' => 'Retail Training Tracker diary 3 · Nia Mensah Fablelane · Fablelane',
                'happened_at' => '2026-12-08 10:15:00',
                'owner_name' => 'Nia Mensah Fablelane',
                'severity' => 'act',
                'cost_impact' => 751.00,
                'diary_note' => 'Retail Training Tracker diary 3 · Nia Mensah Fablelane · Fablelane is a retail row for Fablelane in Accra, Ghana. The amount on this row is 751.00 GHS. It belongs on the Diary · Fablelane book and is not reused by another application.'
            ]
        );
        RetailTrainingTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Training Tracker diary 4 · Sefu Nkrumah Fablelane · Fablelane'],
            [
                'entry_title' => 'Retail Training Tracker diary 4 · Sefu Nkrumah Fablelane · Fablelane',
                'happened_at' => '2026-12-09 11:15:00',
                'owner_name' => 'Sefu Nkrumah Fablelane',
                'severity' => 'stop',
                'cost_impact' => 775.00,
                'diary_note' => 'Retail Training Tracker diary 4 · Sefu Nkrumah Fablelane · Fablelane is a retail row for Fablelane in Accra, Ghana. The amount on this row is 775.00 GHS. It belongs on the Diary · Fablelane book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'retail-training-tracker-open'],
            [
                'title' => 'How Fablelane opens Retail Training Tracker',
                'excerpt' => 'For retail in Accra, Fablelane uses Retail Training Tracker instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Fablelane in Accra runs Retail Training Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'retail-training-tracker-monday'],
            [
                'title' => 'Retail Training Tracker Monday checklist',
                'category' => 'retail',
                'body' => 'Open Retail Training Tracker, then Money · Fablelane, then Diary · Fablelane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
