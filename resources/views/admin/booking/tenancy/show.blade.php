@extends('admin.layouts.app')

@section('panel')
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body d-flex flex-wrap gap-4 align-items-center">
            <div><strong>@lang('Booking')</strong><br>{{ $details['booking_number'] }}</div>
            <div><strong>@lang('Building')</strong><br>{{ $details['building_name'] }}</div>
            <div><strong>@lang('Flat/Unit No')</strong><br>{{ $details['unit_number'] }}</div>
            <div><strong>@lang('Status')</strong><br>{{ $contract?->issued_at ? __('Issued') : __('Draft') }}</div>
        </div>
    </div>

    @if ($canEdit)
        <form id="tenancy-draft-form" action="{{ route('admin.booking.tenancy.draft', $booking) }}" method="POST">
            @csrf
            <input type="hidden" name="revision" value="{{ $contract?->revision ?? 0 }}">
            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0">@lang('Tenant and Contract Dates')</h5></div>
                <div class="card-body row g-3">
                    @foreach ([
                        'tenant_name' => ['Tenant Name', 'text', 255, true],
                        'unit_type' => ['Unit Type', 'text', 100, true],
                        'nationality' => ['Nationality', 'text', 100, false],
                        'email' => ['Email', 'email', 255, false],
                        'phone' => ['Phone', 'tel', 40, false],
                        'identification' => ['Emirates ID / Trade License', 'text', 255, false],
                        'passport' => ['Passport Number', 'text', 100, false],
                        'documented_on' => ['Documentation Date', 'date', null, true],
                        'starts_on' => ['Contract Start Date', 'date', null, true],
                        'ends_on' => ['Contract End Date', 'date', null, true],
                    ] as $field => [$label, $type, $length, $required])
                        <div class="col-md-4">
                            <label for="tenancy-{{ $field }}">{{ __($label) }}</label>
                            <input id="tenancy-{{ $field }}" name="{{ $field }}" type="{{ $type }}" class="form-control"
                                value="{{ old($field, $details[$field]) }}" @if($length) maxlength="{{ $length }}" @endif @required($required)>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0">@lang('Amounts (AED)')</h5></div>
                <div class="card-body row g-3">
                    <div class="col-md-4">
                        <label for="tenancy-monthly-rent">@lang('Agreed Monthly Rent')</label>
                        <input id="tenancy-monthly-rent" name="monthly_rent" type="number" min="0.01" max="99999999.99" step="0.01" class="form-control"
                            value="{{ old('monthly_rent', $details['monthly_rent']) }}" required>
                        <small class="text-muted">@lang('Enter the monthly amount agreed with the tenant.')</small>
                    </div>
                    <div class="col-md-4">
                        <label for="tenancy-dewa-mode">@lang('DEWA')</label>
                        <select id="tenancy-dewa-mode" name="dewa_mode" class="form-control" required>
                            <option value="included" @selected(old('dewa_mode', $details['dewa_mode']) === 'included')>@lang('Included in monthly rent')</option>
                            <option value="excluded" @selected(old('dewa_mode', $details['dewa_mode']) === 'excluded')>@lang('Paid separately by tenant')</option>
                        </select>
                    </div>
                    <div id="tenancy-dewa-group" class="col-md-4">
                        <label for="tenancy-dewa-allowance">@lang('Included DEWA Allowance')</label>
                        <input id="tenancy-dewa-allowance" name="dewa_allowance" type="number" min="0" max="99999999.99" step="0.01" class="form-control"
                            value="{{ old('dewa_allowance', $details['dewa_allowance']) }}">
                    </div>
                    <div class="col-md-4">
                        <label for="tenancy-deposit">@lang('Security Deposit')</label>
                        <input id="tenancy-deposit" name="deposit" type="number" min="0" max="99999999.99" step="0.01" class="form-control"
                            value="{{ old('deposit', $details['deposit']) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label for="tenancy-deposit-treatment">@lang('Deposit Treatment')</label>
                        <select id="tenancy-deposit-treatment" name="deposit_treatment" class="form-control" required>
                            <option value="">@lang('Select deposit treatment')</option>
                            <option value="held" @selected(old('deposit_treatment', $details['deposit_treatment']) === 'held')>@lang('Already held or zero')</option>
                            <option value="due" @selected(old('deposit_treatment', $details['deposit_treatment']) === 'due')>@lang('Collect with this contract')</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="tenancy-office-charge">@lang('Office Charge')</label>
                        <input id="tenancy-office-charge" name="office_charge" type="number" min="0" max="99999999.99" step="0.01" class="form-control"
                            value="{{ old('office_charge', $details['office_charge']) }}" required>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <button type="submit" class="btn btn--primary">@lang('Save Draft')</button>
                </div>
            </div>
        </form>
    @endif

    @if ($contract)
        <div class="card mb-4">
            <div class="card-header"><h5 class="mb-0">{{ $contract->issued_at ? __('Issued Contract') : __('Saved Draft') }}</h5></div>
            <div class="card-body">
                <p>{{ $details['tenant_name'] }} · {{ $details['starts_on'] }} → {{ $details['ends_on'] }}</p>
                <p><strong>@lang('Total Due'):</strong> AED {{ $money($details['amounts']['total_due']) }}</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.booking.tenancy.pdf', $booking) }}" target="_blank" rel="noopener" class="btn btn-outline--primary">
                        {{ $contract->issued_at ? __('Open Contract PDF') : __('Preview Saved PDF') }}
                    </a>
                    @if ($contract->issued_at)
                        <a href="{{ route('admin.booking.tenancy.print', $booking) }}" target="_blank" rel="noopener" class="btn btn-outline--primary">
                            @lang('Open A4 Print Copy')
                        </a>
                    @endif
                    @if ($canEdit)
                        <form id="tenancy-issue-form" action="{{ route('admin.booking.tenancy.issue', $booking) }}" method="POST">
                            @csrf
                            <input type="hidden" name="revision" value="{{ $contract->revision }}">
                            <button type="submit" id="tenancy-issue" class="btn btn--primary">@lang('Issue Saved Draft')</button>
                        </form>
                    @endif
                </div>
                @if ($canEdit)
                    <small id="tenancy-issue-hint" class="text-muted">@lang('Review the saved PDF and include the applicable addendum before signing.')</small>
                @endif
            </div>
        </div>

        @if ($contract->issued_at)
            <div class="card">
                <div class="card-body">
                    @if ($contract->signed_at)
                        <a class="btn btn-outline--primary" href="{{ route('admin.booking.tenancy.signed.download', $booking) }}">@lang('Download Signed Copy')</a>
                    @else
                        <form action="{{ route('admin.booking.tenancy.signed.upload', $booking) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="signed-contract">@lang('Signed Contract (PDF, up to 5 MB)')</label>
                                <input id="signed-contract" class="form-control" type="file" name="signed_contract" accept=".pdf,application/pdf" required>
                            </div>
                            <button type="submit" class="btn btn--primary">@lang('Upload Signed Copy')</button>
                        </form>
                    @endif
                </div>
            </div>
        @endif
    @endif
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('admin.booking.tenancy.index') }}" class="btn btn-sm btn-outline--primary">@lang('Back to Tenancy Contracts')</a>
@endpush

@if ($canEdit)
    @push('script')
        <script>
            const tenancyDewaMode = document.getElementById('tenancy-dewa-mode');
            const tenancyDewaAllowance = document.getElementById('tenancy-dewa-allowance');
            function updateTenancyDewa() {
                const included = tenancyDewaMode.value === 'included';
                document.getElementById('tenancy-dewa-group').hidden = !included;
                tenancyDewaAllowance.disabled = !included;
                tenancyDewaAllowance.required = included;
            }
            tenancyDewaMode.addEventListener('change', updateTenancyDewa);
            updateTenancyDewa();

            const tenancyIssue = document.getElementById('tenancy-issue');
            if (tenancyIssue) {
                document.getElementById('tenancy-draft-form').addEventListener('input', () => {
                    tenancyIssue.disabled = true;
                    document.getElementById('tenancy-issue-hint').textContent = @json(__('Save your changes before issuing the contract.'));
                });
                document.getElementById('tenancy-issue-form').addEventListener('submit', event => {
                    if (!window.confirm(@json(__('Issue and lock this saved tenancy contract?')))) {
                        event.preventDefault();
                    }
                });
            }
        </script>
    @endpush
@endif
