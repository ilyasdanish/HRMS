<!--/.sidebar header-->
@php
    function menuHasActiveLink($items, $currentUrl) {
        foreach ($items as $item) {
            $link = !empty($item['link_route']) ? route($item['link_route']) : '#';
            if (str_contains($currentUrl, $link)) {
                return true;
            }

            if (!empty($item['children'])) {
                if (menuHasActiveLink($item['children'], $currentUrl)) {
                    return true;
                }
            }
        }
        return false;
    }


@endphp

<nav class="sidebar sidebar-bunker d-print-none">
    <div class="sidebar-header">
        <a href="/dashboard" class="sidebar-brand w-100">
            <img class="sidebar-logo sidebar_brand_icon w-100"
                 src="{{ Vite::image('logo.png') }}" alt="Logo">
            <img class="collapsed-logo" src="{{ Vite::image('logo.png') }}"
                 alt="Logo" style="display:none;">
        </a>
    </div>
    <!--/.sidebar header-->
    <div class="sidebar-body">
        <div class="bg-primary card rounded-0  border-0 mb-4" style="--bs-bg-opacity: .2;">
            <div class="card-body text-uppercase pt-4 text-primary fw-semibold">
                Manager Panel
            </div>
        </div>
{{--        <div class="search sidebar-form">--}}
{{--            <div class="search__inner sidebar-search">--}}
{{--                <input id="search" type="text" class="form-control search__text" placeholder="Menu Search..." autocomplete="off">--}}

{{--            </div>--}}
{{--        </div>--}}
        <nav class="sidebar-nav">
            <ul class="metismenu">
                @php
                    $currentUrl = url()->current();
                    $currentUser = auth()->user();
                    $currentEmployee = $currentUser->employee;
                    $currentEmployeeRegion = $currentEmployee->region;

                    $isAdmin = $currentUser->hasRole(['Super Admin', 'Super admin', 'Super user', 'Super User']);
                @endphp
                @foreach ( $menuItems as $item )
                    @php
                        $visibleChildren = collect($item['children'] ?? [])->filter(function ($child) {
                            return !isset($child['capability']) || auth()->user()->canAny($child['capability']);
                        });

                        $hasVisibleChildren = isset($item['children']) && $visibleChildren->isNotEmpty();
                        $showParent = $hasVisibleChildren || (!isset($item['children']) && (!isset($item['capability']) || auth()->user()->canAny($item['capability'])));

                        $parentLink = !empty($item['link_route']) ? route($item['link_route']) : '#';
                        $isActive = menuHasActiveLink([$item], $currentUrl) ? 'mm-active' : '';

                        $dashboard = isset($item['dashboard']) && $item['dashboard'] == 'manager';
                        $showForRegion = $isAdmin || empty($item['regions']) || in_array($currentEmployeeRegion->short_name, $item['regions']);
                    @endphp

                    @if ($showParent && $dashboard && $showForRegion)
                        <li class="{{ $isActive }}">
                            <a class="{{ isset($item['children']) ? 'has-arrow material-ripple' : '' }}" href="{{ $parentLink }}">
                                <i class="fa {{ $item['icon'] }}"></i>
                                <span>{{ $item['title'] }}</span>
                            </a>

                            @if ($hasVisibleChildren)
                                <ul class="nav-second-level">
                                    @foreach ($visibleChildren as $child)
                                        @php
                                            $childLink = !empty($child['link_route']) ? route($child['link_route']) : '#';
                                            $isChildActive = menuHasActiveLink([$child], $currentUrl) ? 'mm-active' : '';
                                            //$isChildActive = str_contains(url()->current(), $childLink) ? 'mm-active' : '';
                                            $hasIcon = isset( $child['icon']) ? 'has-icon' : '';

                                            $showForRegion = $isAdmin || empty($child['regions']) || in_array($currentEmployeeRegion->short_name, $child['regions']);

                                            if(!$showForRegion) continue;

                                            if ($currentEmployee && $currentEmployee->status != 2 && str_contains(strtolower($child['title']), 'onboarding')) {
                                                continue;
                                            }


                                        @endphp
                                        <li class="{{ $isChildActive }} {{ $hasIcon }}" name="{{ $currentEmployee->full_name }}">
                                            <a class="dropdown-item" href="{{ $childLink }}">
                                                @if( isset( $child['icon'] ) )
                                                    <i class="fa {{ $child['icon'] }}"></i>
                                                @else
                                                    <i class="fa fa-dot-circle"></i>
                                                @endif
                                                <span>{{ $child['title'] }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endif
                @endforeach
            </ul>

        </nav>
    </div>
    <!-- sidebar-body -->
</nav>
