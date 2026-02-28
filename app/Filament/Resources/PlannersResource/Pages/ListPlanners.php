<?php

namespace App\Filament\Resources\PlannersResource\Pages;

use App\Filament\Resources\PlannersResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPlanners extends ListRecords
{
    protected static string $resource = PlannersResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
