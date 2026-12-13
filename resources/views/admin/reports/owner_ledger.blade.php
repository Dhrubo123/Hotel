@extends('admin.layouts.app')

@section('panel')

{{-- Filter Section --}}
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ url()->current() }}" method="GET" class="row align-items-end">

            <div class="col-md-8 mb-3 mb-md-0">
                <label class="form-label fw-bold">Select Specific Owners</label>

                <select name="owner_ids[]" class="form-control select2" multiple>
                    @foreach($owners as $owner)
                        <option value="{{ $owner->id }}"
                            @if(in_array($owner->id, request('owner_ids', []))) selected @endif>
                            {{ $owner->owner_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">
                    <i class="las la-filter"></i> Filter
                </button>

                <a href="{{ route('admin.report.owner.ledger.pdf', request()->all()) }}"
                   class="btn btn-danger flex-grow-1">
                    <i class="las la-file-pdf"></i> Export PDF
                </a>
            </div>

        </form>
    </div>
</div>

{{-- Ledger Table --}}
@php
    $totalDebit = 0;
    $totalCredit = 0;
@endphp

<div class="card">
    <div class="card-body p-0">
        <table class="table table-bordered mb-0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Owner</th>
                    <th class="text-end">Debit</th>
                    <th class="text-end">Credit</th>
                </tr>
            </thead>

            <tbody>
                @forelse($ledger as $row)

                    @php
                        $totalDebit += $row->debit;
                        $totalCredit += $row->credit;
                    @endphp

                    <tr>
                        <td>{{ showDateTime($row->created_at,'d M, Y') }}</td>
                        <td>{{ optional($row->owner)->owner_name ?? 'N/A' }}</td>

                        <td class="text-danger text-end">
                            {{ showAmount($row->debit) }}
                        </td>

                        <td class="text-success text-end">
                            {{ showAmount($row->credit) }}
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="4" class="text-center">
                            No owner transactions found
                        </td>
                    </tr>
                @endforelse
            </tbody>

            @if($ledger->count() > 0)
                @php
                    $balance = $totalCredit - $totalDebit;
                @endphp

                <tfoot>
                    <tr class="fw-bold bg-light">
                        <td colspan="2" class="text-end">Total</td>

                        <td class="text-danger text-end">
                            {{ showAmount($totalDebit) }}
                        </td>

                        <td class="text-success text-end">
                            {{ showAmount($totalCredit) }}
                        </td>
                    </tr>

                    <tr class="fw-bold">
                        <td colspan="3" class="text-end">
                            Need To Pay Owner
                        </td>

                        <td class="text-end {{ $balance > 0 ? 'text-danger' : 'text-success' }}">
                            {{ showAmount(abs($balance)) }}
                        </td>
                    </tr>
                </tfoot>
            @endif

        </table>
    </div>
</div>

@endsection

{{-- Add this right above your @push('script') --}}
@push('style')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        /* Optional: Fixes Bootstrap 5 UI clashes with Select2 */
        .select2-container .select2-selection--multiple {
            min-height: 38px;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
        }
    </style>
@endpush

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <script>
        $(document).ready(function() {
            "use strict";
            
            // Ensure the element exists before initializing
            if ($('.select2').length) {
                $('.select2').select2({
                    placeholder: "Select specific owners to filter",
                    allowClear: true,
                    width: '100%' // Ensures the input matches Bootstrap column widths
                });
            }
        });
    </script>
@endpush
@endsection