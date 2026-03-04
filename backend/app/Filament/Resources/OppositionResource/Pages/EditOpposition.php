<?php

namespace App\Filament\Resources\OppositionResource\Pages;

use App\Filament\Resources\OppositionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditOpposition extends EditRecord
{
    protected static string $resource = OppositionResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\DeleteAction::make()];
    }
}
