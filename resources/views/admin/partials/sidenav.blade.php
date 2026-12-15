
@php
    $sideBarLinks = json_decode($sidenav);
@endphp

<!-- Mobile Button -->
<button type="button" class="mobile-sidebar-btn d-lg-none">
    <i class="las la-bars"></i>
</button>

<!-- Overlay -->
<div class="sidebar-overlay"></div>

<!-- Sidebar -->
<div class="sidebar bg--dark">

    <button class="res-sidebar-close-btn d-none">
        <i class="las la-times"></i>
    </button>

    <div class="sidebar__inner">

        <div class="sidebar__logo">
            <a href="{{ route('admin.dashboard') }}" class="sidebar__main-logo">
                <img src="{{ siteLogo() }}" alt="image">
            </a>
        </div>

        <div class="sidebar__menu-wrapper">
            <ul class="sidebar__menu">

                @foreach ($sideBarLinks as $key => $data)

                    @if (@$data->header && auth()->guard('admin')->id() == 1)
                        <li class="sidebar__menu-header">{{ __($data->header) }}</li>
                    @endif

                    @if (@$data->submenu)

                        @can(array_map(fn ($item) => $item->permission ?? $item->route_name, $data->submenu))

                            <li class="sidebar-menu-item sidebar-dropdown {{ menuActive(@$data->menu_active, 2) }}">

                                <a href="javascript:void(0)" class="{{ menuActive(@$data->menu_active, 3) }}">
                                    <i class="menu-icon {{ @$data->icon }}"></i>
                                    <span class="menu-title">{{ __(@$data->title) }}</span>

                                    @foreach (@$data->counters ?? [] as $counter)
                                        @if ($$counter > 0)
                                            <span class="menu-badge menu-badge-level-one bg--warning ms-auto">
                                                <i class="fas fa-exclamation"></i>
                                            </span>
                                            @break
                                        @endif
                                    @endforeach
                                </a>

                                <div class="sidebar-submenu {{ menuActive(@$data->menu_active, 2) }}">
                                    <ul>

                                        @foreach ($data->submenu as $menu)

                                            @php
                                                $submenuParams = null;

                                                if (@$menu->params) {
                                                    foreach ($menu->params as $submenuParamVal) {
                                                        $submenuParams[] = array_values((array) $submenuParamVal)[0];
                                                    }
                                                }
                                            @endphp

                                            @can($menu->permission ?? $menu->route_name)

                                                <li class="sidebar-menu-item {{ menuActive(@$menu->menu_active) }}">

                                                    <a href="{{ route(@$menu->route_name, $submenuParams) }}"
                                                        class="nav-link">

                                                        <i class="menu-icon las la-dot-circle"></i>

                                                        <span class="menu-title">
                                                            {{ __($menu->title) }}
                                                        </span>

                                                        @php $counter = @$menu->counter; @endphp

                                                        @if (@$$counter)
                                                            <span class="menu-badge bg--info ms-auto">
                                                                {{ @$$counter }}
                                                            </span>
                                                        @endif

                                                    </a>

                                                </li>

                                            @endcan

                                        @endforeach

                                    </ul>
                                </div>

                            </li>

                        @endcan

                    @else

                        @php
                            $mainParams = null;

                            if (@$data->params) {
                                foreach ($data->params as $paramVal) {
                                    $mainParams[] = array_values((array) $paramVal)[0];
                                }
                            }
                        @endphp

                        @can(@$data->route_name)

                            <li class="sidebar-menu-item {{ menuActive(@$data->menu_active) }}">

                                <a href="{{ route(@$data->route_name, $mainParams) }}" class="nav-link">

                                    <i class="menu-icon {{ $data->icon }}"></i>

                                    <span class="menu-title">
                                        {{ __(@$data->title) }}
                                    </span>

                                    @php $counter = @$data->counter; @endphp

                                    @if (@$$counter)
                                        <span class="menu-badge bg--info ms-auto">
                                            {{ @$$counter }}
                                        </span>
                                    @endif

                                </a>

                            </li>

                        @endcan

                    @endif

                @endforeach

            </ul>
        </div>

        <div class="version-info text-center text-uppercase">
            <span class="text--primary">
                {{ __(systemDetails()['name']) }}
            </span>

            <span class="text--success">
                @lang('V'){{ systemDetails()['version'] }}
            </span>
        </div>

    </div>

</div>

@push('style')
<style>

.sidebar-overlay{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,.5);
    z-index:998;
    display:none;
}

.mobile-sidebar-btn{
    display:none;
}

.res-sidebar-close-btn{
    display:none;
}

@media(max-width:991px){

    .mobile-sidebar-btn{
        display:block;
        position:fixed;
        top:2px;
        left:2px;
        z-index:1001;
        border:none;
        background:#7580b3;
        padding:8px 12px;
        border-radius:5px;
        font-size:22px;
    }

    .sidebar{
        left:-250px !important;
        transition:.3s;
        z-index:999;
    }

    .sidebar.show{
        left:0 !important;
    }

    .sidebar-overlay.show{
        display:block;
    }

    .res-sidebar-close-btn{
        display:block;
        position:absolute;
        right:15px;
        top:15px;
        border:none;
        background:none;
        color:#fff;
        font-size:22px;
        z-index:1000;
    }
}

</style>
@endpush

@push('script')
<script>

if ($('li').hasClass('active')) {
    $('.sidebar__menu-wrapper').animate({
        scrollTop: $(".active").offset().top - 320
    }, 500);
}

$(document).ready(function(){

    $('.mobile-sidebar-btn').on('click', function(){
        $('.sidebar').addClass('show');
        $('.sidebar-overlay').addClass('show');
    });

    $('.res-sidebar-close-btn, .sidebar-overlay').on('click', function(){
        $('.sidebar').removeClass('show');
        $('.sidebar-overlay').removeClass('show');
    });

});

</script>
@endpush
