<?php

namespace App\Filament\DeskWidgets;

use App\Models\KitchenDisplaySystemRecord;
use App\Models\KitchenDisplaySystemParty;
use App\Models\KitchenDisplaySystemCash;
use App\Models\KitchenDisplaySystemCrew;
use App\Models\KitchenDisplaySystemSupply;
use App\Models\KitchenDisplaySystemDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Kitchen Display System', (string) KitchenDisplaySystemRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Kitchen Display System', (string) KitchenDisplaySystemParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live party rows')->color('primary'),            Stat::make('Money · Hearthworks', (string) KitchenDisplaySystemCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Taipei', (string) KitchenDisplaySystemCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Kitchen Display System', (string) KitchenDisplaySystemSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Hearthworks', (string) KitchenDisplaySystemDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live diary rows')->color('primary'),
        ];
    }
}
