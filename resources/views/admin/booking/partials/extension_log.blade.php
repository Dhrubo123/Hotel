<table class="table table-striped">
    <thead>
        <tr>
            <th>@lang('Check In')</th>
            <th>@lang('Check Out')</th>
            <th>@lang('Fare')</th>
        </tr>
    </thead>
    <tbody>
        @forelse($extensions ?? [] as $ext)
            <tr>
                <td>{{ showDateTime($ext->check_in, 'd-m-Y') }}</td>
                <td>{{ showDateTime($ext->check_out, 'd-m-Y') }}</td>
                <td>{{ showAmount($ext->booking_fare) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="text-center">@lang('No extensions found for this booking.')</td>
            </tr>
        @endforelse
    </tbody>
</table>