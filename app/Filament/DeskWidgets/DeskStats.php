<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClinicMarketingRecord;
use App\Models\ClinicMarketingParty;
use App\Models\ClinicMarketingCash;
use App\Models\ClinicMarketingCrew;
use App\Models\ClinicMarketingSupply;
use App\Models\ClinicMarketingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Clinic Marketing', (string) ClinicMarketingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Clinic Marketing', (string) ClinicMarketingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live party rows')->color('primary'),            Stat::make('Money · Elmandco', (string) ClinicMarketingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Sao Paulo', (string) ClinicMarketingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Clinic Marketing', (string) ClinicMarketingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Elmandco', (string) ClinicMarketingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live diary rows')->color('primary'),
        ];
    }
}
