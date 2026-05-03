<?php

namespace App\Filament\Widgets;

use App\Models\Donation;
use Filament\Widgets\ChartWidget;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DonationTrendsChart extends ChartWidget
{
    protected static ?string $heading = 'Donation Trends (Last 30 Days)';
    protected static ?int $sort = 2; 
    protected int | string | array $columnSpan = 'full'; 
    protected static ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $startDate = Carbon::now()->subDays(30);
        $endDate = Carbon::now();

        $donations = Donation::where('status', 'successful')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(amount) as total_amount')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $labels = [];
        $data = [];

        for ($date = $startDate; $date->lte($endDate); $date->addDay()) {
            $formattedDate = $date->format('Y-m-d');
            $labels[] = $date->format('M d');

            $donation = $donations->firstWhere('date', $formattedDate);
            $data[] = $donation ? $donation->total_amount : 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Donations ($)',
                    'data' => $data,
                    'borderColor' => '#3b82f6', 
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'fill' => 'start',
                    'tension' => 0.4, 
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}