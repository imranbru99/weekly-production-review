<?php

namespace App\Filament\DeskWidgets;

use App\Models\WeeklyProductionReviewRecord;
use App\Models\WeeklyProductionReviewParty;
use App\Models\WeeklyProductionReviewCash;
use App\Models\WeeklyProductionReviewCrew;
use App\Models\WeeklyProductionReviewSupply;
use App\Models\WeeklyProductionReviewDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Weekly Production Review', (string) WeeklyProductionReviewRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Weekly Production Review', (string) WeeklyProductionReviewParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live party rows')->color('primary'),            Stat::make('Money · Ridgehouse', (string) WeeklyProductionReviewCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Medellin', (string) WeeklyProductionReviewCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Weekly Production Review', (string) WeeklyProductionReviewSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Ridgehouse', (string) WeeklyProductionReviewDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live diary rows')->color('primary'),
        ];
    }
}
