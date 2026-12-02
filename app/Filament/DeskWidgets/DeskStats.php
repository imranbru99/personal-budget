<?php

namespace App\Filament\DeskWidgets;

use App\Models\HomeBudget;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Home budget', (string) HomeBudget::query()->count())
                ->description('Homepurse records')
                ->color('primary'),
        ];
    }
}
