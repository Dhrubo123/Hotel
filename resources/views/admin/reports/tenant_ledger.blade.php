@extends('admin.layouts.app')
@section('panel')

@php
    $totalDebit = $ledger->sum('debit');     // Tenant Due
    $totalCredit = $ledger->sum('credit');   // Tenant Paid
    $balance = $totalDebit - $totalCredit;   // You will get from tenant
@endphp

<a href="{{ route('admin.report.tenant.ledger.pdf', request()->all()) }}" class="btn btn-danger mb-3">
    Export PDF
</a>

<div class="card">
    <div class="card-body p-0">

        <table class="table table-bordered table-striped mb-0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Tenant</th>
                    <th class="text-end">Debit</th>
                    <th class="text-end">Credit</th>
                    <th class="text-end">Balance</th>
                </tr>
            </thead>

            <tbody>
                @php $running = 0; @endphp

                @foreach($ledger as $row)

                    @php
                        $running += $row->debit;
                        $running -= $row->credit;
                    @endphp

                    <tr>
                        <td>{{ showDateTime($row->created_at, 'd M Y') }}</td>

                        <td>{{ $row->tenant->tenant_name ?? '-' }}</td>

                        <td class="text-danger text-end">
                            {{ number_format($row->debit, 2) }}
                        </td>

                        <td class="text-success text-end">
                            {{ number_format($row->credit, 2) }}
                        </td>

                        <td class="text-primary text-end fw-bold">
                            {{ number_format($running, 2) }}
                        </td>
                    </tr>

                @endforeach
            </tbody>

            <tfoot>
                <tr class="fw-bold bg-light">
                    <td colspan="2" class="text-end">TOTAL</td>

                    <td class="text-danger text-end">
                        {{ number_format($totalDebit, 2) }}
                    </td>

                    <td class="text-success text-end">
                        {{ number_format($totalCredit, 2) }}
                    </td>

                    <td class="text-primary text-end">
                        {{ number_format($balance, 2) }}
                    </td>
                </tr>

                <tr>
                    <td colspan="5" class="text-center fw-bold text-success">
                        Total You Will Get From Tenant:
                        {{ number_format($balance, 2) }}
                    </td>
                </tr>
            </tfoot>

        </table>

    </div>
</div>

@endsection