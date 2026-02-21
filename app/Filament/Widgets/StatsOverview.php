<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\SafeRequest;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Всього звернень', SafeRequest::count())
                ->description('Дані з Navicat')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success')
                ->chart([7, 2, 10, 3, 15, 4, 17]), // Це додасть гарний графік у картку

            Stat::make('Критичні запити', SafeRequest::where('type', 'Шантаж')->count())
                ->description('Потребують уваги')
                ->color('danger'),
        ];
    }
}