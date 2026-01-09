<x-filament-panels::page>
    <form wire:submit="generateReport">
        {{ $this->form }}
    </form>

    @if(!empty($this->reportData))
        <div class="mt-6 space-y-6">
            {{-- Report Header --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                    {{ $this->reportData['title'] ?? 'Report' }}
                </h2>
                <p class="text-gray-500 dark:text-gray-400 mt-1">
                    Period: {{ $this->reportData['period'] ?? '-' }}
                </p>
            </div>

            {{-- Summary Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                @if(isset($this->reportData['total_bookings']))
                    <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total Bookings</p>
                        <p class="text-2xl font-bold text-primary-600">{{ number_format($this->reportData['total_bookings']) }}</p>
                    </div>
                @endif
                @if(isset($this->reportData['total_revenue']))
                    <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total Revenue</p>
                        <p class="text-2xl font-bold text-success-600">Rp {{ number_format($this->reportData['total_revenue'], 0, ',', '.') }}</p>
                    </div>
                @endif
                @if(isset($this->reportData['average_occupancy']))
                    <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Average Occupancy</p>
                        <p class="text-2xl font-bold text-warning-600">{{ $this->reportData['average_occupancy'] }}%</p>
                    </div>
                @endif
                @if(isset($this->reportData['pending_bookings']))
                    <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Pending</p>
                        <p class="text-2xl font-bold text-warning-600">{{ number_format($this->reportData['pending_bookings']) }}</p>
                    </div>
                @endif
                @if(isset($this->reportData['paid_bookings']))
                    <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Paid</p>
                        <p class="text-2xl font-bold text-success-600">{{ number_format($this->reportData['paid_bookings']) }}</p>
                    </div>
                @endif
                @if(isset($this->reportData['cancelled_bookings']))
                    <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Cancelled</p>
                        <p class="text-2xl font-bold text-danger-600">{{ number_format($this->reportData['cancelled_bookings']) }}</p>
                    </div>
                @endif
            </div>

            {{-- Data Table --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow overflow-hidden">
                <div class="overflow-x-auto">
                    @if($this->report_type === 'daily' && isset($this->reportData['bookings']))
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Guest</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Homestay</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Check In</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Check Out</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Total</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($this->reportData['bookings'] as $booking)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $booking['id'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $booking['guest'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $booking['homestay'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $booking['check_in'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $booking['check_out'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">Rp {{ number_format($booking['total'], 0, ',', '.') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                                @if($booking['status'] === 'paid') bg-green-100 text-green-800
                                                @elseif($booking['status'] === 'pending') bg-yellow-100 text-yellow-800
                                                @else bg-red-100 text-red-800 @endif">
                                                {{ ucfirst($booking['status']) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">No data available</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    @elseif($this->report_type === 'monthly' && isset($this->reportData['months']))
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Month</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Total Bookings</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Paid</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Revenue</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Cancelled</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($this->reportData['months'] as $month)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $month['month'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $month['total_bookings'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-green-600">{{ $month['paid_bookings'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">Rp {{ number_format($month['revenue'], 0, ',', '.') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600">{{ $month['cancelled'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @elseif($this->report_type === 'revenue' && isset($this->reportData['by_homestay']))
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Homestay</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Bookings</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Revenue</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($this->reportData['by_homestay'] as $item)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $item['homestay'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $item['bookings'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-green-600">Rp {{ number_format($item['revenue'], 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @elseif($this->report_type === 'occupancy' && isset($this->reportData['homestays']))
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Homestay</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Total Days</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Occupied</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Occupancy Rate</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Bookings</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($this->reportData['homestays'] as $item)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $item['homestay'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $item['total_days'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $item['occupied_days'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                                    <div class="h-2 rounded-full @if($item['occupancy_rate'] >= 70) bg-green-500 @elseif($item['occupancy_rate'] >= 40) bg-yellow-500 @else bg-red-500 @endif" style="width: {{ $item['occupancy_rate'] }}%"></div>
                                                </div>
                                                <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $item['occupancy_rate'] }}%</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $item['bookings'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    @endif
</x-filament-panels::page>
