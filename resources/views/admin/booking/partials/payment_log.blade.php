<table class="table table-striped">
    <thead>
        <tr>
            <th>@lang('Date')</th>
            <th>@lang('Amount')</th>
            <th>@lang('Method')</th>
        </tr>
    </thead>
    <tbody>
        {{-- Use $payments directly as passed from your controller --}}
        @forelse($payments ?? [] as $pay)
            <tr>
                <td>{{ showDateTime($pay->created_at, 'd-m-Y') }}</td>
                <td>{{ showAmount($pay->amount) }}</td>
                <td>{{ $pay->payment_method }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="text-center">@lang('No payment logs found for this booking.')</td>
            </tr>
        @endforelse
    </tbody>
</table>