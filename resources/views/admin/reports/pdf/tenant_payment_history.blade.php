<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $pageTitle ?? 'Tenant Payment History' }}</title>

    <style>
        body {
            font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 0;
        }

        /* --- Layout Tables for DOMPDF --- */
        .header-table {
            width: 100%;
            margin-bottom: 30px;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 15px;
        }

        .header-table td {
            vertical-align: top;
            border: none; /* Remove borders for layout tables */
            padding: 0;
        }

        .company-info {
            width: 50%;
            text-align: left;
            line-height: 1.5;
        }

        .owner-info {
            width: 50%;
            text-align: right;
            line-height: 1.5;
        }

        .company-logo {
            max-width: 160px;
            margin-bottom: 10px;
        }

        /* --- Report Title --- */
        .report-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        /* --- Data Table --- */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .data-table th, .data-table td {
            border: 1px solid #ddd;
            padding: 8px 10px;
        }

        .data-table th {
            background-color: #f8f9fa;
            color: #2c3e50;
            text-align: left;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
        }

        .data-table th.text-center { text-align: center; }
        .data-table td.text-right, .data-table th.text-right { text-align: right; }
        .data-table .text-success { color: #28a745; }
        .data-table .text-danger { color: #dc3545; }

        /* --- Footer Summary --- */
        .summary-box {
            width: 100%;
            margin-top: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            text-align: right;
            font-size: 14px;
        }

        .summary-box .amount {
            font-weight: bold;
            font-size: 16px;
            margin-left: 15px;
        }

        .footer-note {
            font-size: 10px;
            color: #777;
            text-align: center;
            margin-top: 40px;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
    </style>
</head>

<body>

@php
    $total = 0;
@endphp

{{-- 1. Header Section: Company Left, Tenant Right --}}
<table class="header-table">
    <tr>
        {{-- Left Side: Company Details --}}
        <td class="company-info">
            {{-- Use public_path() for DOMPDF to locate the image physically on the server --}}
            <img src="{{ pdfLogoPath() }}" class="company-logo" alt="Vista Hotel LLC Logo">
            <br>
            <strong>{{ pdfHotelName() }}</strong><br>
            {{ $companyInfo->address ?? '15205 North Kierland Blvd.' }}<br>
            Phone: {{ $companyInfo->contact_number ?? 'N/A' }}<br>
            Email: {{ $companyInfo->email_address ?? 'N/A' }}
        </td>

        {{-- Right Side: Tenant & Booking Details --}}
        <td class="owner-info">
            <h3 style="margin: 0 0 5px 0; color: #2c3e50;">PAYMENT HISTORY</h3>
            <strong>Prepared For:</strong><br>
            <span style="font-size: 14px; font-weight: bold;">
                {{ $booking->tenant->tenant_name ?? 'N/A' }}
            </span><br>
            @if(isset($booking->tenant->phone)) Phone: {{ $booking->tenant->phone }}<br> @endif
            @if(isset($booking->tenant->email)) Email: {{ $booking->tenant->email }}<br> @endif
            <br>
            <strong>Booking No:</strong> {{ $booking->booking_number ?? 'N/A' }}<br>
            <strong>Date Generated:</strong> {{ date('d/m/Y, h:i A') }}
        </td>
    </tr>
</table>

{{-- 2. Report Title --}}
<div class="report-title">
    {{ $pageTitle ?? 'Tenant Payment History' }}
</div>

{{-- 3. Data Table --}}
<table class="data-table">
    <thead>
        <tr>
            <th width="18%">Date</th>
            <th width="22%">Month</th>
            <th width="20%">Method</th>
            <th width="20%">Cheque</th>
            <th width="20%" class="text-right">Amount</th>
        </tr>
    </thead>
    <tbody>
        @forelse($payments as $row)
        @php $total += $row->amount; @endphp
        <tr>
            <td>{{ date('d M Y', strtotime($row->payment_date)) }}</td>
             <td>
    <span class="badge bg-info text-dark">
        {{ is_numeric($row->payment_month) ? \Carbon\Carbon::create()->month((int) $row->payment_month)->format('F') : $row->payment_month }}
    </span>
</td>
            <td>{{ $row->payment_method }}</td>
            <td>{{ $row->cheque_number ?? '-' }}</td>
            <td class="text-right text-success">
                {{ number_format($row->amount, 2) }}
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" style="text-align:center; padding: 20px;">
                No Payments Found
            </td>
        </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <td colspan="4" class="text-right" style="font-weight: bold; background: #f8f9fa;">
                TOTAL PAID:
            </td>
            <td class="text-right" style="font-weight: bold; background: #f8f9fa;">
                {{ number_format($total, 2) }}
            </td>
        </tr>
    </tfoot>
</table>

{{-- 4. Financial Summary --}}
<div class="summary-box">
    Total Amount Paid by Tenant: 
    <span class="amount text-success">{{ number_format($total, 2) }}</span>
</div>

{{-- 5. Footer --}}
<div class="footer-note">
    This is a computer-generated document from the Hotel Management System. No signature is required.
</div>

</body>
</html>
