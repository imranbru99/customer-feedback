<?php

namespace App\Filament\DeskWidgets;

use App\Models\FeedbackNote;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Feedback', (string) FeedbackNote::query()->count())
                ->description('Feedbackline records')
                ->color('primary'),
        ];
    }
}
