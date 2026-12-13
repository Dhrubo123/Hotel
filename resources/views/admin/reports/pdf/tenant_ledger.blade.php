<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $pageTitle ?? 'Tenant Ledger Report' }}</title>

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
            border: none;
            padding: 0;
        }

        .company-info {
            width: 50%;
            text-align: left;
            line-height: 1.5;
        }

        .tenant-info {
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
    $totalDebit  = $ledger->sum('debit');
    $totalCredit = $ledger->sum('credit');
    $balance     = $totalDebit - $totalCredit;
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

        {{-- Right Side: Tenant Details --}}
        <td class="tenant-info">
            <h3 style="margin: 0 0 5px 0; color: #2c3e50;">STATEMENT OF ACCOUNT</h3>
            <strong>Prepared For:</strong><br>
            <span style="font-size: 14px; font-weight: bold;">
                {{ $tenant->tenant_name ?? 'All Tenants / Generic Report' }}
            </span><br>
            @if(isset($tenant->phone)) Phone: {{ $tenant->phone }}<br> @endif
            @if(isset($tenant->email)) Email: {{ $tenant->email }}<br> @endif
            <br>
            <strong>Date Generated:</strong> {{ date('d/m/Y, h:i A') }}
        </td>
    </tr>
</table>

{{-- 2. Report Title --}}
<div class="report-title">
    {{ $pageTitle ?? 'Tenant Ledger Report' }}
</div>

{{-- 3. Data Table --}}
<table class="data-table">
    <thead>
        <tr>
            <th width="15%">Date</th>
            <th width="45%">Tenant & Description</th>
             <th width="15%">Booking ID</th>
            <th width="20%" class="text-right">Debit (+)</th>
            <th width="20%" class="text-right">Credit (-)</th>
        </tr>
    </thead>
    <tbody>
        @forelse($ledger as $row)
        <tr>
            <td>{{ date('d M Y', strtotime($row->created_at)) }}</td>
            <td>
                <strong>{{ $row->tenant->tenant_name ?? 'N/A' }}</strong><br>
                @if(isset($row->note))
                    <span style="font-size: 10px; color: #555;">
                        {!! nl2br(e(wordwrap($row->note, 60, "\n", true))) !!}
                    </span>
                @endif
            </td>
            <td class="text-right">
                {{ $row->booking->booking_number }}
            </td>
            <td class="text-right text-danger">
                {{ number_format($row->debit, 2) }}
            </td>
            <td class="text-right text-success">
                {{ number_format($row->credit, 2) }}
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" style="text-align:center; padding: 20px;">
                No Transactions Found
            </td>
        </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3" class="text-right" style="font-weight: bold; background: #f8f9fa;">
                TOTALS:
            </td>
            <td class="text-right text-danger" style="font-weight: bold; background: #f8f9fa;">
                {{ number_format($totalDebit, 2) }}
            </td>
            <td class="text-right text-success" style="font-weight: bold; background: #f8f9fa;">
                {{ number_format($totalCredit, 2) }}
            </td>
        </tr>
    </tfoot>
</table>

{{-- 4. Financial Summary --}}
<div class="summary-box">
    @if($balance > 0)
        Total You Will Get From This Tenant: 
        <span class="amount text-danger">{{ number_format($balance, 2) }}</span>
    @elseif($balance < 0)
        Tenant Advance Balance (Overpaid): 
        <span class="amount text-success">{{ number_format(abs($balance), 2) }}</span>
    @else
        Account Status: 
        <span class="amount">Fully Settled (No Due)</span>
    @endif
</div>

{{-- 5. Footer --}}
<div class="footer-note">
    This is a computer-generated document from the Hotel Management System. No signature is required.
</div>

</body>
</html>
