<div class="card">
    <div class="card-body">
        <h5 class="card-title">@lang('Tenant Info')</h5>
        <div class="list">
            <div class="list-item">
                <span>@lang('Name')</span>
                <span>
                    @if ($booking->tenant_id)
                        @can('admin.room.search')
                            {{-- <a href="{{ route('admin.room.search', $booking->tenant_id) }}"> --}}
                                {{ __($booking->tenant->tenant_name) }}
                            {{-- </a> --}}
                        @else
                            {{ __($booking->tenant->tenant_name) }}
                        @endcan
                    @else
                        {{ $booking->tenant_name }}
                    @endif
                </span>
            </div>
            <div class="list-item">
                <span>@lang('Email')</span>
                <span>
                    @if ($booking->tenant_id)
                        {{ $booking->tenant->email }}
                    @else
                        {{ $booking->tenant->email }}
                    @endif
                </span>
            </div>
            <div class="list-item">
                <span>@lang('Phone')</span>
                <span>
                    @if ($booking->tenant_id)
                        +{{ $booking->tenant->mobile }}
                    @else
                        +{{ $booking->tenant->mobile }}
                    @endif
                </span>
            </div>
            <div class="list-item">
                <span>@lang('Address')</span>
                <span>
                    @if ($booking->tenant_id)
                        {{ $booking->tenant->address ?? 'N/A' }}
                    @else
                        {{ $booking->tenant->address ?? 'N/A' }}
                    @endif
                </span>
            </div>
        </div>
    </div>
</div>
