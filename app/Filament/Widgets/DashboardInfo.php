<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Carbon\Carbon;

class DashboardInfo extends Widget
{
    protected static string $view = 'filament.widgets.dashboard-info';
    
    // Make it take up the full width of the top
    protected int | string | array $columnSpan = 'full';

    public function getGreeting(): string
    {
        $hour = Carbon::now()->hour;
        if ($hour < 12) return 'Good Morning';
        if ($hour < 17) return 'Good Afternoon';
        return 'Good Evening';
    }
}