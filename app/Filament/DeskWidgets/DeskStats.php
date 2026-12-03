<?php

namespace App\Filament\DeskWidgets;

use App\Models\FarmAccountingRecord;
use App\Models\FarmAccountingParty;
use App\Models\FarmAccountingCash;
use App\Models\FarmAccountingCrew;
use App\Models\FarmAccountingSupply;
use App\Models\FarmAccountingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Farm Accounting', (string) FarmAccountingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Farm Accounting', (string) FarmAccountingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live party rows')->color('primary'),            Stat::make('Money · Fieldpost', (string) FarmAccountingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Mumbai', (string) FarmAccountingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Farm Accounting', (string) FarmAccountingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Fieldpost', (string) FarmAccountingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live diary rows')->color('primary'),
        ];
    }
}
