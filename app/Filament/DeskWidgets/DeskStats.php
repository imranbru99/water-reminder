<?php

namespace App\Filament\DeskWidgets;

use App\Models\WaterGlass;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Water', (string) WaterGlass::query()->count())
                ->description('Glasslog records')
                ->color('primary'),
        ];
    }
}
