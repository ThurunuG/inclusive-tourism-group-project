<?php

namespace App\Filament\Resources\AttractionsResource\Pages;

use App\Filament\Resources\AttractionsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAttractions extends EditRecord
{
    protected static string $resource = AttractionsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
