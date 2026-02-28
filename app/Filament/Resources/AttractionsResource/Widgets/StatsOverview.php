<?php

namespace App\Filament\Resources\AttractionsResource\Widgets;

use App\Models\attractions;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Attractions', attractions::all()->count()),
        ];
    }
}
