@extends('admin.layouts.app')
@section('panel')

<a href="{{ route('admin.report.booking.profit.pdf') }}" class="btn btn-danger mb-2">
    Export PDF
</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Booking</th>
            <th>Income</th>
            <th>Expense</th>
            <th>Profit</th>
        </tr>
    </thead>

    <tbody>
        
        @forelse($data as $row)
        <tr>
            <td>{{ $row->booking?->booking_number ?? 'N/A' }}</td>
            <td>{{ $row->income }}</td>
            <td>{{ $row->expense }}</td>
            <td class="text-success">{{ $row->income - $row->expense }}</td>
        </tr>
        @empty
                    <tr>
                        <td colspan="4" class="text-center">
                            No Profit Report Data Found
                        </td>
                    </tr>
                @endforelse
    </tbody>
</table>

@endsection