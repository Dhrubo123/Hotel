@extends('admin.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">     
            <div class="card">
                <!-- Added Table Search Header -->
                <div class="card-header d-flex justify-content-between align-items-center bg-white border-bottom-0 pt-3 px-3">
                    <h5 class="card-title mb-0"></h5>
                    <div style="max-width: 300px; width: 100%;">
                        <div class="input-group">
                            <input type="text" id="tableSearch" class="form-control form-control-sm" placeholder="Search with any Parameters">
                            &nbsp;<span class="input-group-text bg--primary text-white py-0 px-2">
                                <i class="las la-search"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <!-- Added id="tenantTable" here -->
                        <table class="table table--light" id="tenantTable">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Photo</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($tenants as $item)
                                    <tr>
                                        <td>{{ $tenants->firstItem() + $loop->index }}</td>

                                        <td>{{ $item->tenant_name }}</td>
                                        <td>{{ $item->phone }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td>
                                            <div class="image-container">
                                                @if($item->photo)
                                                    <img src="{{ asset('uploads/tenants/' . $item->photo) }}" width="35" class="zoom-img me-1" title="Photo">
                                                @endif
                                                @if($item->emirates_image)
                                                    <img src="{{ asset('uploads/tenants/' . $item->emirates_image) }}" width="35" class="zoom-img me-1" title="@lang('Emirates ID / Trade License')">
                                                @endif
                                                @if($item->passport_image)
                                                    <img src="{{ asset('uploads/tenants/' . $item->passport_image) }}" width="35" class="zoom-img" title="Passport">
                                                @endif
                                            </div>
                                        </td>
                                    
                                        <td>@php echo $item->statusBadge @endphp</td>

                                        <td>
                                            <a href="{{ route('admin.hotel.tenant.details', $item->id) }}"
                                                class="btn btn-sm btn-outline--info">
                                                <i class="las la-history"></i> Details
                                             </a>
                                            <button class="btn btn-sm btn-outline--primary cuModalBtn"
                                                data-resource="{{ $item }}">
                                                Edit
                                            </button>

                                            @if($item->status)
                                                <button class="btn btn-sm btn-danger confirmationBtn"
                                                    data-action="{{ route('admin.hotel.tenant.status', $item->id) }}">
                                                    Disable
                                                </button>
                                            @else
                                                <button class="btn btn-sm btn-success confirmationBtn"
                                                    data-action="{{ route('admin.hotel.tenant.status', $item->id) }}">
                                                    Enable
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="no-data-row">
                                        <td colspan="100%" class="text-center">No Data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer">
                    {{ paginateLinks($tenants) }}
                </div>

            </div>
        </div>
    </div>

    {{-- Modal --}}
    @include('admin.hotel.partials.tenant_modal')

    <x-confirmation-modal />
@endsection

@can('admin.hotel.amenity.save')
    @push('breadcrumb-plugins')
        <button class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="@lang('Add New Amenity')" type="button">
            <i class="las la-plus"></i>@lang('Add New ')
        </button>
    @endpush
@endcan

@push('script')
    <script>
        (function ($) {
            "use strict";

            // --- Existing Tenant Modal Logic ---
            $('.cuModalBtn').on('click', function () {
                let data = $(this).data('resource');
                let modal = $('#TenantModal');
                modal.find('form')[0].reset();

                if (data) {
                    modal.find('.modal-title').text('Edit Tenant');
                    modal.find('[name=tenant_name]').val(data.tenant_name);
                    modal.find('[name=phone]').val(data.phone);
                    modal.find('[name=email]').val(data.email);
                    modal.find('[name=nid]').val(data.nid);
                    modal.find('[name=nationality]').val(data.nationality);
                    modal.find('[name=emirates_id]').val(data.emirates_id);
                    modal.find('[name=passport_number]').val(data.passport_number);
                    modal.find('[name=permanent_address]').val(data.permanent_address);
                    modal.find('[name=status]').val(data.status);

                    let action = "{{ route('admin.hotel.tenant.save') }}";
                    modal.find('form').attr('action', action + '/' + data.id);
                } else {
                    modal.find('.modal-title').text('Add Tenant');
                    modal.find('form').attr('action', "{{ route('admin.hotel.tenant.save') }}");
                }
                modal.modal('show');
            });

            // --- New jQuery Real-Time Table Search Logic ---
            $('#tableSearch').on('keyup', function () {
                let value = $(this).val().toLowerCase();
                
                $("#tenantTable tbody tr").filter(function () {
                    // Make sure we don't accidentally toggle the default fallback "No Data" row
                    if ($(this).hasClass('no-data-row')) return;
                    
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                });
            });

        })(jQuery);
    </script>
@endpush
