<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FarmAccountingRecord;
use App\Models\FarmAccountingParty;
use App\Models\FarmAccountingCash;
use App\Models\FarmAccountingCrew;
use App\Models\FarmAccountingSupply;
use App\Models\FarmAccountingDiary;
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
                'name' => 'Fieldpost Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9100000508',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@farm-accounting.test'],
            [
                'name' => 'Amina Ahmed Fieldpost',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+91000005081',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@farm-accounting.test'],
            [
                'name' => 'Yusuf Chowdhury Fieldpost',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+91000005082',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fieldpost',
            'legal_name' => 'Fieldpost Farm Accounting',
            'tagline' => 'Farm Accounting in Mumbai',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'India',
            'city' => 'Mumbai',
            'currency' => 'INR',
            'address' => '608 Linking Road, Mumbai, India',
            'timezone' => 'Asia/Kolkata',
            'locale' => 'en_IN',
            'company_phone' => '+9100000508',
            'company_email' => 'hello@farm-accounting.test',
            'whatsapp' => '9100000508',
            'service_area' => 'Mumbai, India',
            'tax_name' => 'GST',
            'tax_rate' => '18',
            'invoice_prefix' => 'FIEL-0508',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                FarmAccountingRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Accounting record 1 · Amina Ahmed Fieldpost · Fieldpost'],
            [
                'field_code' => 'Farm Accounting record 1 · Amina Ahmed Fieldpost · Fieldpost',
                'crop_name' => 'Amina Ahmed Fieldpost',
                'irrigated' => true,
                'location_name' => 'Amina Ahmed Fieldpost',
                'money_amount' => 92.00,
                'external_ref' => 'Mumbai External reference 1'
            ]
        );
        FarmAccountingRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Accounting record 2 · Yusuf Chowdhury Fieldpost · Fieldpost'],
            [
                'field_code' => 'Farm Accounting record 2 · Yusuf Chowdhury Fieldpost · Fieldpost',
                'crop_name' => 'Yusuf Chowdhury Fieldpost',
                'irrigated' => false,
                'location_name' => 'Yusuf Chowdhury Fieldpost',
                'money_amount' => 116.00,
                'external_ref' => 'Mumbai External reference 2'
            ]
        );
        FarmAccountingRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Accounting record 3 · Noor Ahmed Fieldpost · Fieldpost'],
            [
                'field_code' => 'Farm Accounting record 3 · Noor Ahmed Fieldpost · Fieldpost',
                'crop_name' => 'Noor Ahmed Fieldpost',
                'irrigated' => true,
                'location_name' => 'Noor Ahmed Fieldpost',
                'money_amount' => 140.00,
                'external_ref' => 'Mumbai External reference 3'
            ]
        );
        FarmAccountingRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Accounting record 4 · Farid Chowdhury Fieldpost · Fieldpost'],
            [
                'field_code' => 'Farm Accounting record 4 · Farid Chowdhury Fieldpost · Fieldpost',
                'crop_name' => 'Farid Chowdhury Fieldpost',
                'irrigated' => false,
                'location_name' => 'Farid Chowdhury Fieldpost',
                'money_amount' => 164.00,
                'external_ref' => 'Mumbai External reference 4'
            ]
        );
        FarmAccountingParty::query()->updateOrCreate(
            ['account_name' => 'Farm Accounting party 1 · Hana Ahmed Fieldpost · Fieldpost'],
            [
                'account_name' => 'Farm Accounting party 1 · Hana Ahmed Fieldpost · Fieldpost',
                'contact_name' => 'Hana Ahmed Fieldpost',
                'credit_ok' => true,
                'money_amount' => 103.00,
                'handler_name' => 'Hana Ahmed Fieldpost',
                'external_ref' => 'Mumbai External reference 1'
            ]
        );
        FarmAccountingParty::query()->updateOrCreate(
            ['account_name' => 'Farm Accounting party 2 · Imran Chowdhury Fieldpost · Fieldpost'],
            [
                'account_name' => 'Farm Accounting party 2 · Imran Chowdhury Fieldpost · Fieldpost',
                'contact_name' => 'Imran Chowdhury Fieldpost',
                'credit_ok' => false,
                'money_amount' => 127.00,
                'handler_name' => 'Imran Chowdhury Fieldpost',
                'external_ref' => 'Mumbai External reference 2'
            ]
        );
        FarmAccountingParty::query()->updateOrCreate(
            ['account_name' => 'Farm Accounting party 3 · Sadia Ahmed Fieldpost · Fieldpost'],
            [
                'account_name' => 'Farm Accounting party 3 · Sadia Ahmed Fieldpost · Fieldpost',
                'contact_name' => 'Sadia Ahmed Fieldpost',
                'credit_ok' => true,
                'money_amount' => 151.00,
                'handler_name' => 'Sadia Ahmed Fieldpost',
                'external_ref' => 'Mumbai External reference 3'
            ]
        );
        FarmAccountingParty::query()->updateOrCreate(
            ['account_name' => 'Farm Accounting party 4 · Rahim Chowdhury Fieldpost · Fieldpost'],
            [
                'account_name' => 'Farm Accounting party 4 · Rahim Chowdhury Fieldpost · Fieldpost',
                'contact_name' => 'Rahim Chowdhury Fieldpost',
                'credit_ok' => false,
                'money_amount' => 175.00,
                'handler_name' => 'Rahim Chowdhury Fieldpost',
                'external_ref' => 'Mumbai External reference 4'
            ]
        );
        FarmAccountingCash::query()->updateOrCreate(
            ['money_title' => 'Farm Accounting cash 1 · Lamia Ahmed Fieldpost · Fieldpost'],
            [
                'money_title' => 'Farm Accounting cash 1 · Lamia Ahmed Fieldpost · Fieldpost',
                'payer_name' => 'Lamia Ahmed Fieldpost',
                'paid_amount' => 114.00,
                'currency_code' => 'Mumbai Currency 1',
                'approved_flag' => true,
                'money_note' => 'Farm Accounting cash 1 · Lamia Ahmed Fieldpost · Fieldpost is a agriculture row for Fieldpost in Mumbai, India. The amount on this row is 114.00 INR. It belongs on the Money · Fieldpost book and is not reused by another application.'
            ]
        );
        FarmAccountingCash::query()->updateOrCreate(
            ['money_title' => 'Farm Accounting cash 2 · Kabir Chowdhury Fieldpost · Fieldpost'],
            [
                'money_title' => 'Farm Accounting cash 2 · Kabir Chowdhury Fieldpost · Fieldpost',
                'payer_name' => 'Kabir Chowdhury Fieldpost',
                'paid_amount' => 138.00,
                'currency_code' => 'Mumbai Currency 2',
                'approved_flag' => false,
                'money_note' => 'Farm Accounting cash 2 · Kabir Chowdhury Fieldpost · Fieldpost is a agriculture row for Fieldpost in Mumbai, India. The amount on this row is 138.00 INR. It belongs on the Money · Fieldpost book and is not reused by another application.'
            ]
        );
        FarmAccountingCash::query()->updateOrCreate(
            ['money_title' => 'Farm Accounting cash 3 · Nusrat Ahmed Fieldpost · Fieldpost'],
            [
                'money_title' => 'Farm Accounting cash 3 · Nusrat Ahmed Fieldpost · Fieldpost',
                'payer_name' => 'Nusrat Ahmed Fieldpost',
                'paid_amount' => 162.00,
                'currency_code' => 'Mumbai Currency 3',
                'approved_flag' => true,
                'money_note' => 'Farm Accounting cash 3 · Nusrat Ahmed Fieldpost · Fieldpost is a agriculture row for Fieldpost in Mumbai, India. The amount on this row is 162.00 INR. It belongs on the Money · Fieldpost book and is not reused by another application.'
            ]
        );
        FarmAccountingCash::query()->updateOrCreate(
            ['money_title' => 'Farm Accounting cash 4 · Tariq Chowdhury Fieldpost · Fieldpost'],
            [
                'money_title' => 'Farm Accounting cash 4 · Tariq Chowdhury Fieldpost · Fieldpost',
                'payer_name' => 'Tariq Chowdhury Fieldpost',
                'paid_amount' => 186.00,
                'currency_code' => 'Mumbai Currency 4',
                'approved_flag' => false,
                'money_note' => 'Farm Accounting cash 4 · Tariq Chowdhury Fieldpost · Fieldpost is a agriculture row for Fieldpost in Mumbai, India. The amount on this row is 186.00 INR. It belongs on the Money · Fieldpost book and is not reused by another application.'
            ]
        );
        FarmAccountingCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Accounting crew 1 · Amina Ahmed Fieldpost · Fieldpost'],
            [
                'crew_name' => 'Farm Accounting crew 1 · Amina Ahmed Fieldpost · Fieldpost',
                'shift_name' => 'open',
                'hourly_rate' => 125.00,
                'phone_no' => 'Mumbai Phone 1',
                'hired_on' => '2026-12-23',
                'skill_name' => 'Amina Ahmed Fieldpost'
            ]
        );
        FarmAccountingCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Accounting crew 2 · Yusuf Chowdhury Fieldpost · Fieldpost'],
            [
                'crew_name' => 'Farm Accounting crew 2 · Yusuf Chowdhury Fieldpost · Fieldpost',
                'shift_name' => 'mid',
                'hourly_rate' => 149.00,
                'phone_no' => 'Mumbai Phone 2',
                'hired_on' => '2026-12-24',
                'skill_name' => 'Yusuf Chowdhury Fieldpost'
            ]
        );
        FarmAccountingCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Accounting crew 3 · Noor Ahmed Fieldpost · Fieldpost'],
            [
                'crew_name' => 'Farm Accounting crew 3 · Noor Ahmed Fieldpost · Fieldpost',
                'shift_name' => 'close',
                'hourly_rate' => 173.00,
                'phone_no' => 'Mumbai Phone 3',
                'hired_on' => '2026-12-25',
                'skill_name' => 'Noor Ahmed Fieldpost'
            ]
        );
        FarmAccountingCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Accounting crew 4 · Farid Chowdhury Fieldpost · Fieldpost'],
            [
                'crew_name' => 'Farm Accounting crew 4 · Farid Chowdhury Fieldpost · Fieldpost',
                'shift_name' => 'night',
                'hourly_rate' => 197.00,
                'phone_no' => 'Mumbai Phone 4',
                'hired_on' => '2026-12-26',
                'skill_name' => 'Farid Chowdhury Fieldpost'
            ]
        );
        FarmAccountingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Accounting supply 1 · Hana Ahmed Fieldpost · Fieldpost'],
            [
                'supplier_name' => 'Farm Accounting supply 1 · Hana Ahmed Fieldpost · Fieldpost',
                'sku_code' => 'Mumbai Supplier SKU 1',
                'pack_qty' => 60,
                'next_delivery' => '2026-12-23',
                'supply_note' => 'Farm Accounting supply 1 · Hana Ahmed Fieldpost · Fieldpost is a agriculture row for Fieldpost in Mumbai, India. The amount on this row is 136.00 INR. It belongs on the Suppliers · Farm Accounting book and is not reused by another application.',
                'currency_code' => 'Mumbai Currency 1'
            ]
        );
        FarmAccountingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Accounting supply 2 · Imran Chowdhury Fieldpost · Fieldpost'],
            [
                'supplier_name' => 'Farm Accounting supply 2 · Imran Chowdhury Fieldpost · Fieldpost',
                'sku_code' => 'Mumbai Supplier SKU 2',
                'pack_qty' => 65,
                'next_delivery' => '2026-12-24',
                'supply_note' => 'Farm Accounting supply 2 · Imran Chowdhury Fieldpost · Fieldpost is a agriculture row for Fieldpost in Mumbai, India. The amount on this row is 160.00 INR. It belongs on the Suppliers · Farm Accounting book and is not reused by another application.',
                'currency_code' => 'Mumbai Currency 2'
            ]
        );
        FarmAccountingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Accounting supply 3 · Sadia Ahmed Fieldpost · Fieldpost'],
            [
                'supplier_name' => 'Farm Accounting supply 3 · Sadia Ahmed Fieldpost · Fieldpost',
                'sku_code' => 'Mumbai Supplier SKU 3',
                'pack_qty' => 70,
                'next_delivery' => '2026-12-25',
                'supply_note' => 'Farm Accounting supply 3 · Sadia Ahmed Fieldpost · Fieldpost is a agriculture row for Fieldpost in Mumbai, India. The amount on this row is 184.00 INR. It belongs on the Suppliers · Farm Accounting book and is not reused by another application.',
                'currency_code' => 'Mumbai Currency 3'
            ]
        );
        FarmAccountingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Accounting supply 4 · Rahim Chowdhury Fieldpost · Fieldpost'],
            [
                'supplier_name' => 'Farm Accounting supply 4 · Rahim Chowdhury Fieldpost · Fieldpost',
                'sku_code' => 'Mumbai Supplier SKU 4',
                'pack_qty' => 75,
                'next_delivery' => '2026-12-26',
                'supply_note' => 'Farm Accounting supply 4 · Rahim Chowdhury Fieldpost · Fieldpost is a agriculture row for Fieldpost in Mumbai, India. The amount on this row is 208.00 INR. It belongs on the Suppliers · Farm Accounting book and is not reused by another application.',
                'currency_code' => 'Mumbai Currency 4'
            ]
        );
        FarmAccountingDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Accounting diary 1 · Lamia Ahmed Fieldpost · Fieldpost'],
            [
                'entry_title' => 'Farm Accounting diary 1 · Lamia Ahmed Fieldpost · Fieldpost',
                'happened_at' => '2026-12-23 08:15:00',
                'location_name' => 'Lamia Ahmed Fieldpost',
                'closed_flag' => true,
                'entry_body' => 'Farm Accounting diary 1 · Lamia Ahmed Fieldpost · Fieldpost is a agriculture row for Fieldpost in Mumbai, India. The amount on this row is 147.00 INR. It belongs on the Diary · Fieldpost book and is not reused by another application.',
                'severity' => 'info'
            ]
        );
        FarmAccountingDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Accounting diary 2 · Kabir Chowdhury Fieldpost · Fieldpost'],
            [
                'entry_title' => 'Farm Accounting diary 2 · Kabir Chowdhury Fieldpost · Fieldpost',
                'happened_at' => '2026-12-24 09:15:00',
                'location_name' => 'Kabir Chowdhury Fieldpost',
                'closed_flag' => false,
                'entry_body' => 'Farm Accounting diary 2 · Kabir Chowdhury Fieldpost · Fieldpost is a agriculture row for Fieldpost in Mumbai, India. The amount on this row is 171.00 INR. It belongs on the Diary · Fieldpost book and is not reused by another application.',
                'severity' => 'watch'
            ]
        );
        FarmAccountingDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Accounting diary 3 · Nusrat Ahmed Fieldpost · Fieldpost'],
            [
                'entry_title' => 'Farm Accounting diary 3 · Nusrat Ahmed Fieldpost · Fieldpost',
                'happened_at' => '2026-12-25 10:15:00',
                'location_name' => 'Nusrat Ahmed Fieldpost',
                'closed_flag' => true,
                'entry_body' => 'Farm Accounting diary 3 · Nusrat Ahmed Fieldpost · Fieldpost is a agriculture row for Fieldpost in Mumbai, India. The amount on this row is 195.00 INR. It belongs on the Diary · Fieldpost book and is not reused by another application.',
                'severity' => 'act'
            ]
        );
        FarmAccountingDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Accounting diary 4 · Tariq Chowdhury Fieldpost · Fieldpost'],
            [
                'entry_title' => 'Farm Accounting diary 4 · Tariq Chowdhury Fieldpost · Fieldpost',
                'happened_at' => '2026-12-26 11:15:00',
                'location_name' => 'Tariq Chowdhury Fieldpost',
                'closed_flag' => false,
                'entry_body' => 'Farm Accounting diary 4 · Tariq Chowdhury Fieldpost · Fieldpost is a agriculture row for Fieldpost in Mumbai, India. The amount on this row is 219.00 INR. It belongs on the Diary · Fieldpost book and is not reused by another application.',
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'farm-accounting-open'],
            [
                'title' => 'How Fieldpost opens Farm Accounting',
                'excerpt' => 'Farm Accounting at Fieldpost is how a Mumbai farm opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Fieldpost in Mumbai runs Farm Accounting from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'farm-accounting-monday'],
            [
                'title' => 'Farm Accounting Monday checklist',
                'category' => 'agriculture',
                'body' => 'Open Farm Accounting, then Money · Fieldpost, then Diary · Fieldpost. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
