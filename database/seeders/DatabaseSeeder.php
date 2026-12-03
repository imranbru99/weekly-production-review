<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WeeklyProductionReviewRecord;
use App\Models\WeeklyProductionReviewParty;
use App\Models\WeeklyProductionReviewCash;
use App\Models\WeeklyProductionReviewCrew;
use App\Models\WeeklyProductionReviewSupply;
use App\Models\WeeklyProductionReviewDiary;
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
                'name' => 'Ridgehouse Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5700000194',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@weekly-production-review.test'],
            [
                'name' => 'Mateo Santos Ridgehouse',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+57000001941',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@weekly-production-review.test'],
            [
                'name' => 'Sofia Oliveira Ridgehouse',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+57000001942',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ridgehouse',
            'legal_name' => 'Ridgehouse Weekly Production Review',
            'tagline' => 'Weekly Production Review in Medellin',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Colombia',
            'city' => 'Medellin',
            'currency' => 'COP',
            'address' => '294 Carrera 70, Medellin, Colombia',
            'timezone' => 'America/Bogota',
            'locale' => 'es_CO',
            'company_phone' => '+5700000194',
            'company_email' => 'hello@weekly-production-review.test',
            'whatsapp' => '5700000194',
            'service_area' => 'Medellin, Colombia',
            'tax_name' => 'IVA',
            'tax_rate' => '19',
            'invoice_prefix' => 'RIDG-0194',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WeeklyProductionReviewRecord::query()->updateOrCreate(
            ['work_order_no' => 'Weekly Production Review record 1 · Mateo Santos Ridgehouse · Ridgehouse'],
            [
                'work_order_no' => 'Weekly Production Review record 1 · Mateo Santos Ridgehouse · Ridgehouse',
                'batch_code' => 'Medellin Batch 1',
                'qty_good' => 16,
                'reference_code' => 'Medellin Reference 1',
                'quantity_count' => 16,
                'tax_amount' => 3726.00
            ]
        );
        WeeklyProductionReviewRecord::query()->updateOrCreate(
            ['work_order_no' => 'Weekly Production Review record 2 · Sofia Oliveira Ridgehouse · Ridgehouse'],
            [
                'work_order_no' => 'Weekly Production Review record 2 · Sofia Oliveira Ridgehouse · Ridgehouse',
                'batch_code' => 'Medellin Batch 2',
                'qty_good' => 21,
                'reference_code' => 'Medellin Reference 2',
                'quantity_count' => 21,
                'tax_amount' => 3750.00
            ]
        );
        WeeklyProductionReviewRecord::query()->updateOrCreate(
            ['work_order_no' => 'Weekly Production Review record 3 · Camila Santos Ridgehouse · Ridgehouse'],
            [
                'work_order_no' => 'Weekly Production Review record 3 · Camila Santos Ridgehouse · Ridgehouse',
                'batch_code' => 'Medellin Batch 3',
                'qty_good' => 26,
                'reference_code' => 'Medellin Reference 3',
                'quantity_count' => 26,
                'tax_amount' => 3774.00
            ]
        );
        WeeklyProductionReviewRecord::query()->updateOrCreate(
            ['work_order_no' => 'Weekly Production Review record 4 · Andre Oliveira Ridgehouse · Ridgehouse'],
            [
                'work_order_no' => 'Weekly Production Review record 4 · Andre Oliveira Ridgehouse · Ridgehouse',
                'batch_code' => 'Medellin Batch 4',
                'qty_good' => 31,
                'reference_code' => 'Medellin Reference 4',
                'quantity_count' => 31,
                'tax_amount' => 3798.00
            ]
        );
        WeeklyProductionReviewParty::query()->updateOrCreate(
            ['account_name' => 'Weekly Production Review party 1 · Lucia Santos Ridgehouse · Ridgehouse'],
            [
                'account_name' => 'Weekly Production Review party 1 · Lucia Santos Ridgehouse · Ridgehouse',
                'contact_name' => 'Lucia Santos Ridgehouse',
                'city_name' => 'Lucia Santos Ridgehouse',
                'owner_name' => 'Lucia Santos Ridgehouse',
                'channel_name' => 'Lucia Santos Ridgehouse',
                'external_ref' => 'Medellin External reference 1'
            ]
        );
        WeeklyProductionReviewParty::query()->updateOrCreate(
            ['account_name' => 'Weekly Production Review party 2 · Diego Oliveira Ridgehouse · Ridgehouse'],
            [
                'account_name' => 'Weekly Production Review party 2 · Diego Oliveira Ridgehouse · Ridgehouse',
                'contact_name' => 'Diego Oliveira Ridgehouse',
                'city_name' => 'Diego Oliveira Ridgehouse',
                'owner_name' => 'Diego Oliveira Ridgehouse',
                'channel_name' => 'Diego Oliveira Ridgehouse',
                'external_ref' => 'Medellin External reference 2'
            ]
        );
        WeeklyProductionReviewParty::query()->updateOrCreate(
            ['account_name' => 'Weekly Production Review party 3 · Valentina Santos Ridgehouse · Ridgehouse'],
            [
                'account_name' => 'Weekly Production Review party 3 · Valentina Santos Ridgehouse · Ridgehouse',
                'contact_name' => 'Valentina Santos Ridgehouse',
                'city_name' => 'Valentina Santos Ridgehouse',
                'owner_name' => 'Valentina Santos Ridgehouse',
                'channel_name' => 'Valentina Santos Ridgehouse',
                'external_ref' => 'Medellin External reference 3'
            ]
        );
        WeeklyProductionReviewParty::query()->updateOrCreate(
            ['account_name' => 'Weekly Production Review party 4 · Noah Oliveira Ridgehouse · Ridgehouse'],
            [
                'account_name' => 'Weekly Production Review party 4 · Noah Oliveira Ridgehouse · Ridgehouse',
                'contact_name' => 'Noah Oliveira Ridgehouse',
                'city_name' => 'Noah Oliveira Ridgehouse',
                'owner_name' => 'Noah Oliveira Ridgehouse',
                'channel_name' => 'Noah Oliveira Ridgehouse',
                'external_ref' => 'Medellin External reference 4'
            ]
        );
        WeeklyProductionReviewCash::query()->updateOrCreate(
            ['payer_name' => 'Weekly Production Review cash 1 · Isabella Santos Ridgehouse · Ridgehouse'],
            [
                'payer_name' => 'Weekly Production Review cash 1 · Isabella Santos Ridgehouse · Ridgehouse',
                'issued_on' => '2026-12-06',
                'paid_amount' => 3748.00,
                'money_state' => 'draft',
                'chase_on' => '2026-12-06',
                'currency_code' => 'Medellin Currency 1'
            ]
        );
        WeeklyProductionReviewCash::query()->updateOrCreate(
            ['payer_name' => 'Weekly Production Review cash 2 · Leo Oliveira Ridgehouse · Ridgehouse'],
            [
                'payer_name' => 'Weekly Production Review cash 2 · Leo Oliveira Ridgehouse · Ridgehouse',
                'issued_on' => '2026-12-07',
                'paid_amount' => 3772.00,
                'money_state' => 'sent',
                'chase_on' => '2026-12-07',
                'currency_code' => 'Medellin Currency 2'
            ]
        );
        WeeklyProductionReviewCash::query()->updateOrCreate(
            ['payer_name' => 'Weekly Production Review cash 3 · Maya Santos Ridgehouse · Ridgehouse'],
            [
                'payer_name' => 'Weekly Production Review cash 3 · Maya Santos Ridgehouse · Ridgehouse',
                'issued_on' => '2026-12-08',
                'paid_amount' => 3796.00,
                'money_state' => 'partial',
                'chase_on' => '2026-12-08',
                'currency_code' => 'Medellin Currency 3'
            ]
        );
        WeeklyProductionReviewCash::query()->updateOrCreate(
            ['payer_name' => 'Weekly Production Review cash 4 · Owen Oliveira Ridgehouse · Ridgehouse'],
            [
                'payer_name' => 'Weekly Production Review cash 4 · Owen Oliveira Ridgehouse · Ridgehouse',
                'issued_on' => '2026-12-09',
                'paid_amount' => 3820.00,
                'money_state' => 'paid',
                'chase_on' => '2026-12-09',
                'currency_code' => 'Medellin Currency 4'
            ]
        );
        WeeklyProductionReviewCrew::query()->updateOrCreate(
            ['role_title' => 'Weekly Production Review crew 1 · Mateo Santos Ridgehouse · Ridgehouse'],
            [
                'role_title' => 'Weekly Production Review crew 1 · Mateo Santos Ridgehouse · Ridgehouse',
                'shift_name' => 'open',
                'station_name' => 'Mateo Santos Ridgehouse',
                'overtime_ok' => true,
                'badge_code' => 'Medellin Badge 1',
                'emergency_name' => 'Mateo Santos Ridgehouse'
            ]
        );
        WeeklyProductionReviewCrew::query()->updateOrCreate(
            ['role_title' => 'Weekly Production Review crew 2 · Sofia Oliveira Ridgehouse · Ridgehouse'],
            [
                'role_title' => 'Weekly Production Review crew 2 · Sofia Oliveira Ridgehouse · Ridgehouse',
                'shift_name' => 'mid',
                'station_name' => 'Sofia Oliveira Ridgehouse',
                'overtime_ok' => false,
                'badge_code' => 'Medellin Badge 2',
                'emergency_name' => 'Sofia Oliveira Ridgehouse'
            ]
        );
        WeeklyProductionReviewCrew::query()->updateOrCreate(
            ['role_title' => 'Weekly Production Review crew 3 · Camila Santos Ridgehouse · Ridgehouse'],
            [
                'role_title' => 'Weekly Production Review crew 3 · Camila Santos Ridgehouse · Ridgehouse',
                'shift_name' => 'close',
                'station_name' => 'Camila Santos Ridgehouse',
                'overtime_ok' => true,
                'badge_code' => 'Medellin Badge 3',
                'emergency_name' => 'Camila Santos Ridgehouse'
            ]
        );
        WeeklyProductionReviewCrew::query()->updateOrCreate(
            ['role_title' => 'Weekly Production Review crew 4 · Andre Oliveira Ridgehouse · Ridgehouse'],
            [
                'role_title' => 'Weekly Production Review crew 4 · Andre Oliveira Ridgehouse · Ridgehouse',
                'shift_name' => 'night',
                'station_name' => 'Andre Oliveira Ridgehouse',
                'overtime_ok' => false,
                'badge_code' => 'Medellin Badge 4',
                'emergency_name' => 'Andre Oliveira Ridgehouse'
            ]
        );
        WeeklyProductionReviewSupply::query()->updateOrCreate(
            ['item_name' => 'Weekly Production Review supply 1 · Lucia Santos Ridgehouse · Ridgehouse'],
            [
                'item_name' => 'Weekly Production Review supply 1 · Lucia Santos Ridgehouse · Ridgehouse',
                'pack_qty' => 16,
                'last_cost' => 3770.00,
                'preferred' => true,
                'contact_name' => 'Lucia Santos Ridgehouse',
                'currency_code' => 'Medellin Currency 1'
            ]
        );
        WeeklyProductionReviewSupply::query()->updateOrCreate(
            ['item_name' => 'Weekly Production Review supply 2 · Diego Oliveira Ridgehouse · Ridgehouse'],
            [
                'item_name' => 'Weekly Production Review supply 2 · Diego Oliveira Ridgehouse · Ridgehouse',
                'pack_qty' => 21,
                'last_cost' => 3794.00,
                'preferred' => false,
                'contact_name' => 'Diego Oliveira Ridgehouse',
                'currency_code' => 'Medellin Currency 2'
            ]
        );
        WeeklyProductionReviewSupply::query()->updateOrCreate(
            ['item_name' => 'Weekly Production Review supply 3 · Valentina Santos Ridgehouse · Ridgehouse'],
            [
                'item_name' => 'Weekly Production Review supply 3 · Valentina Santos Ridgehouse · Ridgehouse',
                'pack_qty' => 26,
                'last_cost' => 3818.00,
                'preferred' => true,
                'contact_name' => 'Valentina Santos Ridgehouse',
                'currency_code' => 'Medellin Currency 3'
            ]
        );
        WeeklyProductionReviewSupply::query()->updateOrCreate(
            ['item_name' => 'Weekly Production Review supply 4 · Noah Oliveira Ridgehouse · Ridgehouse'],
            [
                'item_name' => 'Weekly Production Review supply 4 · Noah Oliveira Ridgehouse · Ridgehouse',
                'pack_qty' => 31,
                'last_cost' => 3842.00,
                'preferred' => false,
                'contact_name' => 'Noah Oliveira Ridgehouse',
                'currency_code' => 'Medellin Currency 4'
            ]
        );
        WeeklyProductionReviewDiary::query()->updateOrCreate(
            ['owner_name' => 'Weekly Production Review diary 1 · Isabella Santos Ridgehouse · Ridgehouse'],
            [
                'owner_name' => 'Weekly Production Review diary 1 · Isabella Santos Ridgehouse · Ridgehouse',
                'follow_up_on' => '2026-12-06',
                'entry_body' => 'Weekly Production Review diary 1 · Isabella Santos Ridgehouse · Ridgehouse is a manufacturing row for Ridgehouse in Medellin, Colombia. The amount on this row is 3781.00 COP. It belongs on the Diary · Ridgehouse book and is not reused by another application.',
                'attachment_ref' => 'Medellin File reference 1',
                'diary_note' => 'Weekly Production Review diary 1 · Isabella Santos Ridgehouse · Ridgehouse is a manufacturing row for Ridgehouse in Medellin, Colombia. The amount on this row is 3781.00 COP. It belongs on the Diary · Ridgehouse book and is not reused by another application.',
                'happened_on' => '2026-12-06'
            ]
        );
        WeeklyProductionReviewDiary::query()->updateOrCreate(
            ['owner_name' => 'Weekly Production Review diary 2 · Leo Oliveira Ridgehouse · Ridgehouse'],
            [
                'owner_name' => 'Weekly Production Review diary 2 · Leo Oliveira Ridgehouse · Ridgehouse',
                'follow_up_on' => '2026-12-07',
                'entry_body' => 'Weekly Production Review diary 2 · Leo Oliveira Ridgehouse · Ridgehouse is a manufacturing row for Ridgehouse in Medellin, Colombia. The amount on this row is 3805.00 COP. It belongs on the Diary · Ridgehouse book and is not reused by another application.',
                'attachment_ref' => 'Medellin File reference 2',
                'diary_note' => 'Weekly Production Review diary 2 · Leo Oliveira Ridgehouse · Ridgehouse is a manufacturing row for Ridgehouse in Medellin, Colombia. The amount on this row is 3805.00 COP. It belongs on the Diary · Ridgehouse book and is not reused by another application.',
                'happened_on' => '2026-12-07'
            ]
        );
        WeeklyProductionReviewDiary::query()->updateOrCreate(
            ['owner_name' => 'Weekly Production Review diary 3 · Maya Santos Ridgehouse · Ridgehouse'],
            [
                'owner_name' => 'Weekly Production Review diary 3 · Maya Santos Ridgehouse · Ridgehouse',
                'follow_up_on' => '2026-12-08',
                'entry_body' => 'Weekly Production Review diary 3 · Maya Santos Ridgehouse · Ridgehouse is a manufacturing row for Ridgehouse in Medellin, Colombia. The amount on this row is 3829.00 COP. It belongs on the Diary · Ridgehouse book and is not reused by another application.',
                'attachment_ref' => 'Medellin File reference 3',
                'diary_note' => 'Weekly Production Review diary 3 · Maya Santos Ridgehouse · Ridgehouse is a manufacturing row for Ridgehouse in Medellin, Colombia. The amount on this row is 3829.00 COP. It belongs on the Diary · Ridgehouse book and is not reused by another application.',
                'happened_on' => '2026-12-08'
            ]
        );
        WeeklyProductionReviewDiary::query()->updateOrCreate(
            ['owner_name' => 'Weekly Production Review diary 4 · Owen Oliveira Ridgehouse · Ridgehouse'],
            [
                'owner_name' => 'Weekly Production Review diary 4 · Owen Oliveira Ridgehouse · Ridgehouse',
                'follow_up_on' => '2026-12-09',
                'entry_body' => 'Weekly Production Review diary 4 · Owen Oliveira Ridgehouse · Ridgehouse is a manufacturing row for Ridgehouse in Medellin, Colombia. The amount on this row is 3853.00 COP. It belongs on the Diary · Ridgehouse book and is not reused by another application.',
                'attachment_ref' => 'Medellin File reference 4',
                'diary_note' => 'Weekly Production Review diary 4 · Owen Oliveira Ridgehouse · Ridgehouse is a manufacturing row for Ridgehouse in Medellin, Colombia. The amount on this row is 3853.00 COP. It belongs on the Diary · Ridgehouse book and is not reused by another application.',
                'happened_on' => '2026-12-09'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'weekly-production-review-open'],
            [
                'title' => 'How Ridgehouse opens Weekly Production Review',
                'excerpt' => 'In Medellin, Ridgehouse runs Weekly Production Review as the daily book of the plant, from the first quote to the paid invoice.',
                'body' => 'Ridgehouse in Medellin runs Weekly Production Review from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'weekly-production-review-monday'],
            [
                'title' => 'Weekly Production Review Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Weekly Production Review, then Money · Ridgehouse, then Diary · Ridgehouse. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
