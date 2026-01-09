<?php

namespace App\Filament\Pages;

use App\Models\Booking;
use App\Models\Homestay;
use Filament\Pages\Page;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Response;

class Reports extends Page implements HasForms
{
    use InteractsWithForms;
    
    protected static ?string $navigationIcon = 'heroicon-o-document-chart-bar';
    
    protected static ?string $navigationGroup = 'Reports';
    
    protected static ?string $title = 'Reports & Analytics';

    protected static string $view = 'filament.pages.reports';
    
    public ?string $report_type = 'daily';
    public ?string $start_date = null;
    public ?string $end_date = null;
    
    public array $reportData = [];

    public function mount(): void
    {
        $this->start_date = Carbon::now()->startOfMonth()->format('Y-m-d');
        $this->end_date = Carbon::now()->format('Y-m-d');
        $this->generateReport();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('report_type')
                    ->label('Report Type')
                    ->options([
                        'daily' => 'Daily Report',
                        'monthly' => 'Monthly Report',
                        'revenue' => 'Revenue Report',
                        'occupancy' => 'Occupancy Report',
                    ])
                    ->default('daily')
                    ->live(),
                DatePicker::make('start_date')
                    ->label('Start Date')
                    ->default(now()->startOfMonth()),
                DatePicker::make('end_date')
                    ->label('End Date')
                    ->default(now()),
            ])
            ->columns(3);
    }

    public function generateReport(): void
    {
        $startDate = Carbon::parse($this->start_date);
        $endDate = Carbon::parse($this->end_date);
        
        switch ($this->report_type) {
            case 'daily':
                $this->reportData = $this->getDailyReport($startDate, $endDate);
                break;
            case 'monthly':
                $this->reportData = $this->getMonthlyReport($startDate, $endDate);
                break;
            case 'revenue':
                $this->reportData = $this->getRevenueReport($startDate, $endDate);
                break;
            case 'occupancy':
                $this->reportData = $this->getOccupancyReport($startDate, $endDate);
                break;
        }
        
        Notification::make()
            ->title('Report generated successfully')
            ->success()
            ->send();
    }

    protected function getDailyReport($startDate, $endDate): array
    {
        $bookings = Booking::whereBetween('created_at', [$startDate, $endDate])
            ->with(['user', 'homestay'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        return [
            'title' => 'Daily Booking Report',
            'period' => $startDate->format('d M Y') . ' - ' . $endDate->format('d M Y'),
            'total_bookings' => $bookings->count(),
            'total_revenue' => $bookings->where('status', 'paid')->sum('total_price'),
            'pending_bookings' => $bookings->where('status', 'pending')->count(),
            'paid_bookings' => $bookings->where('status', 'paid')->count(),
            'cancelled_bookings' => $bookings->where('status', 'cancelled')->count(),
            'bookings' => $bookings->map(fn($b) => [
                'id' => $b->id,
                'guest' => $b->user->name ?? 'N/A',
                'homestay' => $b->homestay->name ?? 'N/A',
                'check_in' => $b->check_in->format('d M Y'),
                'check_out' => $b->check_out->format('d M Y'),
                'total' => $b->total_price,
                'status' => $b->status,
                'created_at' => $b->created_at->format('d M Y H:i'),
            ])->toArray(),
        ];
    }

    protected function getMonthlyReport($startDate, $endDate): array
    {
        $months = [];
        $current = $startDate->copy()->startOfMonth();
        
        while ($current <= $endDate) {
            $monthBookings = Booking::whereMonth('created_at', $current->month)
                ->whereYear('created_at', $current->year)
                ->get();
            
            $months[] = [
                'month' => $current->format('M Y'),
                'total_bookings' => $monthBookings->count(),
                'paid_bookings' => $monthBookings->where('status', 'paid')->count(),
                'revenue' => $monthBookings->where('status', 'paid')->sum('total_price'),
                'cancelled' => $monthBookings->where('status', 'cancelled')->count(),
            ];
            
            $current->addMonth();
        }
        
        return [
            'title' => 'Monthly Booking Report',
            'period' => $startDate->format('M Y') . ' - ' . $endDate->format('M Y'),
            'months' => $months,
            'total_revenue' => collect($months)->sum('revenue'),
            'total_bookings' => collect($months)->sum('total_bookings'),
        ];
    }

    protected function getRevenueReport($startDate, $endDate): array
    {
        $bookings = Booking::where('status', 'paid')
            ->whereBetween('paid_at', [$startDate, $endDate])
            ->with('homestay')
            ->get();
        
        $byHomestay = $bookings->groupBy('homestay_id')->map(function ($group) {
            return [
                'homestay' => $group->first()->homestay->name ?? 'N/A',
                'bookings' => $group->count(),
                'revenue' => $group->sum('total_price'),
            ];
        })->sortByDesc('revenue')->values()->toArray();
        
        return [
            'title' => 'Revenue Report',
            'period' => $startDate->format('d M Y') . ' - ' . $endDate->format('d M Y'),
            'total_revenue' => $bookings->sum('total_price'),
            'total_bookings' => $bookings->count(),
            'average_booking' => $bookings->count() > 0 ? $bookings->sum('total_price') / $bookings->count() : 0,
            'by_homestay' => $byHomestay,
        ];
    }

    protected function getOccupancyReport($startDate, $endDate): array
    {
        $homestays = Homestay::all();
        $totalDays = $startDate->diffInDays($endDate) + 1;
        
        $occupancyData = $homestays->map(function ($homestay) use ($startDate, $endDate, $totalDays) {
            $occupiedDays = 0;
            
            $bookings = Booking::where('homestay_id', $homestay->id)
                ->where('status', 'paid')
                ->where(function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('check_in', [$startDate, $endDate])
                      ->orWhereBetween('check_out', [$startDate, $endDate])
                      ->orWhere(function ($q2) use ($startDate, $endDate) {
                          $q2->where('check_in', '<=', $startDate)
                             ->where('check_out', '>=', $endDate);
                      });
                })
                ->get();
            
            foreach ($bookings as $booking) {
                $bookingStart = max($booking->check_in, $startDate);
                $bookingEnd = min($booking->check_out, $endDate);
                $occupiedDays += $bookingStart->diffInDays($bookingEnd);
            }
            
            return [
                'homestay' => $homestay->name,
                'total_days' => $totalDays,
                'occupied_days' => $occupiedDays,
                'occupancy_rate' => $totalDays > 0 ? round(($occupiedDays / $totalDays) * 100, 1) : 0,
                'bookings' => $bookings->count(),
            ];
        })->sortByDesc('occupancy_rate')->values()->toArray();
        
        $avgOccupancy = count($occupancyData) > 0 
            ? collect($occupancyData)->avg('occupancy_rate') 
            : 0;
        
        return [
            'title' => 'Occupancy Report',
            'period' => $startDate->format('d M Y') . ' - ' . $endDate->format('d M Y'),
            'average_occupancy' => round($avgOccupancy, 1),
            'homestays' => $occupancyData,
        ];
    }

    public function exportPdf()
    {
        $pdf = Pdf::loadView('reports.pdf', [
            'data' => $this->reportData,
            'type' => $this->report_type,
        ]);
        
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'report-' . $this->report_type . '-' . now()->format('Y-m-d') . '.pdf');
    }

    public function exportCsv()
    {
        $filename = 'report-' . $this->report_type . '-' . now()->format('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function () {
            $file = fopen('php://output', 'w');
            
            switch ($this->report_type) {
                case 'daily':
                    fputcsv($file, ['ID', 'Guest', 'Homestay', 'Check In', 'Check Out', 'Total', 'Status', 'Created At']);
                    foreach ($this->reportData['bookings'] ?? [] as $booking) {
                        fputcsv($file, $booking);
                    }
                    break;
                case 'monthly':
                    fputcsv($file, ['Month', 'Total Bookings', 'Paid Bookings', 'Revenue', 'Cancelled']);
                    foreach ($this->reportData['months'] ?? [] as $month) {
                        fputcsv($file, $month);
                    }
                    break;
                case 'revenue':
                    fputcsv($file, ['Homestay', 'Bookings', 'Revenue']);
                    foreach ($this->reportData['by_homestay'] ?? [] as $item) {
                        fputcsv($file, $item);
                    }
                    break;
                case 'occupancy':
                    fputcsv($file, ['Homestay', 'Total Days', 'Occupied Days', 'Occupancy Rate', 'Bookings']);
                    foreach ($this->reportData['homestays'] ?? [] as $item) {
                        fputcsv($file, $item);
                    }
                    break;
            }
            
            fclose($file);
        };
        
        return Response::stream($callback, 200, $headers);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('generate')
                ->label('Generate Report')
                ->icon('heroicon-o-arrow-path')
                ->action('generateReport'),
            Action::make('exportPdf')
                ->label('Export PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')
                ->action('exportPdf'),
            Action::make('exportCsv')
                ->label('Export CSV')
                ->icon('heroicon-o-table-cells')
                ->color('success')
                ->action('exportCsv'),
        ];
    }
}
