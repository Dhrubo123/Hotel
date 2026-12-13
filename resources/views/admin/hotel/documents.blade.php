@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table--light style--two table table-responsive-sm">
                            <thead>
                                <tr>
                                    <th style="width:4%">SL</th>
                                    <th style="width:12%">Title</th>
                                    <th style="width:20%">Document</th>
                                    <th style="width:20%">Status</th>
                                    <th style="width:10%">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($documents as $key => $document)
                                <tr>

                                    {{-- SL --}}
                                    <td>{{ ++$key }}</td>

                                    
                                    <td>
                                        <strong>{{ $document->title ?? '-' }}</strong><br>
                                       
                                    </td>

                                   <td>
                                        @if($document->file)

                                            <a href="{{ asset('uploads/documents/' . $document->file) }}"
                                            target="_blank"
                                            class="d-flex align-items-center gap-2 p-2 border rounded bg-light text-decoration-none">

                                                <i class="las la-file-alt text-primary" style="font-size:18px;"></i>

                                                <div>
                                                    <div style="font-size:13px; font-weight:600;">
                                                        View Document
                                                    </div>
                                                    <small class="text-muted">
                                                        Click to open
                                                    </small>
                                                </div>

                                            </a>

                                        @else
                                            <span class="text-muted">No File</span>
                                        @endif
                                    </td>

                                    {{-- Status --}}
                                    <td>
                                        {!! $document->statusBadge ?? '' !!}
                                    </td>

                                    {{-- Action --}}
                                    @can(['admin.report.document.status', 'admin.report.document.add'])
                                    <td>
                                        <div class="button--group d-flex flex-column gap-1">
                                            @can('admin.report.document.add')
                                            <button
                                                class="btn btn-sm btn-outline--primary editBtn"
                                                data-resource="{{ $document }}"><i class="la la-pencil"></i>@lang('Edit')
                                        
                                            </button>
                                            @endcan

                                            @if ($document->status == Status::ENABLE)
                                            <button class="btn btn-sm btn-outline--danger confirmationBtn"
                                                data-action="{{ route('admin.report.document.status', $document->id) }}"
                                                data-question="Disable this unit?"
                                                
                                                type="button"><i class="la la-eye-slash"></i>@lang('Disable')
                                        
                                            </button>
                                            @else
                                            <button class="btn btn-sm btn-outline--success confirmationBtn"
                                                data-action="{{ route('admin.report.document.status', $document->id) }}"
                                                data-question="Enable this unit?"
                                                type="button"><i class="la la-eye"></i>@lang('Enable')
                                            </button>
                                            @endif

                                        </div>
                                    </td>
                                    @endcan

                                </tr>

                                @empty
                                <tr>
                                    <td colspan="100%" class="text-center">
                                        {{ __($emptyMessage) }}
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($documents->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($documents) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

   @can('admin.report.document.add')
        <div class="modal fade" id="addModal">
            <div class="modal-dialog" role="document">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">@lang('Add Document')</h5>
                        <button class="close" data-bs-dismiss="modal">
                            <i class="las la-times"></i>
                        </button>
                    </div>

                     <form action="{{ route('admin.report.document.add') }}" enctype="multipart/form-data" method="POST">
                        @csrf

                        <div class="modal-body">

                            <!-- Building + Flat -->
                            <div class="row">
                                <div class="col-md-12">
                                    <label>Title<span class="text-danger">*</span></label>
                                    <input type="text" name="title" required class="form-control" placeholder="Contract Paper">
                                </div>
                                <div class="form-group flex-fill">
                                    <label>@lang('Document') (PDF Only)</label>
                                    <input type="file" name="file" class="form-control" accept=".pdf">
                                    <div id="existingDocument" class="mt-2"></div>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button class="btn btn--primary w-100">@lang('Submit')</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    @endcan

    @can('admin.report.document.add')
        <div class="modal fade" id="editModal">
            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5>@lang('Update Document')</h5>
                        <button class="close" data-bs-dismiss="modal">
                            <i class="las la-times"></i>
                        </button>
                    </div>

                    <form method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="modal-body">

                            <!-- Building + Flat -->
                            <div class="row">
                                
                                 <div class="col-md-12">
                                    <label>Title<span class="text-danger">*</span></label>
                                    <input type="text" name="title" required class="form-control" placeholder="Contract Paper of Flat">
                                </div>
                                    
                                <div class="form-group flex-fill">
                                    <label>@lang('Contract Document') (PDF Only)</label>

                                    <input type="file" name="file" class="form-control" accept=".pdf">

                                    {{-- 👇 ADD THIS --}}
                                    <div id="editFilePreview" class="mt-2"></div>
                                </div>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button class="btn btn--primary w-100">@lang('Update')</button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    @endcan

    @can('admin.hotel.room.status')
        <x-confirmation-modal />
    @endcan
   @endsection

    @push('breadcrumb-plugins')
        <button class="btn btn-outline--primary" data-bs-target="#addModal" data-bs-toggle="modal"><i class="las la-plus"></i> @lang('Add New')</button>
        <x-search-form filter='yes' />
    @endpush
@push('script-lib')
    <script src="{{ asset('assets/admin/js/moment.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/daterangepicker.min.js') }}"></script>
@endpush

@push('style-lib')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/daterangepicker.css') }}">
@endpush
@push('script')
    <script>
      "use strict";
        // Default the view to "Today", but allow navigation to the past
const start = moment(); 
const end = moment().add(1, 'days');

const dateRangeOptions = {
    // minDate: start, // <-- Keep this commented out or deleted to allow past dates
    startDate: start,
    endDate: end,
    showDropdowns: true, // Crucial for "Existing Tenants" to jump months/years quickly
    autoUpdateInput: false, 
    ranges: {
        'Next 1 Year':  [moment(), moment().add(365, 'days')],
        'Next 6 Months':  [moment(), moment().add(180, 'days')],
        'Next 30 Days': [moment(), moment().add(30, 'days')],
        'Next 7 Days': [moment(), moment().add(7, 'days')],
    },
    locale: {
    format: 'DD MMM YYYY',   // 17 May 2026
    cancelLabel: 'Clear'
}
};

const changeDatePickerText = (element, startDate, endDate) => {
    let from = startDate.format('DD MMM YYYY');
let to = endDate.format('DD MMM YYYY');
    
    $('#from_date').val(from);
    $('#to_date').val(to);
    
    $(element).val(
    startDate.format('DD MMM YYYY') + ' - ' + endDate.format('DD MMM YYYY')
);
};

// Initialize
$('.bookingDatePicker').daterangepicker(dateRangeOptions);

// Handle selection
$('.bookingDatePicker').on('apply.daterangepicker', (event, picker) => {
    changeDatePickerText(event.target, picker.startDate, picker.endDate);
});

// Handle Clear
$('.bookingDatePicker').on('cancel.daterangepicker', (event, picker) => {
    $(event.target).val('');
    $('#from_date').val('');
    $('#to_date').val('');
});

$('.editBtn').on('click', function () {

    let modal = $('#editModal');
    let resource = $(this).data('resource');

    let route = `{{ route('admin.report.document.update', '') }}/${resource.id}`;

    modal.find('form').attr('action', route);

    // Title
    console.log(resource);
    modal.find('[name=title]').val(resource.title);

    // File Preview
    let fileHtml = '';

    if (resource.file) {
        fileHtml = `
            <a href="{{ asset('uploads/documents') }}/${resource.file}"
               target="_blank"
               class="d-flex align-items-center gap-2 p-2 border rounded bg-light text-decoration-none">

                <i class="las la-file-pdf text-danger" style="font-size:18px;"></i>

                <div>
                    <div style="font-size:13px;font-weight:600;">
                        View Existing File
                    </div>
                    <small class="text-muted">Click to open</small>
                </div>

            </a>
        `;
    } else {
        fileHtml = `<span class="text-muted">No file uploaded</span>`;
    }

    modal.find('#editFilePreview').html(fileHtml);
    modal.modal('show');

});

$(document).on('click', '.removeRoomBtn', function () {
    $(this).closest('.form-group').remove();
});

$('#addModal, #editModal').on('shown.bs.modal', function () {
    $(document).off('focusin.modal');
});

$('#addModal').on('hidden.bs.modal', function () {
    $(this).find('.append-item').html('');
});
    </script>
    
@endpush
