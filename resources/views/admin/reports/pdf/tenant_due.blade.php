<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $pageTitle ?? 'Tenant Due Report' }}</title>

    <style>
        @page {
            margin: 28px 34px;
        }

        body {
            font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .header-table {
            width: 100%;
            margin-bottom: 22px;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 12px;
        }

        .header-table td {
            vertical-align: top;
            border: none;
            padding: 0;
        }

        .company-info {
            width: 55%;
            text-align: left;
            line-height: 1.5;
        }

        .statement-info {
            width: 45%;
            text-align: right;
            line-height: 1.5;
        }

        .company-logo {
            max-width: 160px;
            max-height: 70px;
            margin-bottom: 8px;
        }

        .report-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 18px;
            color: #2c3e50;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        .data-table th,
        .data-table td {
            border: 1px solid #ddd;
            padding: 7px 8px;
        }

        .data-table th {
            background-color: #f8f9fa;
            color: #2c3e50;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .text-danger {
            color: #dc3545;
        }

        .summary-box {
            width: 100%;
            margin-top: 18px;
            padding: 13px 0;
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            text-align: right;
            font-size: 14px;
        }

        .summary-box .content {
            padding-right: 16px;
        }

        .summary-box .amount {
            color: #dc3545;
            font-weight: bold;
            font-size: 16px;
            margin-left: 12px;
        }

        .footer-note {
            font-size: 10px;
            color: #777;
            text-align: center;
            margin-top: 32px;
            border-top: 1px solid #eee;
            padding-top: 9px;
        }
    </style>
</head>

<body>

@php
    $totalBookingFare = $data->sum('booking_fare');
    $totalDeposit = $data->sum('security_deposit');
    $totalPaid = $data->sum('paid_amount');
    $totalDue = $data->sum('due_amount');
    $totalDueBookings = $data->sum('due_bookings');
@endphp

<table class="header-table">
    <tr>
        <td class="company-info">
            <img src="{{ pdfLogoPath() }}"
                class="company-logo" alt="Vista Hotel LLC Logo">
            <br>
            <strong>{{ pdfHotelName() }}</strong><br>
            {{ $companyInfo->address ?? '15205 North Kierland Blvd.' }}<br>
            Phone: {{ $companyInfo->contact_number ?? 'N/A' }}<br>
            Email: {{ $companyInfo->email_address ?? 'N/A' }}
        </td>

        <td class="statement-info">
            <h3 style="margin: 0 0 5px 0; color: #2c3e50;">TENANT DUE STATEMENT</h3>
            <strong>Prepared For:</strong><br>
            <span style="font-size: 14px; font-weight: bold;">All Tenants With Outstanding Due</span><br>
            <br>
            <strong>Date Generated:</strong> {{ date('d/m/Y, h:i A') }}
        </td>
    </tr>
</table>

<div class="report-title">{{ $pageTitle ?? 'Tenant Due Report' }}</div>

<table class="data-table">
    <thead>
        <tr>
            <th width="22%">Tenant</th>
            <th width="10%" class="text-center">Due Bookings</th>
            <th width="17%" class="text-right">Booking Fare</th>
            <th width="17%" class="text-right">Security Deposit</th>
            <th width="17%" class="text-right">Paid Amount</th>
            <th width="17%" class="text-right">Due Amount</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data as $row)
            <tr>
                <td>
                    <strong>{{ $row->tenant_name }}</strong><br>
                    <span style="font-size: 9px; color: #777;">{{ $row->phone ?: 'No phone' }}</span>
                </td>
                <td class="text-center">{{ $row->due_bookings }}</td>
                <td class="text-right">{{ number_format($row->booking_fare, 2) }}</td>
                <td class="text-right">{{ number_format($row->security_deposit, 2) }}</td>
                <td class="text-right">{{ number_format($row->paid_amount, 2) }}</td>
                <td class="text-right text-danger"><strong>{{ number_format($row->due_amount, 2) }}</strong></td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center" style="padding: 20px;">No Tenant Dues Found</td>
            </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <td class="text-right" style="font-weight: bold; background: #f8f9fa;">TOTALS:</td>
            <td class="text-center" style="font-weight: bold; background: #f8f9fa;">{{ $totalDueBookings }}</td>
            <td class="text-right" style="font-weight: bold; background: #f8f9fa;">{{ number_format($totalBookingFare, 2) }}</td>
            <td class="text-right" style="font-weight: bold; background: #f8f9fa;">{{ number_format($totalDeposit, 2) }}</td>
            <td class="text-right" style="font-weight: bold; background: #f8f9fa;">{{ number_format($totalPaid, 2) }}</td>
            <td class="text-right text-danger" style="font-weight: bold; background: #f8f9fa;">{{ number_format($totalDue, 2) }}</td>
        </tr>
    </tfoot>
</table>

<div class="summary-box">
    <div class="content">
        Total Outstanding Receivable From Tenants:
        <span class="amount">{{ number_format($totalDue, 2) }}</span>
    </div>
</div>

<div class="footer-note">
    This is a computer-generated document from the Hotel Management System. No signature is required.
</div>

</body>
</html>
