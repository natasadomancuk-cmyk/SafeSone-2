<?php

namespace App\Filament\Resources\SafeRequestResource\Pages;

use App\Filament\Resources\SafeRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSafeRequest extends EditRecord
{
    protected static string $resource = SafeRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
