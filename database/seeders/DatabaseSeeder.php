<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\KitchenDisplaySystemRecord;
use App\Models\KitchenDisplaySystemParty;
use App\Models\KitchenDisplaySystemCash;
use App\Models\KitchenDisplaySystemCrew;
use App\Models\KitchenDisplaySystemSupply;
use App\Models\KitchenDisplaySystemDiary;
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
                'name' => 'Hearthworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+88600000084',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@kitchen-display-system.test'],
            [
                'name' => 'Hana Chen Hearthworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+886000000841',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@kitchen-display-system.test'],
            [
                'name' => 'Kenji Wong Hearthworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+886000000842',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Hearthworks',
            'legal_name' => 'Hearthworks Kitchen Display System',
            'tagline' => 'Kitchen Display System in Taipei',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Taiwan',
            'city' => 'Taipei',
            'currency' => 'TWD',
            'address' => '184 Zhongxiao East Road, Taipei, Taiwan',
            'timezone' => 'Asia/Taipei',
            'locale' => 'zh_TW',
            'company_phone' => '+88600000084',
            'company_email' => 'hello@kitchen-display-system.test',
            'whatsapp' => '88600000084',
            'service_area' => 'Taipei, Taiwan',
            'tax_name' => 'VAT',
            'tax_rate' => '5',
            'invoice_prefix' => 'HEAR-0084',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                KitchenDisplaySystemRecord::query()->updateOrCreate(
            ['ticket_no' => 'Kitchen Display System record 1 · Hana Chen Hearthworks · Hearthworks'],
            [
                'ticket_no' => 'Kitchen Display System record 1 · Hana Chen Hearthworks · Hearthworks',
                'course_name' => 'Hana Chen Hearthworks',
                'fired_at' => '2026-12-04 08:15:00',
                'table_code' => 'Taipei Table 1',
                'reference_code' => 'Taipei Reference 1',
                'quantity_count' => 86
            ]
        );
        KitchenDisplaySystemRecord::query()->updateOrCreate(
            ['ticket_no' => 'Kitchen Display System record 2 · Kenji Wong Hearthworks · Hearthworks'],
            [
                'ticket_no' => 'Kitchen Display System record 2 · Kenji Wong Hearthworks · Hearthworks',
                'course_name' => 'Kenji Wong Hearthworks',
                'fired_at' => '2026-12-05 09:15:00',
                'table_code' => 'Taipei Table 2',
                'reference_code' => 'Taipei Reference 2',
                'quantity_count' => 91
            ]
        );
        KitchenDisplaySystemRecord::query()->updateOrCreate(
            ['ticket_no' => 'Kitchen Display System record 3 · Mei Chen Hearthworks · Hearthworks'],
            [
                'ticket_no' => 'Kitchen Display System record 3 · Mei Chen Hearthworks · Hearthworks',
                'course_name' => 'Mei Chen Hearthworks',
                'fired_at' => '2026-12-06 10:15:00',
                'table_code' => 'Taipei Table 3',
                'reference_code' => 'Taipei Reference 3',
                'quantity_count' => 6
            ]
        );
        KitchenDisplaySystemRecord::query()->updateOrCreate(
            ['ticket_no' => 'Kitchen Display System record 4 · Sora Wong Hearthworks · Hearthworks'],
            [
                'ticket_no' => 'Kitchen Display System record 4 · Sora Wong Hearthworks · Hearthworks',
                'course_name' => 'Sora Wong Hearthworks',
                'fired_at' => '2026-12-07 11:15:00',
                'table_code' => 'Taipei Table 4',
                'reference_code' => 'Taipei Reference 4',
                'quantity_count' => 11
            ]
        );
        KitchenDisplaySystemParty::query()->updateOrCreate(
            ['guest_name' => 'Kitchen Display System party 1 · Minh Chen Hearthworks · Hearthworks'],
            [
                'guest_name' => 'Kitchen Display System party 1 · Minh Chen Hearthworks · Hearthworks',
                'favourite_dish' => 'Taipei Favourite dish 1',
                'cover_count' => 86,
                'house_account' => true,
                'open_balance' => 1647.00,
                'balance_due' => 1647.00
            ]
        );
        KitchenDisplaySystemParty::query()->updateOrCreate(
            ['guest_name' => 'Kitchen Display System party 2 · Aya Wong Hearthworks · Hearthworks'],
            [
                'guest_name' => 'Kitchen Display System party 2 · Aya Wong Hearthworks · Hearthworks',
                'favourite_dish' => 'Taipei Favourite dish 2',
                'cover_count' => 91,
                'house_account' => false,
                'open_balance' => 1671.00,
                'balance_due' => 1671.00
            ]
        );
        KitchenDisplaySystemParty::query()->updateOrCreate(
            ['guest_name' => 'Kitchen Display System party 3 · Wei Chen Hearthworks · Hearthworks'],
            [
                'guest_name' => 'Kitchen Display System party 3 · Wei Chen Hearthworks · Hearthworks',
                'favourite_dish' => 'Taipei Favourite dish 3',
                'cover_count' => 6,
                'house_account' => true,
                'open_balance' => 1695.00,
                'balance_due' => 1695.00
            ]
        );
        KitchenDisplaySystemParty::query()->updateOrCreate(
            ['guest_name' => 'Kitchen Display System party 4 · Haruto Wong Hearthworks · Hearthworks'],
            [
                'guest_name' => 'Kitchen Display System party 4 · Haruto Wong Hearthworks · Hearthworks',
                'favourite_dish' => 'Taipei Favourite dish 4',
                'cover_count' => 11,
                'house_account' => false,
                'open_balance' => 1719.00,
                'balance_due' => 1719.00
            ]
        );
        KitchenDisplaySystemCash::query()->updateOrCreate(
            ['money_title' => 'Kitchen Display System cash 1 · Linh Chen Hearthworks · Hearthworks'],
            [
                'money_title' => 'Kitchen Display System cash 1 · Linh Chen Hearthworks · Hearthworks',
                'issued_on' => '2026-12-04',
                'money_state' => 'draft',
                'receipt_sent' => true,
                'currency_code' => 'Taipei Currency 1',
                'money_note' => 'Kitchen Display System cash 1 · Linh Chen Hearthworks · Hearthworks is a restaurant row for Hearthworks in Taipei, Taiwan. The amount on this row is 1658.00 TWD. It belongs on the Money · Hearthworks book and is not reused by another application.'
            ]
        );
        KitchenDisplaySystemCash::query()->updateOrCreate(
            ['money_title' => 'Kitchen Display System cash 2 · Jiwoo Wong Hearthworks · Hearthworks'],
            [
                'money_title' => 'Kitchen Display System cash 2 · Jiwoo Wong Hearthworks · Hearthworks',
                'issued_on' => '2026-12-05',
                'money_state' => 'sent',
                'receipt_sent' => false,
                'currency_code' => 'Taipei Currency 2',
                'money_note' => 'Kitchen Display System cash 2 · Jiwoo Wong Hearthworks · Hearthworks is a restaurant row for Hearthworks in Taipei, Taiwan. The amount on this row is 1682.00 TWD. It belongs on the Money · Hearthworks book and is not reused by another application.'
            ]
        );
        KitchenDisplaySystemCash::query()->updateOrCreate(
            ['money_title' => 'Kitchen Display System cash 3 · An Chen Hearthworks · Hearthworks'],
            [
                'money_title' => 'Kitchen Display System cash 3 · An Chen Hearthworks · Hearthworks',
                'issued_on' => '2026-12-06',
                'money_state' => 'partial',
                'receipt_sent' => true,
                'currency_code' => 'Taipei Currency 3',
                'money_note' => 'Kitchen Display System cash 3 · An Chen Hearthworks · Hearthworks is a restaurant row for Hearthworks in Taipei, Taiwan. The amount on this row is 1706.00 TWD. It belongs on the Money · Hearthworks book and is not reused by another application.'
            ]
        );
        KitchenDisplaySystemCash::query()->updateOrCreate(
            ['money_title' => 'Kitchen Display System cash 4 · Riku Wong Hearthworks · Hearthworks'],
            [
                'money_title' => 'Kitchen Display System cash 4 · Riku Wong Hearthworks · Hearthworks',
                'issued_on' => '2026-12-07',
                'money_state' => 'paid',
                'receipt_sent' => false,
                'currency_code' => 'Taipei Currency 4',
                'money_note' => 'Kitchen Display System cash 4 · Riku Wong Hearthworks · Hearthworks is a restaurant row for Hearthworks in Taipei, Taiwan. The amount on this row is 1730.00 TWD. It belongs on the Money · Hearthworks book and is not reused by another application.'
            ]
        );
        KitchenDisplaySystemCrew::query()->updateOrCreate(
            ['crew_name' => 'Kitchen Display System crew 1 · Hana Chen Hearthworks · Hearthworks'],
            [
                'crew_name' => 'Kitchen Display System crew 1 · Hana Chen Hearthworks · Hearthworks',
                'hourly_rate' => 1669.00,
                'phone_no' => 'Taipei Phone 1',
                'active_crew' => true,
                'skill_name' => 'Hana Chen Hearthworks',
                'review_on' => '2026-12-04'
            ]
        );
        KitchenDisplaySystemCrew::query()->updateOrCreate(
            ['crew_name' => 'Kitchen Display System crew 2 · Kenji Wong Hearthworks · Hearthworks'],
            [
                'crew_name' => 'Kitchen Display System crew 2 · Kenji Wong Hearthworks · Hearthworks',
                'hourly_rate' => 1693.00,
                'phone_no' => 'Taipei Phone 2',
                'active_crew' => false,
                'skill_name' => 'Kenji Wong Hearthworks',
                'review_on' => '2026-12-05'
            ]
        );
        KitchenDisplaySystemCrew::query()->updateOrCreate(
            ['crew_name' => 'Kitchen Display System crew 3 · Mei Chen Hearthworks · Hearthworks'],
            [
                'crew_name' => 'Kitchen Display System crew 3 · Mei Chen Hearthworks · Hearthworks',
                'hourly_rate' => 1717.00,
                'phone_no' => 'Taipei Phone 3',
                'active_crew' => true,
                'skill_name' => 'Mei Chen Hearthworks',
                'review_on' => '2026-12-06'
            ]
        );
        KitchenDisplaySystemCrew::query()->updateOrCreate(
            ['crew_name' => 'Kitchen Display System crew 4 · Sora Wong Hearthworks · Hearthworks'],
            [
                'crew_name' => 'Kitchen Display System crew 4 · Sora Wong Hearthworks · Hearthworks',
                'hourly_rate' => 1741.00,
                'phone_no' => 'Taipei Phone 4',
                'active_crew' => false,
                'skill_name' => 'Sora Wong Hearthworks',
                'review_on' => '2026-12-07'
            ]
        );
        KitchenDisplaySystemSupply::query()->updateOrCreate(
            ['supplier_name' => 'Kitchen Display System supply 1 · Minh Chen Hearthworks · Hearthworks'],
            [
                'supplier_name' => 'Kitchen Display System supply 1 · Minh Chen Hearthworks · Hearthworks',
                'pack_qty' => 86,
                'lead_days' => 86,
                'preferred' => true,
                'quality_ok' => true,
                'warehouse_name' => 'Minh Chen Hearthworks'
            ]
        );
        KitchenDisplaySystemSupply::query()->updateOrCreate(
            ['supplier_name' => 'Kitchen Display System supply 2 · Aya Wong Hearthworks · Hearthworks'],
            [
                'supplier_name' => 'Kitchen Display System supply 2 · Aya Wong Hearthworks · Hearthworks',
                'pack_qty' => 91,
                'lead_days' => 91,
                'preferred' => false,
                'quality_ok' => false,
                'warehouse_name' => 'Aya Wong Hearthworks'
            ]
        );
        KitchenDisplaySystemSupply::query()->updateOrCreate(
            ['supplier_name' => 'Kitchen Display System supply 3 · Wei Chen Hearthworks · Hearthworks'],
            [
                'supplier_name' => 'Kitchen Display System supply 3 · Wei Chen Hearthworks · Hearthworks',
                'pack_qty' => 6,
                'lead_days' => 6,
                'preferred' => true,
                'quality_ok' => true,
                'warehouse_name' => 'Wei Chen Hearthworks'
            ]
        );
        KitchenDisplaySystemSupply::query()->updateOrCreate(
            ['supplier_name' => 'Kitchen Display System supply 4 · Haruto Wong Hearthworks · Hearthworks'],
            [
                'supplier_name' => 'Kitchen Display System supply 4 · Haruto Wong Hearthworks · Hearthworks',
                'pack_qty' => 11,
                'lead_days' => 11,
                'preferred' => false,
                'quality_ok' => false,
                'warehouse_name' => 'Haruto Wong Hearthworks'
            ]
        );
        KitchenDisplaySystemDiary::query()->updateOrCreate(
            ['entry_title' => 'Kitchen Display System diary 1 · Linh Chen Hearthworks · Hearthworks'],
            [
                'entry_title' => 'Kitchen Display System diary 1 · Linh Chen Hearthworks · Hearthworks',
                'owner_name' => 'Linh Chen Hearthworks',
                'closed_flag' => true,
                'attachment_ref' => 'Taipei File reference 1',
                'minutes_spent' => 86,
                'public_flag' => true
            ]
        );
        KitchenDisplaySystemDiary::query()->updateOrCreate(
            ['entry_title' => 'Kitchen Display System diary 2 · Jiwoo Wong Hearthworks · Hearthworks'],
            [
                'entry_title' => 'Kitchen Display System diary 2 · Jiwoo Wong Hearthworks · Hearthworks',
                'owner_name' => 'Jiwoo Wong Hearthworks',
                'closed_flag' => false,
                'attachment_ref' => 'Taipei File reference 2',
                'minutes_spent' => 91,
                'public_flag' => false
            ]
        );
        KitchenDisplaySystemDiary::query()->updateOrCreate(
            ['entry_title' => 'Kitchen Display System diary 3 · An Chen Hearthworks · Hearthworks'],
            [
                'entry_title' => 'Kitchen Display System diary 3 · An Chen Hearthworks · Hearthworks',
                'owner_name' => 'An Chen Hearthworks',
                'closed_flag' => true,
                'attachment_ref' => 'Taipei File reference 3',
                'minutes_spent' => 6,
                'public_flag' => true
            ]
        );
        KitchenDisplaySystemDiary::query()->updateOrCreate(
            ['entry_title' => 'Kitchen Display System diary 4 · Riku Wong Hearthworks · Hearthworks'],
            [
                'entry_title' => 'Kitchen Display System diary 4 · Riku Wong Hearthworks · Hearthworks',
                'owner_name' => 'Riku Wong Hearthworks',
                'closed_flag' => false,
                'attachment_ref' => 'Taipei File reference 4',
                'minutes_spent' => 11,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'kitchen-display-system-open'],
            [
                'title' => 'How Hearthworks opens Kitchen Display System',
                'excerpt' => 'Kitchen Display System at Hearthworks is how a Taipei kitchen opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Hearthworks in Taipei runs Kitchen Display System from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'kitchen-display-system-monday'],
            [
                'title' => 'Kitchen Display System Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Kitchen Display System, then Money · Hearthworks, then Diary · Hearthworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
