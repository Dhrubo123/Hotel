<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $pageTitle ?? 'Owner Due Report' }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #333; }
        .header { width: 100%; border-bottom: 2px solid #2c3e50; margin-bottom: 22px; padding-bottom: 12px; }
        .header td { border: 0; vertical-align: middle; }
        .logo { max-width: 150px; max-height: 65px; }
        .hotel-name { font-size: 17px; font-weight: bold; color: #2c3e50; }
        .report-info { text-align: right; line-height: 1.6; }
        h2 { text-align: center; color: #2c3e50; text-transform: uppercase; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 18px; }
        .data-table th, .data-table td { border: 1px solid #ddd; padding: 8px; }
        .data-table th { background: #f3f5f7; color: #2c3e50; text-transform: uppercase; }
        .text-right { text-align: right; }
        .text-danger { color: #dc3545; font-weight: bold; }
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
                <strong>OWNER DUE STATEMENT</strong><br>
                Generated: {{ date('d M Y, h:i A') }}
            </td>
        </tr>
    </table>

    <h2>{{ $pageTitle ?? 'Owner Due Report' }}</h2>

    <table class="data-table">
        <thead>
            <tr>
                <th>Owner</th>
                <th class="text-right">Income</th>
                <th class="text-right">Paid</th>
                <th class="text-right">Due</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $row)
                <tr>
                    <td>{{ $row->owner->owner_name ?? 'N/A' }}</td>
                    <td class="text-right">{{ number_format($row->income, 2) }}</td>
                    <td class="text-right">{{ number_format($row->paid, 2) }}</td>
                    <td class="text-right text-danger">{{ number_format($row->income - $row->paid, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="4" style="text-align:center;">No Owner Dues Found</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
