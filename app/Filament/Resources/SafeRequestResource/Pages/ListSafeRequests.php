<?php

namespace App\Filament\Resources\SafeRequestResource\Pages;

use App\Filament\Resources\SafeRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSafeRequests extends ListRecords
{
    protected static string $resource = SafeRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
