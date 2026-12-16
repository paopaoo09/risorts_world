<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Employee Dashboard</title>

  <!-- Bootstrap 5 CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />
  <!-- Bootstrap Icons -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    rel="stylesheet"
  />
  <!-- Custom Styles -->
  @vite(['resources/css/app.css']) 
</head>
<body class="emp-body">
  <div class="d-flex flex-column flex-md-row min-vh-100">

    <!-- ==========================================
     SIDEBAR
     ========================================== -->
<aside id="sidebar" class="emp-sidebar d-flex flex-column px-3 py-4">
  <!-- Logo & Toggle -->
<div class="d-flex align-items-center justify-content-between mb-5 px-1">
  <a href="{{ route('employee.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none emp-logo-group">
    <img src="{{ asset('images/favicon-180.png') }}" alt="Amaryllis Flower Logo" class="emp-sidebar-icon" />
    <img src="{{ asset('images/amalogo.png') }}" alt="Amaryllis Cove Resorts" class="emp-sidebar-logo" />
  </a>
  <button
    id="sidebarToggle"
    class="btn btn-sm border-0 p-1 text-dark"
    type="button"
    aria-label="Toggle menu"
  >
    <i class="bi bi-list fs-4"></i>
  </button>
</div>

  <!-- Navigation Links -->
<div class="d-flex flex-column gap-2 emp-sidebar-menu">
  <a class="emp-nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2 text-decoration-none {{ request()->routeIs('employee.dashboard') ? 'active' : '' }}"
     href="{{ route('employee.dashboard') }}">
    <i class="bi bi-house fs-6"></i>
    <span>Home</span>
  </a>

  <a class="emp-nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2 text-decoration-none {{ request()->routeIs('employee.accommodations.*') ? 'active' : '' }}"
     href="{{ Route::has('employee.accommodations.index') ? route('employee.accommodations.index') : '#' }}">
    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" class="flex-shrink-0">
      <path d="M2 4a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v3.17c.58.28 1 .88 1 1.58V12a.5.5 0 0 1-1 0v-1H2v1a.5.5 0 0 1-1 0V8.75c0-.7.42-1.3 1-1.58V4zm1 0v3h4V5.5A1.5 1.5 0 0 0 5.5 4H3zm5 1.5V7h5V4h-2.5A1.5 1.5 0 0 0 8 5.5zM2 8.75V10h12V8.75a.75.75 0 0 0-.75-.75H2.75a.75.75 0 0 0-.75.75z"/>
    </svg>
    <span>Accommodations</span>
  </a>

  <a class="emp-nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2 text-decoration-none {{ request()->routeIs('employee.amenities.*') ? 'active' : '' }}"
     href="{{ Route::has('employee.amenities.index') ? route('employee.amenities.index') : '#' }}">
    <i class="bi bi-star fs-6"></i>
    <span>Amenities</span>
  </a>

  <a class="emp-nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2 text-decoration-none {{ request()->routeIs('employee.packages.*') ? 'active' : '' }}"
     href="{{ Route::has('employee.packages.index') ? route('employee.packages.index') : '#' }}">
    <i class="bi bi-briefcase fs-6"></i>
    <span>Packages</span>
  </a>

  <a class="emp-nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2 text-decoration-none {{ request()->routeIs('employee.reservations.*') ? 'active' : '' }}"
     href="{{ Route::has('employee.reservations.index') ? route('employee.reservations.index') : '#' }}">
    <i class="bi bi-calendar fs-6"></i>
    <span>Reservations</span>
  </a>
</div>

  <!-- Sign Out Button -->
  <div class="mt-auto pt-4">
    @if(Route::has('logout'))
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn emp-btn-signout w-100 d-flex align-items-center justify-content-center gap-2 rounded-3 py-2 fw-semibold">
          <i class="bi bi-box-arrow-right"></i>
          <span>Sign Out</span>
        </button>
      </form>
    @else
      <a href="#" class="btn emp-btn-signout w-100 d-flex align-items-center justify-content-center gap-2 rounded-3 py-2 fw-semibold">
        <i class="bi bi-box-arrow-right"></i>
        <span>Sign Out</span>
      </a>
    @endif
  </div>
</aside>

    <!-- ==========================================
         MAIN CONTENT
         ========================================== -->
    <main class="flex-grow-1 p-4 p-lg-5">

      <!-- TOP HEADER -->
      <header class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4">
        <div>
          <h1 class="fw-bold mb-1 emp-page-title">Dashboard</h1>
          <p class="mb-0 fs-6 text-dark">
            Welcome back,
            <span class="emp-text-maroon fst-italic fw-bold">{{ auth()->user()->name ?? 'Employee' }}</span>!
          </p>
        </div>

        <div class="d-flex align-items-center gap-2">
          <!-- Search Bar -->
          <form method="GET" action="{{ route('employee.dashboard') }}">
            @if(request('status'))
              <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <input
              type="search"
              name="search"
              value="{{ request('search') }}"
              class="form-control bg-white rounded-3 emp-search-input"
              placeholder="Search reservations, guests"
              aria-label="Search reservations, guests"
            />
          </form>

          <!-- Notification Bell -->
          <button
            type="button"
            class="btn bg-white border rounded-3 d-inline-flex align-items-center justify-content-center emp-icon-btn"
            aria-label="Notifications"
          >
            <i class="bi bi-bell"></i>
          </button>

          <!-- Profile Avatar -->
          <div
            class="rounded-circle text-white fw-bold d-inline-flex align-items-center justify-content-center flex-shrink-0 emp-avatar"
            title="{{ auth()->user()->name ?? 'Employee Profile' }}"
          >
            {{ strtoupper(substr(auth()->user()->name ?? 'E', 0, 1)) }}
          </div>
        </div>
      </header>

      <!-- KPI CARDS -->
      <section class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
          <div class="rounded-4 p-4 h-100 emp-kpi-slate">
            <p class="small fw-medium mb-2">Total rooms</p>
            <h2 class="fw-bold text-black mb-1 emp-kpi-value">{{ $totalRooms }}</h2>
            <p class="mb-0 emp-kpi-subtext">Across all accommodations</p>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
          <div class="rounded-4 p-4 h-100 emp-kpi-slate">
            <p class="small fw-medium mb-2">Reserved</p>
            <h2 class="fw-bold text-black mb-1 emp-kpi-value">{{ $reservedCount }}</h2>
            <p class="mb-0 emp-kpi-subtext">{{ $bookedPercent }}% of rooms booked</p>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
          <div class="rounded-4 p-4 h-100 emp-kpi-green">
            <p class="small fw-medium mb-2">Approved</p>
            <h2 class="fw-bold text-black mb-1 emp-kpi-value">{{ $approvedCount }}</h2>
            <p class="mb-0 emp-kpi-subtext">Confirmed stays</p>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
          <div class="rounded-4 p-4 h-100 emp-kpi-yellow">
            <p class="small fw-medium mb-2 emp-text-amber">Pending approval</p>
            <h2 class="fw-bold text-black mb-1 emp-kpi-value">{{ $pendingCount }}</h2>
            <p class="mb-0 emp-kpi-subtext emp-text-amber">Review now</p>
          </div>
        </div>
      </section>

      <!-- BOTTOM GRID: RECENT RESERVATIONS & RECENT LOGS -->
      <section class="row g-3">

        <!-- Recent Reservations -->
        <div class="col-12 col-xl-8">
          <div class="rounded-4 overflow-hidden h-100 d-flex flex-column emp-reservations-card">
            <!-- Card Header & Filter Pills -->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 px-3 py-3 emp-reservations-header">
              <h2 class="h6 fw-bold mb-0">Recent Reservations</h2>

              @php $activeStatus = strtolower(request('status', 'all')); @endphp
              <div class="d-flex align-items-center gap-2" role="group" aria-label="Reservation status filter">
                <a href="{{ route('employee.dashboard', array_filter(['search' => request('search')])) }}"
                   class="btn rounded-pill fw-semibold emp-filter-pill {{ $activeStatus === 'all' ? 'active' : '' }}">
                  All
                </a>
                <a href="{{ route('employee.dashboard', array_filter(['status' => 'pending', 'search' => request('search')])) }}"
                   class="btn rounded-pill fw-semibold emp-filter-pill {{ $activeStatus === 'pending' ? 'active' : '' }}">
                  Pending
                </a>
                <a href="{{ route('employee.dashboard', array_filter(['status' => 'approved', 'search' => request('search')])) }}"
                   class="btn rounded-pill fw-semibold emp-filter-pill {{ $activeStatus === 'approved' ? 'active' : '' }}">
                  Approved
                </a>
              </div>
            </div>

            <!-- Table -->
            <div class="table-responsive flex-grow-1">
              <table class="table align-middle mb-0 emp-reservations-table">
                <thead>
                  <tr>
                    <th scope="col" class="fw-bold text-dark text-nowrap py-3 px-3">ID</th>
                    <th scope="col" class="fw-bold text-dark text-nowrap py-3 px-3">User</th>
                    <th scope="col" class="fw-bold text-dark text-nowrap py-3 px-3">Date In</th>
                    <th scope="col" class="fw-bold text-dark text-nowrap py-3 px-3">Date Out</th>
                    <th scope="col" class="fw-bold text-dark text-nowrap py-3 px-3">Total</th>
                    <th scope="col" class="fw-bold text-dark text-nowrap py-3 px-3">Status</th>
                    <th scope="col" class="fw-bold text-dark text-nowrap py-3 px-3">Action</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($reservations as $reservation)
                    @php
                      $status = strtolower($reservation->reservation_status);
                      $badgeClass = match($status) {
                        'approved' => 'emp-badge-approved',
                        'cancelled' => 'emp-badge-cancelled',
                        default => 'emp-badge-pending',
                      };
                      $showUrl = Route::has('employee.reservations.show')
                        ? route('employee.reservations.show', $reservation->reservation_id)
                        : '#';
                    @endphp
                    <tr>
                      <td class="fw-bold text-nowrap py-3 px-3">#{{ $reservation->reservation_id }}</td>
                      <td class="text-nowrap py-3 px-3">{{ $reservation->user->name ?? 'Guest' }}</td>
                      <td class="text-nowrap py-3 px-3">{{ \Carbon\Carbon::parse($reservation->check_in_date)->format('M j') }}</td>
                      <td class="text-nowrap py-3 px-3">{{ \Carbon\Carbon::parse($reservation->check_out_date)->format('M j') }}</td>
                      <td class="text-nowrap py-3 px-3">&#8369;{{ number_format($reservation->total_price, 0) }}</td>
                      <td class="text-nowrap py-3 px-3">
                        <span class="d-inline-block rounded-pill fw-semibold px-2 py-1 emp-status-badge {{ $badgeClass }}">
                          {{ ucfirst($reservation->reservation_status) }}
                        </span>
                      </td>
                      <td class="text-nowrap py-3 px-3">
                        <a href="{{ $showUrl }}" class="text-dark fw-medium text-decoration-underline">
                          {{ $status === 'pending' ? 'Review' : 'View' }}
                        </a>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="7" class="text-center py-4 text-muted">
                        No reservations found.
                      </td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>

            <!-- Footer Link -->
            <div class="px-3 py-3">
              <a href="{{ Route::has('employee.reservations.index') ? route('employee.reservations.index') : '#' }}"
                 class="fw-bold text-decoration-underline emp-footer-link">
                View all reservations
              </a>
            </div>
          </div>
        </div>

        <!-- Recent Logs -->
        <div class="col-12 col-xl-4">
          <div class="rounded-4 h-100 d-flex flex-column p-4 emp-logs-card">
            <h2 class="h5 fw-semibold mb-3">Recent Logs</h2>

            <ul class="list-unstyled mb-4">
              @forelse($logs as $log)
                <li class="d-flex align-items-start gap-2 mb-3">
                  <span class="rounded-circle flex-shrink-0 mt-2 emp-log-dot"></span>
                  <div>
                    <p class="mb-0 fw-medium text-dark emp-log-title">
                      {{ $log->message ?? $log->description ?? $log->action ?? 'Activity recorded' }}
                    </p>
                    <small class="text-secondary emp-log-time">
                      {{ $log->created_at ? $log->created_at->diffForHumans() : '' }}
                    </small>
                  </div>
                </li>
              @empty
                <li class="text-muted small">No recent activity.</li>
              @endforelse
            </ul>

            <div class="mt-auto pt-2">
              <a href="{{ Route::has('employee.logs.index') ? route('employee.logs.index') : '#' }}"
                 class="fw-bold text-decoration-underline emp-footer-link">
                View all logs
              </a>
            </div>
          </div>
        </div>

      </section>
    </main>
  </div>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById('sidebarToggle').addEventListener('click', () => {
      document.getElementById('sidebar').classList.toggle('collapsed');
    });
  </script>
</body>
</html>