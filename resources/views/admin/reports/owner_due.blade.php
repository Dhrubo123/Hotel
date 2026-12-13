@extends('admin.layouts.app')
@section('panel')

<a href="{{ route('admin.report.owner.due.pdf') }}" class="btn btn-danger mb-2">
    Export PDF
</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Owner</th>
            <th>Income</th>
            <th>Paid</th>
            <th>Due</th>
        </tr>
    </thead>

    <tbody>
        @foreach($data as $row)
        <tr>
            <td>{{ $row->owner->owner_name }}</td>
            <td>{{ $row->income }}</td>
            <td>{{ $row->paid ?  $row->paid : 0.00 }}</td>
            <td class="text-danger">{{ $row->income - $row->paid }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection