<?php

namespace App\Filament\DeskWidgets;

use App\Models\Goal;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Goals', (string) Goal::query()->count())
                ->description('Aimline records')
                ->color('primary'),
        ];
    }
}
