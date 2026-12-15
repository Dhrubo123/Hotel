<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Monthly Tenancy Contract</title>
    <style>
        @page { size: A4 portrait; margin: 8mm 11mm; }
        body { margin: 0; color: #111; font: 8pt/1.1 "DejaVu Sans", sans-serif; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .letterhead td { vertical-align: middle; }
        .letterhead img { width: 67pt; }
        .contact { text-align: right; font-size: 8pt; line-height: 1.45; }
        .reference { margin: 2pt 0 3pt; text-align: right; font-size: 7pt; }
        .draft { font-weight: bold; }
        .form-frame { border: 1pt solid #222; }
        .form-frame h1 { margin: 0; padding: 3pt; text-align: center; font-size: 12pt; }
        .form-frame th, .form-frame td { padding: 1.35pt 4pt; border: .5pt solid #333; overflow-wrap: break-word; }
        .form-frame th { text-align: left; }
        .accounts thead th, .accounts .number { text-align: center; }
        .accounts .money { text-align: right; white-space: nowrap; }
        .words { margin: 0; padding: 3pt 4pt; border-top: .5pt solid #333; border-bottom: .5pt solid #333; }
        .terms-heading { margin: 0; padding: 3pt 4pt 1pt; font-size: 8.5pt; }
        .terms { margin: 0; padding: 0 5pt 3pt 19pt; font-size: 7.7pt; line-height: 1.1; }
        .terms li { padding-left: 1pt; margin-bottom: .5pt; page-break-inside: avoid; }
        .form-frame .signatures td { width: 50%; height: 29pt; text-align: center; vertical-align: bottom; padding-bottom: 4pt; }
        @if ($compactLayout ?? false)
            body { font-size: 8pt; line-height: 1.08; }
            .letterhead img { width: 58pt; }
            .form-frame th, .form-frame td { padding-top: 1pt; padding-bottom: 1pt; }
            .terms { font-size: 7.4pt; line-height: 1.08; }
            .terms li { margin-bottom: .4pt; }
            .form-frame .signatures td { height: 24pt; }
        @endif
    </style>
</head>
<body>
    @php
        $template = $details['template'];
        $amounts = $details['amounts'];
        $money = fn ($cents) => 'AED ' . number_format($cents / 100, 2);
        $date = fn ($value) => \Carbon\Carbon::parse($value)->format('d/m/Y');
        $depositIsDue = $details['deposit_treatment'] === 'due';
        $charges = [
            ['Net Rent', $amounts['net_rent'], $amounts['net_rent']],
            [$details['dewa_mode'] === 'included' ? 'DEWA: Limit ' . $money($amounts['dewa']) . ' (included)' : 'DEWA (paid separately by tenant)', $amounts['dewa'], $amounts['dewa']],
            [$depositIsDue ? 'Security Deposit to Collect' : 'Existing Security Deposit', $amounts['deposit'], $depositIsDue ? $amounts['deposit'] : 0],
            ['Office Charge', $amounts['office_charge'], $amounts['office_charge']],
        ];
    @endphp
    <table class="letterhead">
        <tr>
            <td><img src="data:image/png;base64,{{ $logo }}" alt="{{ $template['company'] }}"></td>
            <td class="contact">
                {{ $template['phone'] }}<br>
                {{ $template['email'] }}<br>
                {{ $template['website'] }}
            </td>
        </tr>
    </table>
    <div class="reference">
        @if (!$contract->issued_at)
            <span class="draft">DRAFT</span> ·
        @else
            Contract TC-{{ $contract->id }} ·
        @endif
        Booking {{ $details['booking_number'] }}
    </div>

    <div class="form-frame">
        <h1>MONTHLY TENANCY CONTRACT</h1>
        <table>
            @if ($compactLayout ?? false)
                <tr><th>Building Name:</th><td colspan="3">{{ $details['building_name'] }}</td></tr>
                <tr><th>Tenant Name:</th><td colspan="3">{{ $details['tenant_name'] }}</td></tr>
                <tr>
                    <th style="width: 18%;">Unit Type:</th><td style="width: 30%;">{{ $details['unit_type'] }}</td>
                    <th style="width: 23%;">Unit No:</th><td style="width: 29%;">{{ $details['unit_number'] }}</td>
                </tr>
                <tr><th>Documentation Date:</th><td>{{ $date($details['documented_on']) }}</td><th>Nationality:</th><td>{{ $details['nationality'] }}</td></tr>
            @else
                <tr>
                    <th style="width: 22%;">Building Name:</th><td style="width: 28%;">{{ $details['building_name'] }}</td>
                    <th style="width: 23%;">Documentation Date:</th><td style="width: 27%;">{{ $date($details['documented_on']) }}</td>
                </tr>
                <tr><th>Unit Type:</th><td>{{ $details['unit_type'] }}</td><th>Unit No:</th><td>{{ $details['unit_number'] }}</td></tr>
                <tr><th>Tenant Name:</th><td>{{ $details['tenant_name'] }}</td><th>Nationality:</th><td>{{ $details['nationality'] }}</td></tr>
            @endif
            <tr><th>E-mail:</th><td>{{ $details['email'] }}</td><th>Emirates ID / Trade License:</th><td>{{ $details['identification'] }}</td></tr>
            <tr><th>Phone:</th><td>{{ $details['phone'] }}</td><th>Passport:</th><td>{{ $details['passport'] }}</td></tr>
            <tr><th>Total Rent Amount Monthly:</th><td>{{ $money($amounts['monthly']) }}</td><th>Contract Start Date:</th><td>{{ $date($details['starts_on']) }}</td></tr>
            <tr><th colspan="2">Accounts Details:</th><th>Contract End Date:</th><td>{{ $date($details['ends_on']) }}</td></tr>
        </table>

        <table class="accounts">
            <thead><tr>
                <th style="width: 9%;">Sl. No.</th><th style="width: 41%;">Particulars</th>
                <th style="width: 23%;">Amount</th><th style="width: 27%;">Total Amount Due</th>
            </tr></thead>
            <tbody>
                @foreach ($charges as [$label, $amount, $due])
                    <tr>
                        <td class="number">{{ $loop->iteration }}</td><th>{{ $label }}</th>
                        <td class="money">{{ $money($amount) }}</td><td class="money">{{ $money($due) }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td></td><th>TOTAL</th><th class="money">{{ $money(array_sum(array_column($charges, 1))) }}</th>
                    <th class="money">{{ $money($amounts['total_due']) }}</th>
                </tr>
            </tbody>
        </table>
        <p class="words"><strong>Amount In Words:</strong> {{ $amountInWords }}</p>

        <h2 class="terms-heading">Terms &amp; Conditions:</h2>
        <ol class="terms">
            @foreach ($template['terms'] as $term)
                <li>{{ $term }}</li>
            @endforeach
        </ol>

        <table class="signatures">
            <tr><td>Tenant Signature:</td><td>Lessor Signature:</td></tr>
        </table>
    </div>
</body>
</html>
