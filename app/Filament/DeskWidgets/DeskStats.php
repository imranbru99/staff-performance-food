<?php

namespace App\Filament\DeskWidgets;

use App\Models\StaffPerformanceFoodRecord;
use App\Models\StaffPerformanceFoodParty;
use App\Models\StaffPerformanceFoodCash;
use App\Models\StaffPerformanceFoodCrew;
use App\Models\StaffPerformanceFoodSupply;
use App\Models\StaffPerformanceFoodDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Staff Performance Food', (string) StaffPerformanceFoodRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Staff Performance Food', (string) StaffPerformanceFoodParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live party rows')->color('primary'),            Stat::make('Money · Sabledesk', (string) StaffPerformanceFoodCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Toronto', (string) StaffPerformanceFoodCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Staff Performance Food', (string) StaffPerformanceFoodSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Sabledesk', (string) StaffPerformanceFoodDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live diary rows')->color('primary'),
        ];
    }
}
