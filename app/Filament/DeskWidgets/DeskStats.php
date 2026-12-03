<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProfessionalDashboardRecord;
use App\Models\ProfessionalDashboardParty;
use App\Models\ProfessionalDashboardCash;
use App\Models\ProfessionalDashboardCrew;
use App\Models\ProfessionalDashboardSupply;
use App\Models\ProfessionalDashboardDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Professional Dashboard', (string) ProfessionalDashboardRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Professional Dashboard', (string) ProfessionalDashboardParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live party rows')->color('primary'),            Stat::make('Money · Rivergate', (string) ProfessionalDashboardCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · London', (string) ProfessionalDashboardCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Professional Dashboard', (string) ProfessionalDashboardSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Rivergate', (string) ProfessionalDashboardDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live diary rows')->color('primary'),
        ];
    }
}
