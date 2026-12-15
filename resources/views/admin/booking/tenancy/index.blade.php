@extends('admin.layouts.app')

@section('panel')
    <div class="card">
        <div class="table-responsive">
            <table class="table table--light style--two">
                <thead>
                    <tr>
                        <th>@lang('Booking')</th>
                        <th>@lang('Tenant')</th>
                        <th>@lang('Building')</th>
                        <th>@lang('Flat/Unit No')</th>
                        <th>@lang('Status')</th>
                        <th>@lang('Action')</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookingList as $booking)
                        @php($contract = $booking->tenancyContract)
                        <tr>
                            <td>{{ $booking->booking_number }}</td>
                            <td>{{ $booking->tenant?->tenant_name ?? '—' }}</td>
                            <td>{{ $booking->room?->building?->name ?? '—' }}</td>
                            <td>{{ ($booking->room?->flat_name ?: $booking->room?->room_number) ?? '—' }}</td>
                            <td>
                                @if ($contract?->signed_at)
                                    <span class="badge badge--success">@lang('Signed copy on file')</span>
                                @elseif ($contract?->issued_at)
                                    <span class="badge badge--success">@lang('Issued')</span>
                                @elseif ($contract)
                                    <span class="badge badge--warning">@lang('Draft')</span>
                                @else
                                    @lang('No contract')
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.booking.tenancy.show', $booking) }}" class="btn btn-sm btn-outline--primary">
                                    {{ $contract ? __('Open Contract') : __('Create from Booking') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">@lang('No matching bookings')</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($bookingList->hasPages())
            <div class="card-footer">{{ paginateLinks($bookingList) }}</div>
        @endif
    </div>
@endsection

@push('breadcrumb-plugins')
    <form action="{{ route('admin.booking.tenancy.index') }}" method="GET" class="d-flex gap-2">
        <input type="search" name="search" class="form-control" value="{{ $search }}" maxlength="100"
            aria-label="@lang('Search bookings')" placeholder="@lang('Booking number or tenant')">
        <button class="btn btn--primary" type="submit">@lang('Search')</button>
    </form>
@endpush
