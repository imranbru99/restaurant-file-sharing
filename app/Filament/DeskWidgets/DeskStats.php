<?php

namespace App\Filament\DeskWidgets;

use App\Models\RestaurantFileSharingRecord;
use App\Models\RestaurantFileSharingParty;
use App\Models\RestaurantFileSharingCash;
use App\Models\RestaurantFileSharingCrew;
use App\Models\RestaurantFileSharingSupply;
use App\Models\RestaurantFileSharingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Restaurant File Sharing', (string) RestaurantFileSharingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Restaurant File Sharing', (string) RestaurantFileSharingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live party rows')->color('primary'),            Stat::make('Money · Timberdesk', (string) RestaurantFileSharingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Mexico City', (string) RestaurantFileSharingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Restaurant File Sharing', (string) RestaurantFileSharingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Timberdesk', (string) RestaurantFileSharingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live diary rows')->color('primary'),
        ];
    }
}
