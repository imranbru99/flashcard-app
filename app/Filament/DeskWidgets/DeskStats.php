<?php

namespace App\Filament\DeskWidgets;

use App\Models\FlashCard;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Cards', (string) FlashCard::query()->count())
                ->description('Cardstack records')
                ->color('primary'),
        ];
    }
}
