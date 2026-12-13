<div id="cuModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <div class="modal-header bg--primary text-white">
                <h5 class="modal-title text-white">Add Investment</h5>
                <button type="button" class="close text-white" data-bs-dismiss="modal">
                    <i class="las la-times"></i>
                </button>
            </div>

            <form action="{{ route('admin.investment.save') }}" method="POST">
                @csrf

                <div class="modal-body">

                    <div class="row">

                        {{-- CATEGORY --}}
                        <div class="col-md-6 form-group">
                            <label>@lang('Category')</label>

                            <select name="investment_category_id" class="form-control">
                                <option value="">Select</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- TYPE --}}
                        <div class="col-md-6 form-group">
                            <label>@lang('Is Apartment?')</label>

                            <select name="is_apartment" id="is_apartment" class="form-control">
                                <option value="0">No</option>
                                <option value="1">Yes</option>
                            </select>
                        </div>

                        {{-- BUILDING --}}
                        <div class="col-md-6 d-none" id="building_section">
                            <label>Building</label>
                            <select name="building_id" id="building_id" class="form-control">
                                <option value="">Select</option>
                                @foreach($buildings as $b)
                                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- ROOM --}}
                        <div class="col-md-6 d-none" id="room_section">
                            <label>Room</label>
                            <select name="room_id" id="room_id" class="form-control">
                                <option value="">Select Building First</option>
                            </select>
                        </div>

                        {{-- PAYMENT --}}
                        <div class="col-md-6 form-group">
                            <label>@lang('Payment Method')</label>

                            <select name="payment_method" class="form-control" id="payment_method">
                                <option value="cash">Cash</option>
                                <option value="bank">Bank</option>
                            </select>
                        </div>

                        {{-- BANK --}}
                        <div class="col-md-6 form-group d-none" id="bank_section">
                            <label>@lang('Bank Account')</label>

                            <select name="bank_account_id" class="form-control">
                                <option value="">Select</option>
                                @foreach($banks as $bank)
                                    <option value="{{ $bank->id }}">
                                        {{ $bank->name }}( {{ $bank->account_number }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- AMOUNT --}}
                        <div class="col-md-6 form-group">
                            <label>@lang('Amount')</label>
                            <input type="number" name="amount" class="form-control" min="0.01" step="0.01" required>
                        </div>

                        {{-- DATE --}}
                        <div class="col-md-6 form-group">
                            <label>@lang('Date')</label>
                            <input type="date" name="investment_date" class="form-control" required
                                   value="{{ date('Y-m-d') }}">
                        </div>

                        {{-- DETAILS --}}
                        <div class="col-md-12 form-group">
                            <label>@lang('Details')</label>
                            <textarea name="details" class="form-control"></textarea>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn--primary w-100">
                        Save Investment
                    </button>
                </div>

            </form>

        </div>

    </div>
</div>
@push('script')
<script>
(function ($) {
    "use strict";

    // Apartment toggle
    $(document).on('change', '#is_apartment', function () {

        if ($(this).val() == 1) {
            $('#building_section').removeClass('d-none');
        } else {
            $('#building_section, #room_section').addClass('d-none');
            $('#building_id').val('');
            $('#room_id').html('');
        }
    });

    // Load rooms via AJAX
    $(document).on('change', '#building_id', function () {

        let buildingId = $(this).val();

        if (!buildingId) return;

        $.ajax({
            url: "{{ url('admin/investment/rooms') }}/" + buildingId,
            type: "GET",
            success: function (data) {

                let html = '<option value="">Select Room</option>';

                $.each(data, function (key, room) {
                    html += `<option value="${room.id}">${room.flat_name}</option>`;
                });

                $('#room_id').html(html);
                $('#room_section').removeClass('d-none');

            }
        });

    });

    // Payment method toggle
    $(document).on('change', '#payment_method', function () {

        if ($(this).val() == 'bank') {
            $('#bank_section').removeClass('d-none');
        } else {
            $('#bank_section').addClass('d-none');
        }

    });

})(jQuery);
</script>
@endpush
