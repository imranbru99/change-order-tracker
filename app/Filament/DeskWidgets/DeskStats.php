<?php

namespace App\Filament\DeskWidgets;

use App\Models\ChangeOrderTrackerRecord;
use App\Models\ChangeOrderTrackerParty;
use App\Models\ChangeOrderTrackerCash;
use App\Models\ChangeOrderTrackerCrew;
use App\Models\ChangeOrderTrackerSupply;
use App\Models\ChangeOrderTrackerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Change Order Tracker', (string) ChangeOrderTrackerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Change Order Tracker', (string) ChangeOrderTrackerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live party rows')->color('primary'),            Stat::make('Money · Pebbleforge', (string) ChangeOrderTrackerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Santiago', (string) ChangeOrderTrackerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Change Order Tracker', (string) ChangeOrderTrackerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Pebbleforge', (string) ChangeOrderTrackerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live diary rows')->color('primary'),
        ];
    }
}
