<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use App\Models\Homestay;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;
    
    protected int | string | array $columnSpan = 'full';
    
    protected function getStats(): array
    {
        $today = Carbon::today();
        
        // Today's bookings (new reservations created today)
        $todayBookings = Booking::whereDate('created_at', $today)->count();
        
        // Today's check-ins
        $todayCheckIns = Booking::where('status', 'paid')
            ->whereDate('check_in', $today)
            ->count();
        
        // This month's revenue
        $monthlyRevenue = Booking::where('status', 'paid')
            ->whereMonth('paid_at', Carbon::now()->month)
            ->whereYear('paid_at', Carbon::now()->year)
            ->sum('total_price');
        
        // Last month's revenue for comparison
        $lastMonthRevenue = Booking::where('status', 'paid')
            ->whereMonth('paid_at', Carbon::now()->subMonth()->month)
            ->whereYear('paid_at', Carbon::now()->subMonth()->year)
            ->sum('total_price');
        
        $revenueChange = $lastMonthRevenue > 0 
            ? round((($monthlyRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1) 
            : 0;
        
        // Total homestays
        $totalHomestays = Homestay::count();
        
        // Currently occupied rooms (check-in <= today && check-out > today)
        $occupiedRooms = Booking::where('status', 'paid')
            ->where('check_in', '<=', $today)
            ->where('check_out', '>', $today)
            ->count();
        
        // Available rooms
        $availableRooms = $totalHomestays - $occupiedRooms;
        
        // Occupancy rate
        $occupancyRate = $totalHomestays > 0 
            ? round(($occupiedRooms / $totalHomestays) * 100, 1) 
            : 0;
        
        // Total users
        $totalUsers = User::count();
        
        // Pending bookings (awaiting payment)
        $pendingBookings = Booking::where('status', 'pending')->count();
        
        // Today's revenue
        $todayRevenue = Booking::where('status', 'paid')
            ->whereDate('paid_at', $today)
            ->sum('total_price');
        
        return [
            Stat::make('Today\'s Reservations', $todayBookings)
                ->description($todayCheckIns . ' check-ins today')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->chart([7, 3, 4, 5, 6, $todayBookings])
                ->color('primary'),
                
            Stat::make('Available Rooms', $availableRooms)
                ->description($occupiedRooms . ' of ' . $totalHomestays . ' occupied')
                ->descriptionIcon('heroicon-m-home-modern')
                ->color($availableRooms > 0 ? 'success' : 'danger'),
                
            Stat::make('Monthly Revenue', 'Rp ' . number_format($monthlyRevenue, 0, ',', '.'))
                ->description($revenueChange >= 0 ? '+' . $revenueChange . '% from last month' : $revenueChange . '% from last month')
                ->descriptionIcon($revenueChange >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->chart([2, 4, 3, 5, 4, 6, $monthlyRevenue / 1000000])
                ->color($revenueChange >= 0 ? 'success' : 'danger'),
                
            Stat::make('Today\'s Revenue', 'Rp ' . number_format($todayRevenue, 0, ',', '.'))
                ->description('Payments received today')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('info'),
                
            Stat::make('Occupancy Rate', $occupancyRate . '%')
                ->description($occupiedRooms . ' rooms occupied')
                ->descriptionIcon('heroicon-m-chart-pie')
                ->chart([40, 50, 45, 60, 55, $occupancyRate])
                ->color($occupancyRate >= 70 ? 'success' : ($occupancyRate >= 40 ? 'warning' : 'danger')),
                
            Stat::make('Pending Bookings', $pendingBookings)
                ->description('Awaiting payment')
                ->descriptionIcon('heroicon-m-clock')
                ->color($pendingBookings > 0 ? 'warning' : 'success'),
        ];
    }
}
