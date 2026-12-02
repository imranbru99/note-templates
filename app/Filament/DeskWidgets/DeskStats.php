<?php

namespace App\Filament\DeskWidgets;

use App\Models\NoteStencil;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Stencils', (string) NoteStencil::query()->count())
                ->description('Stencil records')
                ->color('primary'),
        ];
    }
}
