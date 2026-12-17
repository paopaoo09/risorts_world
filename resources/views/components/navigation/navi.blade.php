
<header class="nav">
    <nav class="nav-inner" aria-label="Main navigation">

        <!-- Mobile Menu Toggle -->
        <button class="nav-toggle"
                aria-label="Toggle navigation"
                onclick="document.getElementById('nav-links').classList.toggle('open')">
            ☰
        </button>
        <ul class="nav-links" id="nav-links">
            <li>
                <a href="{{ url('/') }}"
                   class="{{ request()->is('/') ? 'active' : '' }}">
                    Home
                </a>
            </li>

            <li>
                <a href="{{ route('rooms.index') }}"
                   class="{{ request()->is('rooms*') ? 'active' : '' }}">
                    Rooms
                </a>
            </li>

            <li>
                <a href="{{ route('amenities.index') }}"
                   class="{{ request()->is('amenities*') ? 'active' : '' }}">
                    Amenities
                </a>
            </li>

            @if (! auth()->check() || auth()->user()->isCustomer())
                <li>
                    <a href="{{ route('customer.reservations.index') }}"
                       class="{{ request()->routeIs('customer.reservations.*') ? 'active' : '' }}">
                        Reservations
                    </a>
                </li>
            @endif
        </ul>

        <!-- Center Logo -->
        <a href="{{ url('/') }}" class="nav-logo">
            <img src="{{ asset('images/amalogo.png') }}"
                 alt="Amaryllis Cove Resorts">
        </a>

        <!-- Right Navigation -->
        <div class="nav-right">

            @auth
                <span>{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-logout" aria-label="Sign out" title="Sign out">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M10 17l5-5-5-5"></path>
                            <path d="M15 12H3"></path>
                            <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"></path>
                        </svg>
                    </button>
                </form>
            @else
                <a href="{{ url('/login') }}" class="nav-login">
                    Login
                </a>
            @endauth

            <a href="{{ auth()->check() ? route('profile.show') : url('/login') }}"
               class="nav-avatar"
               aria-label="Account">

                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8"/>
                </svg>

            </a>
        </div>

    </nav>
</header>
