@extends('admin.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table--light">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Emirates ID</th>
                                    <th>Photo</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($agents as $item)
                                    <tr>
                                        <td>{{ $agents->firstItem() + $loop->index }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->phone }}</td>
                                        <td>{{ $item->emirates_id }}</td>
                                        <td>
                                            @if($item->photo)
                                                <img src="{{ asset('uploads/agents/' . $item->photo) }}" width="40">
                                            @else
                                                <span class="text-muted">No Photo</span>
                                            @endif
                                        </td>
                                        <td>@php echo $item->statusBadge @endphp</td>
                                        <td>
                                            <a href="{{ route('admin.hotel.agent.details', $item->id) }}"
                                                class="btn btn-sm btn-outline--info">
                                                <i class="las la-history"></i> Details
                                             </a>
                                            <button class="btn btn-sm btn-outline--primary cuModalBtn"
                                                data-resource="{{ $item }}">
                                                <i class="la la-pencil"></i> Edit
                                            </button>

                                            @if($item->status)
                                                <button class="btn btn-sm btn-outline--danger confirmationBtn"
                                                    data-action="{{ route('admin.hotel.agent.status', $item->id) }}"
                                                    data-question="Are you sure to disable this agent?">
                                                    Disable
                                                </button>
                                            @else
                                                <button class="btn btn-sm btn-outline--success confirmationBtn"
                                                    data-action="{{ route('admin.hotel.agent.status', $item->id) }}"
                                                    data-question="Are you sure to enable this agent?">
                                                    Enable
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="100%" class="text-center">No Data Found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    {{ paginateLinks($agents) }}
                </div>
            </div>
        </div>
    </div>

    {{-- Partial Modal --}}
    @include('admin.hotel.partials.agent_modal')

    <x-confirmation-modal />
@endsection

@push('breadcrumb-plugins')
    <button class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="Add New Agent" type="button">
        <i class="las la-plus"></i>@lang('Add New Agent')
    </button>
@endpush

@push('script')
    <script>
        (function ($) {
            "use strict";
            $('.cuModalBtn').on('click', function () {
                let data = $(this).data('resource');
                let modal = $('#AgentModal');
                let form = modal.find('form');
                
                form[0].reset();
                // Clear any existing ID from the action (prevents mixing up add/edit)
                let baseAction = "{{ route('admin.hotel.agent.save') }}";

                if (data) {
                    modal.find('.modal-title').text('Edit Agent');
                    form.attr('action', baseAction + '/' + data.id);

                    modal.find('[name=name]').val(data.name);
                    modal.find('[name=phone]').val(data.phone);
                    modal.find('[name=nid]').val(data.nid);
                    modal.find('[name=emirates_id]').val(data.emirates_id);
                    modal.find('[name=permanent_address]').val(data.permanent_address);
                    modal.find('[name=status]').val(data.status);
                } else {
                    modal.find('.modal-title').text('Add Agent');
                    form.attr('action', baseAction);
                }
                modal.modal('show');
            });
        })(jQuery);
    </script>
@endpush