<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProfessionalDashboardRecord;
use App\Models\ProfessionalDashboardParty;
use App\Models\ProfessionalDashboardCash;
use App\Models\ProfessionalDashboardCrew;
use App\Models\ProfessionalDashboardSupply;
use App\Models\ProfessionalDashboardDiary;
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
                'name' => 'Rivergate Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4400000611',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@professional-dashboard.test'],
            [
                'name' => 'Elena Berg Rivergate',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+44000006111',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@professional-dashboard.test'],
            [
                'name' => 'Jonas Rossi Rivergate',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+44000006112',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Rivergate',
            'legal_name' => 'Rivergate Professional Dashboard',
            'tagline' => 'Professional Dashboard in London',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'United Kingdom',
            'city' => 'London',
            'currency' => 'GBP',
            'address' => '711 High Street, London, United Kingdom',
            'timezone' => 'Europe/London',
            'locale' => 'en_GB',
            'company_phone' => '+4400000611',
            'company_email' => 'hello@professional-dashboard.test',
            'whatsapp' => '4400000611',
            'service_area' => 'London, United Kingdom',
            'tax_name' => 'VAT',
            'tax_rate' => '20',
            'invoice_prefix' => 'RIVE-0611',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ProfessionalDashboardRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Dashboard record 1 · Elena Berg Rivergate · Rivergate'],
            [
                'matter_code' => 'Professional Dashboard record 1 · Elena Berg Rivergate · Rivergate',
                'client_name' => 'Elena Berg Rivergate',
                'handler_name' => 'Elena Berg Rivergate',
                'tax_amount' => 2049.00,
                'approved_flag' => true,
                'sequence_no' => 73
            ]
        );
        ProfessionalDashboardRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Dashboard record 2 · Jonas Rossi Rivergate · Rivergate'],
            [
                'matter_code' => 'Professional Dashboard record 2 · Jonas Rossi Rivergate · Rivergate',
                'client_name' => 'Jonas Rossi Rivergate',
                'handler_name' => 'Jonas Rossi Rivergate',
                'tax_amount' => 2073.00,
                'approved_flag' => false,
                'sequence_no' => 78
            ]
        );
        ProfessionalDashboardRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Dashboard record 3 · Ines Berg Rivergate · Rivergate'],
            [
                'matter_code' => 'Professional Dashboard record 3 · Ines Berg Rivergate · Rivergate',
                'client_name' => 'Ines Berg Rivergate',
                'handler_name' => 'Ines Berg Rivergate',
                'tax_amount' => 2097.00,
                'approved_flag' => true,
                'sequence_no' => 83
            ]
        );
        ProfessionalDashboardRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Dashboard record 4 · Hugo Rossi Rivergate · Rivergate'],
            [
                'matter_code' => 'Professional Dashboard record 4 · Hugo Rossi Rivergate · Rivergate',
                'client_name' => 'Hugo Rossi Rivergate',
                'handler_name' => 'Hugo Rossi Rivergate',
                'tax_amount' => 2121.00,
                'approved_flag' => false,
                'sequence_no' => 88
            ]
        );
        ProfessionalDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Professional Dashboard party 1 · Greta Berg Rivergate · Rivergate'],
            [
                'account_name' => 'Professional Dashboard party 1 · Greta Berg Rivergate · Rivergate',
                'contact_name' => 'Greta Berg Rivergate',
                'reference_code' => 'London Reference 1',
                'due_on' => '2026-12-18',
                'approved_flag' => true,
                'renewal_on' => '2026-12-18'
            ]
        );
        ProfessionalDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Professional Dashboard party 2 · Luca Rossi Rivergate · Rivergate'],
            [
                'account_name' => 'Professional Dashboard party 2 · Luca Rossi Rivergate · Rivergate',
                'contact_name' => 'Luca Rossi Rivergate',
                'reference_code' => 'London Reference 2',
                'due_on' => '2026-12-19',
                'approved_flag' => false,
                'renewal_on' => '2026-12-19'
            ]
        );
        ProfessionalDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Professional Dashboard party 3 · Freya Berg Rivergate · Rivergate'],
            [
                'account_name' => 'Professional Dashboard party 3 · Freya Berg Rivergate · Rivergate',
                'contact_name' => 'Freya Berg Rivergate',
                'reference_code' => 'London Reference 3',
                'due_on' => '2026-12-20',
                'approved_flag' => true,
                'renewal_on' => '2026-12-20'
            ]
        );
        ProfessionalDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Professional Dashboard party 4 · Mateo Rossi Rivergate · Rivergate'],
            [
                'account_name' => 'Professional Dashboard party 4 · Mateo Rossi Rivergate · Rivergate',
                'contact_name' => 'Mateo Rossi Rivergate',
                'reference_code' => 'London Reference 4',
                'due_on' => '2026-12-21',
                'approved_flag' => false,
                'renewal_on' => '2026-12-21'
            ]
        );
        ProfessionalDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Professional Dashboard cash 1 · Clara Berg Rivergate · Rivergate'],
            [
                'money_title' => 'Professional Dashboard cash 1 · Clara Berg Rivergate · Rivergate',
                'tax_amount' => 2071.00,
                'paid_amount' => 2071.00,
                'late_fee' => 2071.00,
                'approved_flag' => true,
                'money_note' => 'Professional Dashboard cash 1 · Clara Berg Rivergate · Rivergate is a professional services row for Rivergate in London, United Kingdom. The amount on this row is 2071.00 GBP. It belongs on the Money · Rivergate book and is not reused by another application.'
            ]
        );
        ProfessionalDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Professional Dashboard cash 2 · Soren Rossi Rivergate · Rivergate'],
            [
                'money_title' => 'Professional Dashboard cash 2 · Soren Rossi Rivergate · Rivergate',
                'tax_amount' => 2095.00,
                'paid_amount' => 2095.00,
                'late_fee' => 2095.00,
                'approved_flag' => false,
                'money_note' => 'Professional Dashboard cash 2 · Soren Rossi Rivergate · Rivergate is a professional services row for Rivergate in London, United Kingdom. The amount on this row is 2095.00 GBP. It belongs on the Money · Rivergate book and is not reused by another application.'
            ]
        );
        ProfessionalDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Professional Dashboard cash 3 · Petra Berg Rivergate · Rivergate'],
            [
                'money_title' => 'Professional Dashboard cash 3 · Petra Berg Rivergate · Rivergate',
                'tax_amount' => 2119.00,
                'paid_amount' => 2119.00,
                'late_fee' => 2119.00,
                'approved_flag' => true,
                'money_note' => 'Professional Dashboard cash 3 · Petra Berg Rivergate · Rivergate is a professional services row for Rivergate in London, United Kingdom. The amount on this row is 2119.00 GBP. It belongs on the Money · Rivergate book and is not reused by another application.'
            ]
        );
        ProfessionalDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Professional Dashboard cash 4 · Nolan Rossi Rivergate · Rivergate'],
            [
                'money_title' => 'Professional Dashboard cash 4 · Nolan Rossi Rivergate · Rivergate',
                'tax_amount' => 2143.00,
                'paid_amount' => 2143.00,
                'late_fee' => 2143.00,
                'approved_flag' => false,
                'money_note' => 'Professional Dashboard cash 4 · Nolan Rossi Rivergate · Rivergate is a professional services row for Rivergate in London, United Kingdom. The amount on this row is 2143.00 GBP. It belongs on the Money · Rivergate book and is not reused by another application.'
            ]
        );
        ProfessionalDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional Dashboard crew 1 · Elena Berg Rivergate · Rivergate'],
            [
                'crew_name' => 'Professional Dashboard crew 1 · Elena Berg Rivergate · Rivergate',
                'hours_week' => 73,
                'active_crew' => true,
                'station_name' => 'Elena Berg Rivergate',
                'skill_name' => 'Elena Berg Rivergate',
                'emergency_name' => 'Elena Berg Rivergate'
            ]
        );
        ProfessionalDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional Dashboard crew 2 · Jonas Rossi Rivergate · Rivergate'],
            [
                'crew_name' => 'Professional Dashboard crew 2 · Jonas Rossi Rivergate · Rivergate',
                'hours_week' => 78,
                'active_crew' => false,
                'station_name' => 'Jonas Rossi Rivergate',
                'skill_name' => 'Jonas Rossi Rivergate',
                'emergency_name' => 'Jonas Rossi Rivergate'
            ]
        );
        ProfessionalDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional Dashboard crew 3 · Ines Berg Rivergate · Rivergate'],
            [
                'crew_name' => 'Professional Dashboard crew 3 · Ines Berg Rivergate · Rivergate',
                'hours_week' => 83,
                'active_crew' => true,
                'station_name' => 'Ines Berg Rivergate',
                'skill_name' => 'Ines Berg Rivergate',
                'emergency_name' => 'Ines Berg Rivergate'
            ]
        );
        ProfessionalDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional Dashboard crew 4 · Hugo Rossi Rivergate · Rivergate'],
            [
                'crew_name' => 'Professional Dashboard crew 4 · Hugo Rossi Rivergate · Rivergate',
                'hours_week' => 88,
                'active_crew' => false,
                'station_name' => 'Hugo Rossi Rivergate',
                'skill_name' => 'Hugo Rossi Rivergate',
                'emergency_name' => 'Hugo Rossi Rivergate'
            ]
        );
        ProfessionalDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Professional Dashboard supply 1 · Greta Berg Rivergate · Rivergate'],
            [
                'supplier_name' => 'Professional Dashboard supply 1 · Greta Berg Rivergate · Rivergate',
                'preferred' => true,
                'contact_name' => 'Greta Berg Rivergate',
                'min_order' => 73,
                'warehouse_name' => 'Greta Berg Rivergate',
                'supply_note' => 'Professional Dashboard supply 1 · Greta Berg Rivergate · Rivergate is a professional services row for Rivergate in London, United Kingdom. The amount on this row is 2093.00 GBP. It belongs on the Suppliers · Professional Dashboard book and is not reused by another application.'
            ]
        );
        ProfessionalDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Professional Dashboard supply 2 · Luca Rossi Rivergate · Rivergate'],
            [
                'supplier_name' => 'Professional Dashboard supply 2 · Luca Rossi Rivergate · Rivergate',
                'preferred' => false,
                'contact_name' => 'Luca Rossi Rivergate',
                'min_order' => 78,
                'warehouse_name' => 'Luca Rossi Rivergate',
                'supply_note' => 'Professional Dashboard supply 2 · Luca Rossi Rivergate · Rivergate is a professional services row for Rivergate in London, United Kingdom. The amount on this row is 2117.00 GBP. It belongs on the Suppliers · Professional Dashboard book and is not reused by another application.'
            ]
        );
        ProfessionalDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Professional Dashboard supply 3 · Freya Berg Rivergate · Rivergate'],
            [
                'supplier_name' => 'Professional Dashboard supply 3 · Freya Berg Rivergate · Rivergate',
                'preferred' => true,
                'contact_name' => 'Freya Berg Rivergate',
                'min_order' => 83,
                'warehouse_name' => 'Freya Berg Rivergate',
                'supply_note' => 'Professional Dashboard supply 3 · Freya Berg Rivergate · Rivergate is a professional services row for Rivergate in London, United Kingdom. The amount on this row is 2141.00 GBP. It belongs on the Suppliers · Professional Dashboard book and is not reused by another application.'
            ]
        );
        ProfessionalDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Professional Dashboard supply 4 · Mateo Rossi Rivergate · Rivergate'],
            [
                'supplier_name' => 'Professional Dashboard supply 4 · Mateo Rossi Rivergate · Rivergate',
                'preferred' => false,
                'contact_name' => 'Mateo Rossi Rivergate',
                'min_order' => 88,
                'warehouse_name' => 'Mateo Rossi Rivergate',
                'supply_note' => 'Professional Dashboard supply 4 · Mateo Rossi Rivergate · Rivergate is a professional services row for Rivergate in London, United Kingdom. The amount on this row is 2165.00 GBP. It belongs on the Suppliers · Professional Dashboard book and is not reused by another application.'
            ]
        );
        ProfessionalDashboardDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Dashboard diary 1 · Clara Berg Rivergate · Rivergate'],
            [
                'owner_name' => 'Professional Dashboard diary 1 · Clara Berg Rivergate · Rivergate',
                'location_name' => 'Clara Berg Rivergate',
                'closed_flag' => true,
                'minutes_spent' => 73,
                'happened_on' => '2026-12-18',
                'happened_at' => '2026-12-18 08:15:00'
            ]
        );
        ProfessionalDashboardDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Dashboard diary 2 · Soren Rossi Rivergate · Rivergate'],
            [
                'owner_name' => 'Professional Dashboard diary 2 · Soren Rossi Rivergate · Rivergate',
                'location_name' => 'Soren Rossi Rivergate',
                'closed_flag' => false,
                'minutes_spent' => 78,
                'happened_on' => '2026-12-19',
                'happened_at' => '2026-12-19 09:15:00'
            ]
        );
        ProfessionalDashboardDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Dashboard diary 3 · Petra Berg Rivergate · Rivergate'],
            [
                'owner_name' => 'Professional Dashboard diary 3 · Petra Berg Rivergate · Rivergate',
                'location_name' => 'Petra Berg Rivergate',
                'closed_flag' => true,
                'minutes_spent' => 83,
                'happened_on' => '2026-12-20',
                'happened_at' => '2026-12-20 10:15:00'
            ]
        );
        ProfessionalDashboardDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Dashboard diary 4 · Nolan Rossi Rivergate · Rivergate'],
            [
                'owner_name' => 'Professional Dashboard diary 4 · Nolan Rossi Rivergate · Rivergate',
                'location_name' => 'Nolan Rossi Rivergate',
                'closed_flag' => false,
                'minutes_spent' => 88,
                'happened_on' => '2026-12-21',
                'happened_at' => '2026-12-21 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'professional-dashboard-open'],
            [
                'title' => 'How Rivergate opens Professional Dashboard',
                'excerpt' => 'Rivergate keeps Professional Dashboard on one screen so a professional services team in London can see jobs, stock, and cash together.',
                'body' => 'Rivergate in London runs Professional Dashboard from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'professional-dashboard-monday'],
            [
                'title' => 'Professional Dashboard Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Professional Dashboard, then Money · Rivergate, then Diary · Rivergate. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
