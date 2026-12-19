@extends('admin.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10">
            <div class="card-body p-0">
                <div class="table-responsive--md table-responsive">
                   <table class="table table--light style--two">
    <thead>
        <tr>
            <th>SL</th>
            <th>Name</th>
            <th>Building</th>
            <th>Flat/Unit</th>
            <th>Bank/Cheque No</th>
            <th>Amount</th>
            <th>Image</th>
            <th>Given Date / Clearing Date</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        @forelse($cheques as $cheque)
        <tr>
            {{-- SL --}}
            <td>{{ $cheques->firstItem() + $loop->index }}</td>
            <td>{{ $cheque->tenant ? $cheque->tenant->tenant_name .'(Tenant)' : ($cheque->owner ? $cheque->owner->owner_name.'(Owner)' : 'Admin') }}</td>
            @php
                $chequeRoom = match ($cheque->type) {
                    'tenant' => $cheque->booking?->room,
                    'landlord' => $cheque->unitBooking?->room,
                    default => null,
                };
            @endphp
            <td>{{ $chequeRoom?->building?->name ?? '—' }}</td>
            <td>{{ ($chequeRoom?->flat_name ?: $chequeRoom?->room_number) ?? '—' }}</td>

            {{-- Cheque No --}}
            <td>{{ $cheque->bank_id ?? 'N/A' }} <br>{{ $cheque->cheque_number }}</td>

           

            {{-- Amount --}}
            <td>{{ number_format($cheque->amount, 2) }}</td>
            <td>
                @if($cheque->image)
                    <a href="javascript:void(0)" onclick="zoomImage('{{ getImage(getFilePath('cheque') . '/' . $cheque->image) }}')">
                        <img src="{{ getImage(getFilePath('cheque') . '/' . $cheque->image) }}" 
                            alt="Cheque" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
                    </a>
                @else
                    <span class="text-muted">No Image</span>
                @endif
            </td>
            {{-- Given Date --}}
           <td>
                <span class="text-primary fw-bold">
                    {{ $cheque->given_date }}
                </span>
                <br>

                @if($cheque->status =='cleared')
                    <span class="text-success fw-bold">
                        {{ $cheque->date }}(Cleared)
                        
                    </span>
                @elseif($cheque->status =='bounched')
                    <span class="text-danger fw-bold">
                        {{ $cheque->date }}(Failed)
                        
                    </span>
                @else
                    <span class="text-danger fw-bold">
                        Pending
                    </span>
                @endif
            </td>

            {{-- Pass Date --}}

            {{-- Status --}}
            <td>
                @if($cheque->status == 'pending')
                    <span class="badge badge--warning">Pending</span>
                @elseif($cheque->status == 'cleared')
                    <span class="badge badge--success">Cleared</span>
                @elseif($cheque->status == 'bounced')
                    <span class="badge badge--danger">Bounced</span>
                @elseif($cheque->status == 'cancelled')
                    <span class="badge badge--secondary">Cancelled</span>
                @endif
            </td>

            {{-- Action --}}
            <td>
                <div class="button--group">

                    {{-- Edit --}}
                     @if ($cheque->status != 'cleared')
                    <button class="btn btn-sm Edit btn-outline--primary chequeFormBtn"
                        data-action="{{ route('admin.cheque.save', $cheque->id) }}"
                        data-resource="{{ json_encode($cheque->only(['id', 'type', 'tenant_id', 'landlord_id', 'booking_id', 'amount', 'cheque_number', 'bank_id', 'given_date', 'status'])) }}"
                        data-modal_title="Edit Cheque">
                        <i class="la la-pencil"></i> Edit
                    </button>
                    @endif

                    {{-- Status Toggle --}}
                   @if ($cheque->status == 'pending')
                        <button class="btn btn-sm btn-outline--success chequeStatusBtn"
                            data-action="{{ route('admin.cheque.status', $cheque->id) }}"
                           data-cheque_id="{{$cheque->id}}"
                           data-booking_id="{{$cheque->booking_id}}"
                            data-status="cleared"
                            data-question="Are you sure you want to mark this cheque as cleared?">
                            <i class="la la-check"></i> @lang('Clear')
                        </button>

                        <button class="btn btn-sm btn-outline--danger chequeStatusBtn"
                            data-action="{{ route('admin.cheque.status', $cheque->id) }}"
                            data-status="bounced"
                            data-booking_id="{{ $cheque->booking_id }}"
                            data-id="{{ $cheque->id }}"
                            data-question="Are you sure you want to mark this cheque as bounced?">
                            <i class="la la-times"></i> @lang('Bounce')
                        </button>
                    @else
                        {{-- <button class="btn btn-sm btn-outline--info chequeStatusBtn"
                            data-action="{{ route('admin.cheque.status', $cheque->id) }}"
                            data-status="pending"
                            data-question="Do you want to revert this cheque status to pending?">
                            <i class="la la-undo"></i> @lang('Revert')
                        </button> --}}
                    @endif
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="10" class="text-center text-muted">
                No cheques found
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
                </div>
            </div>

            {{-- Pagination --}}
            @if ($cheques->hasPages())
            <div class="card-footer py-4">
                {{ paginateLinks($cheques) }}
            </div>
            @endif
        </div>
    </div>
</div>
<div class="modal fade" id="imageZoomModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Cheque Preview')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img src="" id="zoomedImage" class="img-fluid" style="max-height: 80vh;">
            </div>
        </div>
    </div>
</div>
{{-- MODAL --}}
<div class="modal fade" id="cuModal" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content">

            {{-- HEADER --}}
            <div class="modal-header">
                <h5 class="modal-title">Add Cheque</h5>
                <button class="close" data-bs-dismiss="modal">
                    <i class="las la-times"></i>
                </button>
            </div>

            {{-- FORM --}}
            <form action="{{ route('admin.cheque.save') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-body">
                    <div class="row">
                         {{-- Type --}}
                                <div class="col-md-12 form-group">
                                    <label>Type</label>
                                    <select name="type" class="form-control typeSelect">
                                        <option value="tenant">Tenant</option>
                                        <option value="landlord">Landlord</option>
                                    </select>
                                </div>

                                <div class="col-md-12 form-group ownerDiv d-none">
                                   <label>Landlord</label>
                                       <select name="owner_id" class="form-control ownerSelect">
                                            <option value="">Select Landlord</option>
                                            @foreach($owners as $owner)
                                                @php
                                                    $buildingNames = $owner->rooms->pluck('building.name')->filter()->unique()->sort()->implode(', ');
                                                @endphp
                                                <option value="{{ $owner->id }}">
                                                    {{ $owner->owner_name }}{{ $buildingNames !== '' ? " ($buildingNames)" : '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                 </div>

                                    <div class="col-md-12 form-group tenantDiv">
                                        <label>Tenant</label>
                                        <select name="tenant_id" class="form-control tenantSelect">
                                            <option value="">Select Tenant</option>
                                            @foreach($tenants as $tenant)
                                                @php
                                                    $properties = $tenant->bookings->pluck('room')->filter()
                                                        ->map(fn ($room) => collect([$room->building?->name, $room->flat_name ?: $room->room_number])->filter()->implode(' - '))
                                                        ->filter()->unique()->sort()->implode(', ');
                                                @endphp
                                                <option value="{{ $tenant->id }}">
                                                    {{ $tenant->tenant_name }}{{ $properties !== '' ? " ($properties)" : '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-12 form-group">
                                        <label for="cheque-building">Building Name</label>
                                        <select id="cheque-building" name="cheque_building_id" class="form-control" disabled>
                                            <option value="">Select Building</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12 form-group">
                                        <label for="cheque-unit">Flat/Unit Name</label>
                                        <select id="cheque-unit" name="cheque_room_id" class="form-control" disabled>
                                            <option value="">Select Flat/Unit</option>
                                        </select>
                                        <small id="cheque-booking-feedback" class="text-muted" role="status"></small>
                                    </div>
                                    <div class="col-md-12 form-group bookingDiv d-none">
                                        <label>Booking</label>
                                        <select name="booking_id" class="form-control bookingSelect" disabled>
                                            <option value="">Select Booking</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12 form-group ownerbookingDiv d-none">
                                        <label>Contract Number</label>
                                        <select name="contract_id" class="form-control ownerbookingSelect">
                                            <option value="">Select Contract</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12 form-group dueDiv d-none">
                                        <label>Due Amount</label>
                                        <input type="text" class="form-control dueAmount" readonly>
                                    </div>
                                     {{-- Amount --}}
                                        <div class="col-md-12 form-group">
                                            <label>Amount</label>
                                            <input type="number" step="0.01" name="amount" class="form-control" required>
                                        </div>

                                        <div class="form-group">
                                            <label>Cheque Image</label>
                                            <input type="file" name="image" class="form-control" accept=".png, .jpg, .jpeg">
                                        </div>

                                   {{-- Cheque Number --}}
                                    <div class="chequeFields">
                                        {{-- Cheque Number --}}
                                        <div class="col-md-12 form-group">
                                            <label>Cheque Number</label>
                                            <input type="text" name="cheque_number" class="form-control">
                                        </div>
                                    </div>
                                <div class="transferFields d-none">
                                    <div class="col-md-12 form-group">
                                        <label>Transaction Reference</label>
                                        <input type="text" name="reference_number" class="form-control">
                                    </div>

                                    <div class="col-md-12 form-group">
                                        <label>Bank Transaction ID</label>
                                        <input type="text" name="trxn_id" class="form-control">
                                    </div>
                                </div>

                       

                        {{-- Bank --}}
                        <div class="col-md-12 form-group">
                                            <label>Select Bank Details</label>
                                            <input type="text" name="bank_id" class="form-control">
                                        </div>

                        {{-- Given Date --}}
                        <div class="col-md-12 form-group">
                            <label>Given Date</label>
                            <input type="date" name="given_date" class="form-control">
                        </div>

                       

                        {{-- Status --}}
                        <div class="col-md-12 form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="pending">Pending</option>
                                <option value="cleared">Cleared</option>
                                <option value="bounced">Bounced</option>
                            </select>
                        </div>

                    </div>
                </div>

                {{-- FOOTER --}}
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary w-100">
                        Save Cheque
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
<div id="chequeStatusModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Update Cheque Status')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="las la-times"></i>
                </button>
            </div>
            <form method="POST" id="cheque-status-form">
                @csrf
                  <input type="hidden" name="cheque_id" id="modal_cheque_id">
                  <input type="hidden" name="booking_id" id="modal_booking_id">
                  <input type="hidden" name="tenant_id" id="modal_tenant_id">
                <div class="modal-body">
                    <p class="cheque-question text-center fw-bold"></p>
                    
                    <div class="form-group mt-3" id="chequeDateGroup">
                        <label class="fw-bold">@lang('Transaction Date')</label>
                        <input type="date" name="transaction_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        <small class="text-muted">@lang('Specify when the cheque was cleared or bounced.')</small>
                    </div>
                    <div class="col-md-12 form-group">
                            <label>Bank</label>
                            <select name="bank_id" class="form-control" required>
                                <option value="">Select Bank</option>
                                @foreach($banks as $bank)
                                    <option value="{{ $bank->id }}">
                                        {{ $bank->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                </div>
                <input type="hidden" name="status" id="cheque_modal_status">
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Cancel')</button>
                    <button type="submit" class="btn btn--primary">@lang('Update Status')</button>
                </div>
            </form>
        </div>
    </div>
</div>
<x-confirmation-modal />

@endsection


{{-- ADD BUTTON --}}
@push('breadcrumb-plugins')
<button class="btn btn-sm btn-outline--primary chequeFormBtn" data-modal_title="Add Cheque">
    <i class="las la-plus"></i> Add Cheque
</button>
@endpush


@push('script')
<script>
        (function($) {
            "use strict";
            $(document).on('click', '.chequeStatusBtn', function() {
                const modal = $('#chequeStatusModal');
                const data = $(this).data();
                
                // Set form action and question
                modal.find('.cheque-question').text(data.question);
                modal.find('form').attr('action', data.action);
                modal.find('#cheque_modal_status').val(data.status);
                 modal.find('#modal_cheque_id').val(data.cheque_id);
                 modal.find('#modal_tenant_id').val(data.tenant_id);
                modal.find('#modal_booking_id').val(data.booking_id);

                // Show date field ONLY for cleared or bounced statuses
                if (data.status === 'cleared' || data.status === 'bounced') {
                    modal.find('#chequeDateGroup').show();
                    modal.find('input[name="transaction_date"]').prop('required', true);
                    modal.find('input[name="bank_id"]').prop('required', true);
                } else {
                    modal.find('#chequeDateGroup').hide();
                    modal.find('input[name="transaction_date"]').prop('required', false);
                }

                modal.modal('show');
            });
        })(jQuery);
    (function ($) {
        'use strict';

        const modal = $('#cuModal');
        const form = modal.find('form')[0];
        const addAction = form.action;
        const type = modal.find('.typeSelect');
        const tenant = modal.find('.tenantSelect');
        const owner = modal.find('.ownerSelect');
        const building = modal.find('#cheque-building');
        const unit = modal.find('#cheque-unit');
        const booking = modal.find('.bookingSelect');
        const contract = modal.find('.ownerbookingSelect');
        const feedback = modal.find('#cheque-booking-feedback');
        const save = modal.find('button[type=submit]');
        const urls = {
            tenant: @json(route('admin.cheque.tenant.bookings', '__id__')),
            owner: @json(route('admin.cheque.owner.bookings', '__id__')),
            bookingDue: @json(route('admin.cheque.booking.due', '__id__')),
            contractDue: @json(route('admin.cheque.owner.booking.due', '__id__')),
        };
        const flows = {
            tenant: { person: tenant, reference: booking, number: 'booking_number', label: 'Booking', url: urls.tenant, due: urls.bookingDue },
            landlord: { person: owner, reference: contract, number: 'contract_number', label: 'Contract', url: urls.owner, due: urls.contractDue },
        };
        let propertyOptions = [];
        let bookingsRequest;
        let dueRequest;
        let resource = null;

        function endpoint(url, id) {
            return url.replace('__id__', encodeURIComponent(id));
        }

        function options(select, placeholder, values, preferred = '', autoSelect = false) {
            select.empty().append(new Option(placeholder, ''));
            values.forEach((label, id) => select.append(new Option(label, id)));
            const selected = String(preferred || '');
            select.val(values.has(selected) ? selected : (autoSelect && values.size === 1 ? values.keys().next().value : ''));
        }

        function clearDue() {
            dueRequest?.abort();
            modal.find('.dueDiv').addClass('d-none');
            modal.find('.dueAmount').val('');
        }

        function showDue(url, id) {
            clearDue();
            if (!id) return;

            dueRequest = $.getJSON(endpoint(url, id)).done(result => {
                modal.find('.dueAmount').val(result.due);
                modal.find('.dueDiv').removeClass('d-none');
            });
        }

        function updateReference() {
            const flow = flows[type.val()];
            save.prop('disabled', !flow.reference.val());
            showDue(flow.due, flow.reference.val());
        }

        function populateReferences(preferred = '') {
            const flow = flows[type.val()];
            const matches = propertyOptions.filter(item => String(item.building_id) === building.val() && String(item.room_id) === unit.val());
            options(flow.reference, 'Select ' + flow.label, new Map(matches.map(item => [String(item.id), item[flow.number]])), preferred, true);
            flow.reference.prop('disabled', matches.length === 0);
            updateReference();
        }

        function populateUnits(preferred = null) {
            const matches = propertyOptions.filter(item => String(item.building_id) === building.val());
            options(unit, 'Select Flat/Unit', new Map(matches.map(item => [String(item.room_id), item.room_name])), preferred?.room_id, true);
            unit.prop('disabled', matches.length === 0);
            populateReferences(preferred?.id);
        }

        function loadProperties(preferred = '') {
            const flow = flows[type.val()];
            bookingsRequest?.abort();
            propertyOptions = [];
            feedback.text('');
            options(building, 'Select Building', new Map());
            building.prop('disabled', true);
            populateUnits();
            if (!flow.person.val()) return;

            feedback.text('Loading ' + flow.label.toLowerCase() + 's…');
            const query = preferred ? { cheque_id: resource.id } : {};
            bookingsRequest = $.getJSON(endpoint(flow.url, flow.person.val()), query).done(result => {
                propertyOptions = result.bookings;
                const selected = propertyOptions.find(item => String(item.id) === String(preferred || ''));
                const buildings = new Map(propertyOptions.map(item => [String(item.building_id), item.building_name]));
                options(building, 'Select Building', buildings, selected?.building_id, true);
                building.prop('disabled', buildings.size === 0);
                populateUnits(selected);
                feedback.text(buildings.size ? '' : 'No unpaid ' + flow.label.toLowerCase() + 's with a building and flat were found.');
            }).fail((_, state) => {
                if (state !== 'abort') feedback.text('Could not load ' + flow.label.toLowerCase() + 's. Try selecting again.');
            });
        }

        function updateType(preferred = '') {
            const isTenant = type.val() === 'tenant';
            modal.find('.tenantDiv, .bookingDiv').toggleClass('d-none', !isTenant);
            modal.find('.ownerDiv').toggleClass('d-none', isTenant);
            modal.find('.ownerbookingDiv').toggleClass('d-none', isTenant);
            tenant.prop({ disabled: !isTenant, required: isTenant });
            owner.prop({ disabled: isTenant, required: !isTenant });
            building.add(unit).prop({ disabled: true, required: true });
            booking.prop({ disabled: true, required: isTenant });
            contract.prop({ disabled: true, required: !isTenant });
            loadProperties(preferred);
        }

        $(document).on('click', '.chequeFormBtn', function () {
            resource = $(this).data('resource') || null;
            form.reset();
            form.action = $(this).data('action') || addAction;
            modal.find('.modal-title').text($(this).data('modal_title'));
            if (resource) {
                ['type', 'tenant_id', 'amount', 'cheque_number', 'bank_id', 'given_date', 'status'].forEach(name => {
                    $(form.elements[name]).val(resource[name] ?? '');
                });
                owner.val(resource.landlord_id ?? '');
            }
            updateType(resource?.booking_id);
            modal.modal('show');
        });

        type.on('change', () => updateType());
        tenant.add(owner).on('change', () => loadProperties());
        building.on('change', () => populateUnits());
        unit.on('change', () => populateReferences());
        booking.add(contract).on('change', updateReference);
    })(jQuery);
    $(document).on('change', '.transactionType', function () {
    let type = $(this).val();

    if (type === 'cheque') {
        $('.chequeFields').removeClass('d-none');
        $('.transferFields').addClass('d-none');

        // optional reset
        $('input[name="reference_number"], input[name="bank_txn_id"]').val('');
    }

    if (type === 'transfer') {
        $('.chequeFields').addClass('d-none');
        $('.transferFields').removeClass('d-none');

        // optional reset
        $('input[name="cheque_number"]').val('');
    }
});
function zoomImage(imageUrl) {
        let modal = $('#imageZoomModal');
        modal.find('#zoomedImage').attr('src', imageUrl);
        modal.modal('show');
    }
</script>
<script>
(function ($) {
    "use strict";

    $('#cuModal').on('shown.bs.modal', function () {
        $(document).off('focusin.modal');
    });

})(jQuery);
</script>
@endpush
