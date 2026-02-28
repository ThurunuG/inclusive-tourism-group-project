<?php

namespace App\Filament\Resources\PlannersResource\Pages;

use App\Filament\Resources\PlannersResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPlanners extends EditRecord
{
    protected static string $resource = PlannersResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
