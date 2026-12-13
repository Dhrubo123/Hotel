<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $pageTitle ?? 'Booking Profit Report' }}</title>
    <style>
        @page { margin: 28px 34px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #333; margin: 0; }
        .header { width: 100%; border-bottom: 2px solid #2c3e50; margin-bottom: 22px; padding-bottom: 12px; page-break-inside: avoid; }
        .header td { border: 0; vertical-align: middle; }
        .logo { max-width: 150px; max-height: 65px; }
        .hotel-name { font-size: 17px; font-weight: bold; color: #2c3e50; }
        .report-info { text-align: right; line-height: 1.6; }
        h2 { text-align: center; color: #2c3e50; text-transform: uppercase; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 18px; }
        .data-table thead { display: table-header-group; }
        .data-table tr { page-break-inside: avoid; }
        .data-table th, .data-table td { border: 1px solid #ddd; padding: 8px; }
        .data-table th { background: #f3f5f7; color: #2c3e50; text-transform: uppercase; }
        .text-right { text-align: right; }
        .text-success { color: #198754; font-weight: bold; }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td>
                <img src="{{ pdfLogoPath() }}" class="logo" alt="Vista Hotel LLC Logo"><br>
                <span class="hotel-name">{{ pdfHotelName() }}</span>
            </td>
            <td class="report-info">
                <strong>BOOKING PROFIT STATEMENT</strong><br>
                Generated: {{ date('d M Y, h:i A') }}
            </td>
        </tr>
    </table>

    <h2>{{ $pageTitle ?? 'Booking Profit Report' }}</h2>

    <table class="data-table">
        <thead>
            <tr>
                <th>Booking</th>
                <th class="text-right">Income</th>
                <th class="text-right">Expense</th>
                <th class="text-right">Profit</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $row)
                <tr>
                    <td>{{ $row->booking_id }}</td>
                    <td class="text-right">{{ number_format($row->income, 2) }}</td>
                    <td class="text-right">{{ number_format($row->expense, 2) }}</td>
                    <td class="text-right text-success">{{ number_format($row->income - $row->expense, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="4" style="text-align:center;">No Booking Profit Data Found</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
