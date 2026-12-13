<div class="row">
    <div class="col-md-12">
        <div class="card overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive table-responsive--sm">
                    <table class="table align-items-center table--light">
                        <thead>
                        <tr>
                            <th>@lang('Short Code')</th>
                            <th>@lang('Description')</th>
                        </tr>
                        </thead>
                        <tbody class="list">
    {{-- 1. Handle Template Shortcodes --}}
    @php
        $shortcodes = $template->shortcodes;
        if (is_string($shortcodes)) {
            $shortcodes = json_decode($shortcodes, true) ?? [];
        }
    @endphp

    @foreach($shortcodes as $shortcode => $key)
    <tr>
        {{-- blade-formatter-disable --}}
        <td><span class="short-codes">@php echo "{{". $shortcode ."}}" @endphp</span></td>
        {{-- blade-formatter-enable --}}
        <td>{{ __($key) }}</td>
    </tr>
    @endforeach

    {{-- 2. Handle Global Shortcodes --}}
    @php
        $globalShortcodes = gs('global_shortcodes');
        if (is_string($globalShortcodes)) {
            $globalShortcodes = json_decode($globalShortcodes, true) ?? [];
        }
    @endphp

    @foreach($globalShortcodes as $shortCode => $codeDetails)
    <tr>
        {{-- blade-formatter-disable --}}
        <td><span class="short-codes">@{{@php echo $shortCode @endphp}}</span></td>
        {{-- blade-formatter-enable --}}
        <td>{{ __($codeDetails) }}</td>
    </tr>
    @endforeach
</tbody>
                    </table>
                </div>
            </div>
        </div><!-- card end -->

    </div>
</div>
