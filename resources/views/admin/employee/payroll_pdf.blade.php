<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <title>@lang('Approved Payroll')</title>
    <style>
        body { font: 10pt "DejaVu Sans", sans-serif; color: #182334; }
        h1 { font-size: 18pt; margin: 0 0 4pt; }
        p { margin: 0 0 12pt; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        th, td { padding: 6pt; border-bottom: 1px solid #d8dfe7; text-align: left; overflow-wrap: break-word; }
        th { background: #eff3f8; }
        .amount { text-align: right; }
    </style>
</head>
<body>
    <h1>@lang('Approved Payroll')</h1>
    <p>{{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }} · {{ gs('cur_text') }}</p>
    <table>
        <thead>
            <tr>
                <th>@lang('Employee ID No')</th>
                <th>@lang('Employee')</th>
                <th>@lang('Department')</th>
                <th class="amount">@lang('Basic Salary')</th>
                <th class="amount">@lang('Allowance')</th>
                <th class="amount">@lang('Deduction')</th>
                <th class="amount">@lang('Net Pay')</th>
                <th class="amount">@lang('Paid')</th>
                <th class="amount">@lang('Balance')</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($lines as $line)
                <tr>
                    <td>{{ $line->employee_id_no }}</td>
                    <td>{{ $line->employee_name }}</td>
                    <td>{{ $line->department }}</td>
                    @foreach (['basic_salary', 'allowance', 'deduction', 'net_pay', 'paid', 'balance'] as $field)
                        <td class="amount">{{ number_format($line->{$field}, 2) }}</td>
                    @endforeach
                </tr>
            @endforeach
            <tr>
                <th colspan="3">@lang('Total')</th>
                @foreach (['basic_salary', 'allowance', 'deduction', 'net_pay', 'paid', 'balance'] as $field)
                    <th class="amount">{{ number_format($lines->sum($field), 2) }}</th>
                @endforeach
            </tr>
        </tbody>
    </table>
</body>
</html>
