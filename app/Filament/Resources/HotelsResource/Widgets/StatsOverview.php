<?php

namespace App\Filament\Resources\HotelsResource\Widgets;

use App\Models\hotels;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Hotels', hotels::all()->count()),
        ];
    }
}
