@php
    $navigation = [
        ['label' => 'Home', 'icon' => 'home', 'route' => 'employee.dashboard'],
        ['label' => 'Accommodations', 'icon' => 'accommodation', 'route' => 'employee.accommodations.index'],
        ['label' => 'Amenities', 'icon' => 'amenity', 'route' => 'employee.amenities.index'],
        ['label' => 'Packages', 'icon' => 'package', 'route' => 'employee.packages.index'],
        ['label' => 'Reservations', 'icon' => 'reservation', 'route' => 'employee.reservations.index'],
    ];
@endphp

<aside class="admin-sidebar emp-sidebar offcanvas-lg offcanvas-start" tabindex="-1"
    id="employeeSidebar" aria-labelledby="employeeSidebarLabel">
    <div class="offcanvas-header admin-sidebar-header">
        <a id="employeeSidebarLabel" class="admin-brand" href="{{ route('employee.dashboard') }}">
            <img src="{{ asset('images/amaryllis-logo.png') }}" alt="" class="admin-brand-logo">
            <img src="{{ asset('images/amaryllis-name.png') }}" alt="Amaryllis Cove"
                class="admin-brand-name">
        </a>

        <button type="button" class="btn admin-menu-toggle admin-sidebar-menu-toggle"
            id="employeeSidebarMenuToggle" aria-controls="employeeSidebar" aria-expanded="true"
            aria-label="Close employee navigation">
            <span class="admin-menu-icon" aria-hidden="true">
                <span></span>
                <span></span>
                <span></span>
            </span>
        </button>
    </div>

    <div class="offcanvas-body admin-sidebar-body d-flex flex-column">
        <nav class="nav admin-navigation flex-column gap-1" aria-label="Employee navigation">
            @foreach ($navigation as $item)
                @php
                    $routeExists = Route::has($item['route']);
                    $isActive = $routeExists && request()->routeIs($item['route']);
                @endphp

                <a href="{{ $routeExists ? route($item['route']) : '#' }}" @class([
                    'admin-nav-link',
                    'active' => $isActive,
                    'disabled' => ! $routeExists,
                ]) @if (! $routeExists) aria-disabled="true" @endif>
                    <x-admin.nav-icon :name="$item['icon']" />
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <form class="admin-sign-out mt-auto" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn admin-sign-out-button w-100">
                <x-admin.nav-icon name="sign-out" />
                <span>Sign Out</span>
            </button>
        </form>
    </div>
</aside>
