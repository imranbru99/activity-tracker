<?php

namespace App\Filament\DeskWidgets;

use App\Models\Activity;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Activity', (string) Activity::query()->count())
                ->description('Movelog records')
                ->color('primary'),
        ];
    }
}
