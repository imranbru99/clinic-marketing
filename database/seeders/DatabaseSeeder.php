<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ClinicMarketingRecord;
use App\Models\ClinicMarketingParty;
use App\Models\ClinicMarketingCash;
use App\Models\ClinicMarketingCrew;
use App\Models\ClinicMarketingSupply;
use App\Models\ClinicMarketingDiary;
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
                'name' => 'Elmandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5500000331',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clinic-marketing.test'],
            [
                'name' => 'Mateo Silva Elmandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+55000003311',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@clinic-marketing.test'],
            [
                'name' => 'Sofia Pereira Elmandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+55000003312',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Elmandco',
            'legal_name' => 'Elmandco Clinic Marketing',
            'tagline' => 'Clinic Marketing in Sao Paulo',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Brazil',
            'city' => 'Sao Paulo',
            'currency' => 'BRL',
            'address' => '431 Avenida Paulista, Sao Paulo, Brazil',
            'timezone' => 'America/Sao_Paulo',
            'locale' => 'pt_BR',
            'company_phone' => '+5500000331',
            'company_email' => 'hello@clinic-marketing.test',
            'whatsapp' => '5500000331',
            'service_area' => 'Sao Paulo, Brazil',
            'tax_name' => 'ICMS',
            'tax_rate' => '18',
            'invoice_prefix' => 'ELMA-0331',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ClinicMarketingRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Marketing record 1 · Mateo Silva Elmandco · Elmandco'],
            [
                'chart_no' => 'Clinic Marketing record 1 · Mateo Silva Elmandco · Elmandco',
                'clinician_name' => 'Mateo Silva Elmandco',
                'fee_amount' => 1529.00,
                'priority_band' => 'low',
                'window_end' => '2026-12-08 08:15:00',
                'source_name' => 'Mateo Silva Elmandco'
            ]
        );
        ClinicMarketingRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Marketing record 2 · Sofia Pereira Elmandco · Elmandco'],
            [
                'chart_no' => 'Clinic Marketing record 2 · Sofia Pereira Elmandco · Elmandco',
                'clinician_name' => 'Sofia Pereira Elmandco',
                'fee_amount' => 1553.00,
                'priority_band' => 'normal',
                'window_end' => '2026-12-09 09:15:00',
                'source_name' => 'Sofia Pereira Elmandco'
            ]
        );
        ClinicMarketingRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Marketing record 3 · Camila Silva Elmandco · Elmandco'],
            [
                'chart_no' => 'Clinic Marketing record 3 · Camila Silva Elmandco · Elmandco',
                'clinician_name' => 'Camila Silva Elmandco',
                'fee_amount' => 1577.00,
                'priority_band' => 'high',
                'window_end' => '2026-12-10 10:15:00',
                'source_name' => 'Camila Silva Elmandco'
            ]
        );
        ClinicMarketingRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Marketing record 4 · Andre Pereira Elmandco · Elmandco'],
            [
                'chart_no' => 'Clinic Marketing record 4 · Andre Pereira Elmandco · Elmandco',
                'clinician_name' => 'Andre Pereira Elmandco',
                'fee_amount' => 1601.00,
                'priority_band' => 'urgent',
                'window_end' => '2026-12-11 11:15:00',
                'source_name' => 'Andre Pereira Elmandco'
            ]
        );
        ClinicMarketingParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Marketing party 1 · Lucia Silva Elmandco · Elmandco'],
            [
                'patient_name' => 'Clinic Marketing party 1 · Lucia Silva Elmandco · Elmandco',
                'chart_no' => 'Sao Paulo Chart 1',
                'visit_count' => 63,
                'next_visit' => '2026-12-08',
                'quantity_count' => 63,
                'external_ref' => 'Sao Paulo External reference 1'
            ]
        );
        ClinicMarketingParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Marketing party 2 · Diego Pereira Elmandco · Elmandco'],
            [
                'patient_name' => 'Clinic Marketing party 2 · Diego Pereira Elmandco · Elmandco',
                'chart_no' => 'Sao Paulo Chart 2',
                'visit_count' => 68,
                'next_visit' => '2026-12-09',
                'quantity_count' => 68,
                'external_ref' => 'Sao Paulo External reference 2'
            ]
        );
        ClinicMarketingParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Marketing party 3 · Valentina Silva Elmandco · Elmandco'],
            [
                'patient_name' => 'Clinic Marketing party 3 · Valentina Silva Elmandco · Elmandco',
                'chart_no' => 'Sao Paulo Chart 3',
                'visit_count' => 73,
                'next_visit' => '2026-12-10',
                'quantity_count' => 73,
                'external_ref' => 'Sao Paulo External reference 3'
            ]
        );
        ClinicMarketingParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Marketing party 4 · Noah Pereira Elmandco · Elmandco'],
            [
                'patient_name' => 'Clinic Marketing party 4 · Noah Pereira Elmandco · Elmandco',
                'chart_no' => 'Sao Paulo Chart 4',
                'visit_count' => 78,
                'next_visit' => '2026-12-11',
                'quantity_count' => 78,
                'external_ref' => 'Sao Paulo External reference 4'
            ]
        );
        ClinicMarketingCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Marketing cash 1 · Isabella Silva Elmandco · Elmandco'],
            [
                'reference_code' => 'Clinic Marketing cash 1 · Isabella Silva Elmandco · Elmandco',
                'chase_on' => '2026-12-08',
                'receipt_sent' => true,
                'issued_on' => '2026-12-08',
                'tax_amount' => 1551.00,
                'paid_amount' => 1551.00
            ]
        );
        ClinicMarketingCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Marketing cash 2 · Leo Pereira Elmandco · Elmandco'],
            [
                'reference_code' => 'Clinic Marketing cash 2 · Leo Pereira Elmandco · Elmandco',
                'chase_on' => '2026-12-09',
                'receipt_sent' => false,
                'issued_on' => '2026-12-09',
                'tax_amount' => 1575.00,
                'paid_amount' => 1575.00
            ]
        );
        ClinicMarketingCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Marketing cash 3 · Maya Silva Elmandco · Elmandco'],
            [
                'reference_code' => 'Clinic Marketing cash 3 · Maya Silva Elmandco · Elmandco',
                'chase_on' => '2026-12-10',
                'receipt_sent' => true,
                'issued_on' => '2026-12-10',
                'tax_amount' => 1599.00,
                'paid_amount' => 1599.00
            ]
        );
        ClinicMarketingCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Marketing cash 4 · Owen Pereira Elmandco · Elmandco'],
            [
                'reference_code' => 'Clinic Marketing cash 4 · Owen Pereira Elmandco · Elmandco',
                'chase_on' => '2026-12-11',
                'receipt_sent' => false,
                'issued_on' => '2026-12-11',
                'tax_amount' => 1623.00,
                'paid_amount' => 1623.00
            ]
        );
        ClinicMarketingCrew::query()->updateOrCreate(
            ['station_name' => 'Clinic Marketing crew 1 · Mateo Silva Elmandco · Elmandco'],
            [
                'station_name' => 'Clinic Marketing crew 1 · Mateo Silva Elmandco · Elmandco',
                'badge_code' => 'Sao Paulo Badge 1',
                'emergency_name' => 'Mateo Silva Elmandco',
                'language_name' => 'Mateo Silva Elmandco',
                'shift_name' => 'open',
                'hired_on' => '2026-12-08'
            ]
        );
        ClinicMarketingCrew::query()->updateOrCreate(
            ['station_name' => 'Clinic Marketing crew 2 · Sofia Pereira Elmandco · Elmandco'],
            [
                'station_name' => 'Clinic Marketing crew 2 · Sofia Pereira Elmandco · Elmandco',
                'badge_code' => 'Sao Paulo Badge 2',
                'emergency_name' => 'Sofia Pereira Elmandco',
                'language_name' => 'Sofia Pereira Elmandco',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-09'
            ]
        );
        ClinicMarketingCrew::query()->updateOrCreate(
            ['station_name' => 'Clinic Marketing crew 3 · Camila Silva Elmandco · Elmandco'],
            [
                'station_name' => 'Clinic Marketing crew 3 · Camila Silva Elmandco · Elmandco',
                'badge_code' => 'Sao Paulo Badge 3',
                'emergency_name' => 'Camila Silva Elmandco',
                'language_name' => 'Camila Silva Elmandco',
                'shift_name' => 'close',
                'hired_on' => '2026-12-10'
            ]
        );
        ClinicMarketingCrew::query()->updateOrCreate(
            ['station_name' => 'Clinic Marketing crew 4 · Andre Pereira Elmandco · Elmandco'],
            [
                'station_name' => 'Clinic Marketing crew 4 · Andre Pereira Elmandco · Elmandco',
                'badge_code' => 'Sao Paulo Badge 4',
                'emergency_name' => 'Andre Pereira Elmandco',
                'language_name' => 'Andre Pereira Elmandco',
                'shift_name' => 'night',
                'hired_on' => '2026-12-11'
            ]
        );
        ClinicMarketingSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Marketing supply 1 · Lucia Silva Elmandco · Elmandco'],
            [
                'sku_code' => 'Clinic Marketing supply 1 · Lucia Silva Elmandco · Elmandco',
                'next_delivery' => '2026-12-08',
                'min_order' => 63,
                'contract_until' => '2026-12-08',
                'quality_ok' => true,
                'currency_code' => 'Sao Paulo Currency 1'
            ]
        );
        ClinicMarketingSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Marketing supply 2 · Diego Pereira Elmandco · Elmandco'],
            [
                'sku_code' => 'Clinic Marketing supply 2 · Diego Pereira Elmandco · Elmandco',
                'next_delivery' => '2026-12-09',
                'min_order' => 68,
                'contract_until' => '2026-12-09',
                'quality_ok' => false,
                'currency_code' => 'Sao Paulo Currency 2'
            ]
        );
        ClinicMarketingSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Marketing supply 3 · Valentina Silva Elmandco · Elmandco'],
            [
                'sku_code' => 'Clinic Marketing supply 3 · Valentina Silva Elmandco · Elmandco',
                'next_delivery' => '2026-12-10',
                'min_order' => 73,
                'contract_until' => '2026-12-10',
                'quality_ok' => true,
                'currency_code' => 'Sao Paulo Currency 3'
            ]
        );
        ClinicMarketingSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Marketing supply 4 · Noah Pereira Elmandco · Elmandco'],
            [
                'sku_code' => 'Clinic Marketing supply 4 · Noah Pereira Elmandco · Elmandco',
                'next_delivery' => '2026-12-11',
                'min_order' => 78,
                'contract_until' => '2026-12-11',
                'quality_ok' => false,
                'currency_code' => 'Sao Paulo Currency 4'
            ]
        );
        ClinicMarketingDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Clinic Marketing diary 1 · Isabella Silva Elmandco · Elmandco'],
            [
                'attachment_ref' => 'Clinic Marketing diary 1 · Isabella Silva Elmandco · Elmandco',
                'public_flag' => true,
                'next_step' => 'Sao Paulo Next step 1',
                'diary_note' => 'Clinic Marketing diary 1 · Isabella Silva Elmandco · Elmandco is a healthcare row for Elmandco in Sao Paulo, Brazil. The amount on this row is 1584.00 BRL. It belongs on the Diary · Elmandco book and is not reused by another application.',
                'happened_at' => '2026-12-08 08:15:00',
                'severity' => 'info'
            ]
        );
        ClinicMarketingDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Clinic Marketing diary 2 · Leo Pereira Elmandco · Elmandco'],
            [
                'attachment_ref' => 'Clinic Marketing diary 2 · Leo Pereira Elmandco · Elmandco',
                'public_flag' => false,
                'next_step' => 'Sao Paulo Next step 2',
                'diary_note' => 'Clinic Marketing diary 2 · Leo Pereira Elmandco · Elmandco is a healthcare row for Elmandco in Sao Paulo, Brazil. The amount on this row is 1608.00 BRL. It belongs on the Diary · Elmandco book and is not reused by another application.',
                'happened_at' => '2026-12-09 09:15:00',
                'severity' => 'watch'
            ]
        );
        ClinicMarketingDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Clinic Marketing diary 3 · Maya Silva Elmandco · Elmandco'],
            [
                'attachment_ref' => 'Clinic Marketing diary 3 · Maya Silva Elmandco · Elmandco',
                'public_flag' => true,
                'next_step' => 'Sao Paulo Next step 3',
                'diary_note' => 'Clinic Marketing diary 3 · Maya Silva Elmandco · Elmandco is a healthcare row for Elmandco in Sao Paulo, Brazil. The amount on this row is 1632.00 BRL. It belongs on the Diary · Elmandco book and is not reused by another application.',
                'happened_at' => '2026-12-10 10:15:00',
                'severity' => 'act'
            ]
        );
        ClinicMarketingDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Clinic Marketing diary 4 · Owen Pereira Elmandco · Elmandco'],
            [
                'attachment_ref' => 'Clinic Marketing diary 4 · Owen Pereira Elmandco · Elmandco',
                'public_flag' => false,
                'next_step' => 'Sao Paulo Next step 4',
                'diary_note' => 'Clinic Marketing diary 4 · Owen Pereira Elmandco · Elmandco is a healthcare row for Elmandco in Sao Paulo, Brazil. The amount on this row is 1656.00 BRL. It belongs on the Diary · Elmandco book and is not reused by another application.',
                'happened_at' => '2026-12-11 11:15:00',
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'clinic-marketing-open'],
            [
                'title' => 'How Elmandco opens Clinic Marketing',
                'excerpt' => 'Elmandco keeps Clinic Marketing on one screen so a healthcare team in Sao Paulo can see jobs, stock, and cash together.',
                'body' => 'Elmandco in Sao Paulo runs Clinic Marketing from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'clinic-marketing-monday'],
            [
                'title' => 'Clinic Marketing Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Clinic Marketing, then Money · Elmandco, then Diary · Elmandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
