<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Widgets\ChartWidget;
use Carbon\Carbon;

class BookingChart extends ChartWidget
{
    protected static ?string $heading = 'Booking Trends';
    
    protected static ?int $sort = 3;
    
    protected int | string | array $columnSpan = 'full';
    
    public ?string $filter = '30';

    protected function getFilters(): ?array
    {
        return [
            '7' => 'Last 7 days',
            '30' => 'Last 30 days',
            '90' => 'Last 90 days',
            '365' => 'Last year',
        ];
    }

    protected function getData(): array
    {
        $days = (int) $this->filter;
        $labels = [];
        $bookingsData = [];
        $revenueData = [];
        
        if ($days <= 30) {
            // Daily data for short periods
            for ($i = $days - 1; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                $labels[] = $date->format('d M');
                
                $bookingsData[] = Booking::whereDate('created_at', $date)->count();
                $revenueData[] = Booking::where('status', 'paid')
                    ->whereDate('paid_at', $date)
                    ->sum('total_price') / 100000; // In 100K for better visualization
            }
        } else {
            // Weekly data for longer periods
            $weeks = ceil($days / 7);
            for ($i = $weeks - 1; $i >= 0; $i--) {
                $weekStart = Carbon::now()->subWeeks($i)->startOfWeek();
                $weekEnd = Carbon::now()->subWeeks($i)->endOfWeek();
                $labels[] = $weekStart->format('d M');
                
                $bookingsData[] = Booking::whereBetween('created_at', [$weekStart, $weekEnd])->count();
                $revenueData[] = Booking::where('status', 'paid')
                    ->whereBetween('paid_at', [$weekStart, $weekEnd])
                    ->sum('total_price') / 100000;
            }
        }

        return [
            'datasets' => [
                [
                    'label' => 'Bookings',
                    'data' => $bookingsData,
                    'borderColor' => '#3B82F6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'fill' => true,
                    'tension' => 0.4,
                    'yAxisID' => 'y',
                ],
                [
                    'label' => 'Revenue (100K Rp)',
                    'data' => $revenueData,
                    'borderColor' => '#10B981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'fill' => true,
                    'tension' => 0.4,
                    'yAxisID' => 'y1',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
    
    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'type' => 'linear',
                    'display' => true,
                    'position' => 'left',
                    'title' => [
                        'display' => true,
                        'text' => 'Bookings',
                    ],
                ],
                'y1' => [
                    'type' => 'linear',
                    'display' => true,
                    'position' => 'right',
                    'title' => [
                        'display' => true,
                        'text' => 'Revenue (100K)',
                    ],
                    'grid' => [
                        'drawOnChartArea' => false,
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => true,
                ],
            ],
        ];
    }
}
