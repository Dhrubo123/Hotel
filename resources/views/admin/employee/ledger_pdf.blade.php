<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Employee Ledger</title>

    <style>
        body{
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        table{
            width:100%;
            border-collapse: collapse;
            margin-top:15px;
        }

        th,td{
            border:1px solid #ddd;
            padding:8px;
        }

        th{
            background:#f5f5f5;
            text-align:left;
        }

        .text-right{
            text-align:right;
        }

        .title{
            text-align:center;
            margin-bottom:20px;
        }

        .summary{
            margin-bottom:15px;
        }
    </style>
</head>
<body>
     <table style="width:100%; border:none; margin-bottom:20px;">
    <tr>
        <td style="width:20%; border:none; text-align:left;">
            <img src="{{ pdfLogoPath() }}"
                 style="height:70px;" alt="Vista Hotel LLC Logo">
        </td>

        <td style="width:80%; border:none; text-align:center;">
            <h2 style="margin:0;">
                {{ pdfHotelName() }}
            </h2>

            <p style="margin:2px 0;">
                {{ $companyInfo->address ?? '' }}
            </p>

            <p style="margin:2px 0;">
                Phone: {{ $companyInfo->contact_number ?? 'N/A' }}
            </p>

            <p style="margin:2px 0;">
                Email: {{ $companyInfo->email_address ?? 'N/A' }}
            </p>
        </td>
    </tr>
</table>

<hr style="margin-bottom:15px;">

    @php
        $runningBalance = $openingBalance;

        foreach($ledger as $entry){
            $runningBalance += ($entry->debit - $entry->credit);
        }

        $closingBalance = $runningBalance;
        $runningBalance = $openingBalance;
    @endphp

    <div class="title">
        <h2>Employee Ledger Report</h2>
        <h4>{{ $employee->name }}</h4>
    </div>

    <div class="summary">
        <strong>Opening Balance:</strong>
        {{ number_format($openingBalance, 2) }}
        <br>

        <strong>Closing Balance:</strong>
        {{ number_format(abs($closingBalance), 2) }}

        @if($closingBalance > 0)
            (Due)
        @elseif($closingBalance < 0)
            (Advance)
        @else
            (Settled)
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Description</th>
                <th class="text-right">Salary Expense</th>
                <th class="text-right">Payment</th>
                <th class="text-right">Balance</th>
            </tr>
        </thead>

        <tbody>

            <tr>
                <td colspan="4" class="text-right">
                    <strong>Opening Balance</strong>
                </td>

                <td class="text-right">
                    {{ number_format($openingBalance,2) }}
                </td>
            </tr>

            @foreach($ledger as $entry)

                @php
                    $runningBalance += ($entry->debit - $entry->credit);
                @endphp

                <tr>
                    <td>
                        {{ showDateTime($entry->created_at,'d M, Y') }}
                    </td>

                    <td>
                        {{ $entry->note }}
                    </td>

                    <td class="text-right">
                        {{ $entry->debit > 0 ? number_format($entry->debit,2) : '-' }}
                    </td>

                    <td class="text-right">
                        {{ $entry->credit > 0 ? number_format($entry->credit,2) : '-' }}
                    </td>

                    <td class="text-right">
                        {{ number_format(abs($runningBalance),2) }}

                        @if($runningBalance > 0)
                            (Due)
                        @elseif($runningBalance < 0)
                            (Advance)
                        @endif
                    </td>
                </tr>

            @endforeach

        </tbody>

        <tfoot>
            <tr>
                <th colspan="4" class="text-right">
                    Closing Balance
                </th>

                <th class="text-right">
                    {{ number_format(abs($closingBalance),2) }}

                    @if($closingBalance > 0)
                        (Due)
                    @elseif($closingBalance < 0)
                        (Advance)
                    @else
                        (Settled)
                    @endif
                </th>
            </tr>
        </tfoot>

    </table>

</body>
</html>
