<?php

namespace App\Filament\DeskWidgets;

use App\Models\RetailTrainingTrackerRecord;
use App\Models\RetailTrainingTrackerParty;
use App\Models\RetailTrainingTrackerCash;
use App\Models\RetailTrainingTrackerCrew;
use App\Models\RetailTrainingTrackerSupply;
use App\Models\RetailTrainingTrackerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Retail Training Tracker', (string) RetailTrainingTrackerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Retail Training Tracker', (string) RetailTrainingTrackerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live party rows')->color('primary'),            Stat::make('Money · Fablelane', (string) RetailTrainingTrackerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Accra', (string) RetailTrainingTrackerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Retail Training Tracker', (string) RetailTrainingTrackerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Fablelane', (string) RetailTrainingTrackerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live diary rows')->color('primary'),
        ];
    }
}
