<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $pageTitle ?? 'Profit & Loss Report' }}</title>

    <style>
        body {
            font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
            font-size: 14px;
            color: #333;
            margin: 0;
            padding: 0;
        }

        /* --- Header Tables for DOMPDF --- */
        .header-table {
            width: 100%;
            margin-bottom: 40px;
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
            line-height: 1.6;
            font-size: 12px;
        }

        .report-info {
            width: 50%;
            text-align: right;
            line-height: 1.6;
            font-size: 12px;
        }

        .company-logo {
            max-width: 160px;
            margin-bottom: 10px;
        }

        /* --- Report Title --- */
        .report-title {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 30px;
            color: #2c3e50;
        }

        /* --- Financial Summary Table --- */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .data-table th, .data-table td {
            border: 1px solid #ddd;
            padding: 15px;
            font-size: 15px;
        }

        .data-table th {
            background-color: #f8f9fa;
            color: #2c3e50;
            text-align: left;
            text-transform: uppercase;
        }

        .text-right { text-align: right; }
        .text-success { color: #28a745; font-weight: bold;}
        .text-danger { color: #dc3545; font-weight: bold;}
        .text-primary { color: #0d6efd; font-weight: bold;}

        .total-row td {
            font-size: 18px;
            background-color: #f8f9fa;
        }

        /* --- Footer --- */
        .footer-note {
            font-size: 10px;
            color: #777;
            text-align: center;
            margin-top: 50px;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
    </style>
</head>

<body>

{{-- 1. Header Section: Company Left, Report Details Right --}}
<table class="header-table">
    <tr>
        {{-- Left Side: Company Details --}}
        <td class="company-info">
            {{-- public_path() ensures the physical image is located by DOMPDF --}}
            <img src="{{ pdfLogoPath() }}" class="company-logo" alt="Vista Hotel LLC Logo">
            <br>
            <strong>{{ pdfHotelName() }}</strong><br>
            {{ $companyInfo->address ?? '15205 North Kierland Blvd.' }}<br>
            Phone: {{ $companyInfo->contact_number ?? 'N/A' }}<br>
            Email: {{ $companyInfo->email_address ?? 'N/A' }}
        </td>

        {{-- Right Side: Report Meta Data --}}
        <td class="report-info">
            <h3 style="margin: 0 0 5px 0; color: #2c3e50;">FINANCIAL STATEMENT</h3>
            <strong>Report Type:</strong> Profit & Loss Overview<br>
            <strong>Date Generated:</strong> {{ date('d/m/Y, h:i A') }}
        </td>
    </tr>
</table>

{{-- 2. Report Title --}}
<div class="report-title">
    {{ $pageTitle ?? 'Profit & Loss Report' }}
</div>

{{-- 3. Financial Data Table --}}
<table class="data-table">
    <tr>
        <th>Total Income (From Tenants)</th>
        <td class="text-right text-success">
            {{ number_format($income, 2) }}
        </td>
    </tr>
    <tr>
        <th>Total Expense (Paid To Owners)</th>
        <td class="text-right text-danger">
            {{ number_format($expense, 2) }}
        </td>
    </tr>
    
    {{-- Dynamic Total Row --}}
    <tr class="total-row">
        <td style="text-align: right; text-transform: uppercase; font-weight: bold; color: #2c3e50;">
            {{ $profit >= 0 ? 'Net Profit :' : 'Net Loss :' }}
        </td>
        <td class="text-right {{ $profit >= 0 ? 'text-primary' : 'text-danger' }}">
            {{ number_format(abs($profit), 2) }}
        </td>
    </tr>
</table>

{{-- 4. Footer --}}
<div class="footer-note">
    This is a computer-generated financial document from the Hotel Management System. No signature is required.
</div>

</body>
</html>
