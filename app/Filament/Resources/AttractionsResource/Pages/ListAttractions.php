<?php

namespace App\Filament\Resources\AttractionsResource\Pages;

use App\Filament\Resources\AttractionsResource;
use App\Filament\Resources\AttractionsResource\Widgets\StatsOverview;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAttractions extends ListRecords
{
    protected static string $resource = AttractionsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array {
        return [
            StatsOverview::class
        ];
    }
}
