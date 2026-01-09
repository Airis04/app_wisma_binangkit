<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $data['title'] ?? 'Report' }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #10B981;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            color: #10B981;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0 0;
            color: #666;
        }
        .summary {
            display: flex;
            margin-bottom: 30px;
        }
        .summary-item {
            background: #f9fafb;
            padding: 15px;
            margin-right: 10px;
            border-radius: 8px;
            text-align: center;
            flex: 1;
        }
        .summary-item h3 {
            margin: 0;
            color: #10B981;
            font-size: 18px;
        }
        .summary-item p {
            margin: 5px 0 0;
            color: #666;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #e5e7eb;
            padding: 10px;
            text-align: left;
        }
        th {
            background: #10B981;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background: #f9fafb;
        }
        .status-paid {
            color: #10B981;
            font-weight: bold;
        }
        .status-pending {
            color: #f59e0b;
            font-weight: bold;
        }
        .status-cancelled {
            color: #ef4444;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #666;
            font-size: 10px;
            border-top: 1px solid #e5e7eb;
            padding-top: 15px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $data['title'] ?? 'Report' }}</h1>
        <p>Period: {{ $data['period'] ?? '-' }}</p>
        <p>Generated: {{ now()->format('d M Y H:i') }}</p>
    </div>

    @if($type === 'daily' && isset($data['bookings']))
        <table>
            <tr>
                <td><strong>Total Bookings:</strong> {{ $data['total_bookings'] }}</td>
                <td><strong>Total Revenue:</strong> Rp {{ number_format($data['total_revenue'], 0, ',', '.') }}</td>
                <td><strong>Pending:</strong> {{ $data['pending_bookings'] }}</td>
                <td><strong>Paid:</strong> {{ $data['paid_bookings'] }}</td>
            </tr>
        </table>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Guest</th>
                    <th>Homestay</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['bookings'] as $booking)
                    <tr>
                        <td>{{ $booking['id'] }}</td>
                        <td>{{ $booking['guest'] }}</td>
                        <td>{{ $booking['homestay'] }}</td>
                        <td>{{ $booking['check_in'] }}</td>
                        <td>{{ $booking['check_out'] }}</td>
                        <td>Rp {{ number_format($booking['total'], 0, ',', '.') }}</td>
                        <td class="status-{{ $booking['status'] }}">{{ ucfirst($booking['status']) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @elseif($type === 'monthly' && isset($data['months']))
        <table>
            <thead>
                <tr>
                    <th>Month</th>
                    <th>Total Bookings</th>
                    <th>Paid</th>
                    <th>Revenue</th>
                    <th>Cancelled</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['months'] as $month)
                    <tr>
                        <td>{{ $month['month'] }}</td>
                        <td>{{ $month['total_bookings'] }}</td>
                        <td>{{ $month['paid_bookings'] }}</td>
                        <td>Rp {{ number_format($month['revenue'], 0, ',', '.') }}</td>
                        <td>{{ $month['cancelled'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p><strong>Total Revenue:</strong> Rp {{ number_format($data['total_revenue'], 0, ',', '.') }}</p>
    @elseif($type === 'revenue' && isset($data['by_homestay']))
        <p><strong>Total Revenue:</strong> Rp {{ number_format($data['total_revenue'], 0, ',', '.') }}</p>
        <p><strong>Total Bookings:</strong> {{ $data['total_bookings'] }}</p>
        <p><strong>Average per Booking:</strong> Rp {{ number_format($data['average_booking'], 0, ',', '.') }}</p>
        
        <table>
            <thead>
                <tr>
                    <th>Homestay</th>
                    <th>Bookings</th>
                    <th>Revenue</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['by_homestay'] as $item)
                    <tr>
                        <td>{{ $item['homestay'] }}</td>
                        <td>{{ $item['bookings'] }}</td>
                        <td>Rp {{ number_format($item['revenue'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @elseif($type === 'occupancy' && isset($data['homestays']))
        <p><strong>Average Occupancy Rate:</strong> {{ $data['average_occupancy'] }}%</p>
        
        <table>
            <thead>
                <tr>
                    <th>Homestay</th>
                    <th>Total Days</th>
                    <th>Occupied Days</th>
                    <th>Occupancy Rate</th>
                    <th>Bookings</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['homestays'] as $item)
                    <tr>
                        <td>{{ $item['homestay'] }}</td>
                        <td>{{ $item['total_days'] }}</td>
                        <td>{{ $item['occupied_days'] }}</td>
                        <td>{{ $item['occupancy_rate'] }}%</td>
                        <td>{{ $item['bookings'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">
        <p>Wisma Binangkit - Report generated automatically</p>
    </div>
</body>
</html>
