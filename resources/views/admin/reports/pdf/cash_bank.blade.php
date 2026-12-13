<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $pageTitle }}</title>

    <style>
        body{
            font-family: DejaVu Sans, sans-serif;
            font-size:11px;
            color:#333;
        }

        .header-table{
            width:100%;
            border-bottom:2px solid #000;
            margin-bottom:15px;
            padding-bottom:10px;
        }

        .header-table td{
            vertical-align:top;
        }

        .company-info{
            width:60%;
        }

        .company-logo{
            max-width:150px;
            max-height:65px;
            margin-bottom:6px;
        }

        .report-info{
            width:40%;
            text-align:right;
        }

        .title{
            text-align:center;
            font-size:18px;
            font-weight:bold;
            margin-bottom:15px;
        }

        .filter{
            margin-bottom:15px;
        }

        .data-table{
            width:100%;
            border-collapse:collapse;
        }

        .data-table th,
        .data-table td{
            border:1px solid #ccc;
            padding:6px;
        }

        .data-table th{
            background:#f2f2f2;
            font-weight:bold;
        }

        .text-right{
            text-align:right;
        }

        .text-center{
            text-align:center;
        }

        .opening-row{
            background:#fafafa;
            font-weight:bold;
        }

        .footer-row{
            background:#e9ecef;
            font-weight:bold;
        }
    </style>
</head>
<body>

<table class="header-table">
    <tr>
        <td class="company-info">
            <img src="{{ pdfLogoPath() }}" class="company-logo" alt="Vista Hotel LLC Logo"><br>
            <strong>
                {{ pdfHotelName() }}
            </strong>
            <br>

            {{ $companyInfo->address ?? '' }}
            <br>

            Phone:
            {{ $companyInfo->contact_number ?? '' }}
        </td>

        <td class="report-info">
            <strong>CASH & BANK REPORT</strong>
            <br>
            Generated:
            {{ date('d M Y h:i A') }}
        </td>
    </tr>
</table>

<div class="title">
    {{ $pageTitle }}
</div>

<div class="filter">
    <strong>Period:</strong>

    {{ $request->start_date ?? 'Beginning' }}
    -

    {{ $request->end_date ?? date('Y-m-d') }}
</div>

<table class="data-table">

    <thead>
    <tr>
        <th width="10%">Date</th>
        <th width="10%">Type</th>
        <th width="18%">Account</th>
        <th width="32%">Narration</th>
        <th width="15%" class="text-right">Debit</th>
        <th width="15%" class="text-right">Credit</th>
    </tr>
    </thead>

    <tbody>

    <tr class="opening-row">
        <td colspan="4">
            Opening Balance
        </td>

        <td colspan="2" class="text-right">
            {{ number_format($openingBalance, 2) }}
        </td>
    </tr>

    @forelse($transactions as $transaction)

        <tr>

            <td>
                {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y') }}
            </td>

            <td>
                {{ $transaction->settlement_type }}
            </td>

            <td>
                {{ $transaction->bank_name ?? 'Cash In Hand' }}
            </td>

            <td>
                {{ $transaction->note }}
            </td>

            <td class="text-right">
                {{ number_format($transaction->debit, 2) }}
            </td>

            <td class="text-right">
                {{ number_format($transaction->credit, 2) }}
            </td>

        </tr>

    @empty

        <tr>
            <td colspan="6" class="text-center">
                No records found
            </td>
        </tr>

    @endforelse

    </tbody>

    <tfoot>

    <tr class="footer-row">

        <td colspan="4" class="text-right">
            TOTAL
        </td>

        <td class="text-right">
            {{ number_format($totalDebit, 2) }}
        </td>

        <td class="text-right">
            {{ number_format($totalCredit, 2) }}
        </td>

    </tr>

    <tr class="footer-row">

        <td colspan="4" class="text-right">
            CLOSING BALANCE
        </td>

        <td colspan="2" class="text-right">
            {{ number_format($openingBalance + $totalDebit - $totalCredit, 2) }}
        </td>

    </tr>

    </tfoot>

</table>

</body>
</html>
