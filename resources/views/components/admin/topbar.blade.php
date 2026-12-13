<header class="admin-topbar d-flex align-items-center gap-2 gap-md-3 px-3 px-lg-4">
    <button type="button" class="btn admin-menu-toggle" id="adminMenuToggle"
        aria-controls="adminSidebar" aria-expanded="true" aria-label="Toggle admin navigation">
        <span class="admin-menu-icon" aria-hidden="true">
            <span></span>
            <span></span>
            <span></span>
        </span>
    </button>

    <form class="admin-search-form ms-auto" method="GET" action="{{ route('admin.dashboard') }}" role="search">
        <label class="visually-hidden" for="adminSearch">Search reservations or guests</label>
        <input id="adminSearch" class="form-control admin-search" type="search" name="search"
            value="{{ request('search') }}" placeholder="Search reservations, guests">
    </form>

    <button type="button" class="btn admin-notification-button" aria-label="Notifications">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
            <path d="M10 21h4"></path>
        </svg>
    </button>

    <div class="dropdown">
        <button class="btn btn-primary rounded-circle admin-avatar" type="button" data-bs-toggle="dropdown"
            aria-expanded="false" aria-label="Open account menu">
            {{ mb_strtoupper(mb_substr(auth()->user()->full_name, 0, 1)) }}
        </button>

        <ul class="dropdown-menu dropdown-menu-end">
            <li>
                <span class="dropdown-item-text">
                    {{ auth()->user()->full_name }}
                </span>
            </li>
            <li>
                <hr class="dropdown-divider">
            </li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="dropdown-item" type="submit">Sign out</button>
                </form>
            </li>
        </ul>
    </div>
</header>
