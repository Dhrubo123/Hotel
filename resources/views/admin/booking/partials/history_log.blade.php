<ul class="list-group">
    @forelse($history ?? [] as $item)
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <div>
                {{-- Icon logic --}}
                <i class="las {{ $item->type == 'payment' ? 'la-money-bill' : 'la-calendar-plus' }}"></i>
                <span class="ms-2">{{ $item->details }}</span>
            </div>
            <small class="text-muted">{{ showDateTime($item->created_at, 'd-m-Y h:i A') }}</small>
        </li>
    @empty
        <li class="list-group-item text-center">@lang('No history entries found.')</li>
    @endforelse
</ul>