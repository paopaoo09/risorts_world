<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Employee Reservations — Amaryllis Cove Resorts</title>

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
      <div class="d-flex align-items-center justify-content-between mb-5 px-1">
        <a href="{{ Route::has('employee.dashboard') ? route('employee.dashboard') : '#' }}"
           class="d-flex align-items-center gap-2 text-decoration-none emp-logo-group">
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

      <div class="d-flex flex-column gap-2 emp-sidebar-menu">
        <a class="emp-nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2 text-decoration-none {{ request()->routeIs('employee.dashboard') ? 'active' : '' }}"
           href="{{ Route::has('employee.dashboard') ? route('employee.dashboard') : '#' }}">
          <i class="bi bi-house fs-6"></i>
          <span>Home</span>
        </a>

        <a class="emp-nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2 text-decoration-none {{ request()->routeIs('employee.accommodations.*') ? 'active' : '' }}"
           href="{{ Route::has('employee.accommodations.index') ? route('employee.accommodations.index') : '#' }}">
          <i class="bi bi-door-open fs-6"></i>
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

        <a class="emp-nav-link active d-flex align-items-center gap-3 rounded-3 px-3 py-2 text-decoration-none"
           href="{{ Route::has('employee.reservations.index') ? route('employee.reservations.index') : '#' }}">
          <i class="bi bi-calendar fs-6"></i>
          <span>Reservations</span>
        </a>
      </div>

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

      @php
        $currentStatus = $requestedStatus ?? ($status ?? 'Pending');
        $statusCounts = $counts ?? [
          'Pending' => 0,
          'Approved' => 0,
          'Declined' => 0,
          'All' => 0,
        ];
        $pendingCount = $statusCounts['Pending'] ?? 0;
        $items = $reservations ?? collect();
        $isPaginator = $items instanceof \Illuminate\Contracts\Pagination\Paginator;
      @endphp

      <!-- TOP HEADER -->
      <header class="mb-4">
        <h1 class="fw-bold mb-1 emp-page-title text-dark">Reservations</h1>
        <p class="mb-0 text-secondary small">Review new requests from customers and accept or deny them.</p>
      </header>

      @if(session('status'))
        <div class="alert alert-success alert-dismissible fade show py-2 px-3 small mb-3" role="alert">
          {{ session('status') }}
          <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <!-- WAITING BANNER -->
      <div class="emp-res-alert rounded-3 px-3 py-2 mb-4 d-flex align-items-center gap-2">
        <i class="bi bi-clock"></i>
        <span>
          <strong>{{ $pendingCount }}</strong>
          {{ \Illuminate\Support\Str::plural('reservation', $pendingCount) }}
          {{ $pendingCount === 1 ? 'is' : 'are' }} waiting for your review.
        </span>
      </div>

      <!-- RESERVATIONS TABLE CARD -->
      <section class="emp-reservations-card rounded-4 overflow-hidden">
        <!-- Slate Filter Pills + Search Header -->
        <div class="emp-reservations-header px-4 py-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
          <div class="d-flex flex-wrap align-items-center gap-2">
            @foreach(['Pending', 'Approved', 'Declined', 'All'] as $tab)
              <a href="{{ Route::has('employee.reservations.index') ? route('employee.reservations.index', array_filter(['status' => $tab, 'search' => request('search')])) : '#' }}"
                 class="emp-res-pill {{ $currentStatus === $tab ? 'active' : '' }}">
                {{ $tab }} ({{ $statusCounts[$tab] ?? 0 }})
              </a>
            @endforeach
          </div>

          <form method="GET"
                action="{{ Route::has('employee.reservations.index') ? route('employee.reservations.index') : url()->current() }}"
                class="emp-res-search">
            <input type="hidden" name="status" value="{{ $currentStatus }}" />
            <input
              type="search"
              name="search"
              value="{{ request('search') }}"
              class="form-control bg-white border-0 rounded-2 h-100"
              placeholder="Search"
              aria-label="Search reservations"
            />
          </form>
        </div>

        <!-- Table -->
        <div class="table-responsive">
          <table class="table align-middle mb-0 emp-reservations-table emp-res-table">
            <thead>
              <tr>
                <th scope="col" class="px-4 text-nowrap">ID</th>
                <th scope="col" class="px-3 text-nowrap">Customer</th>
                <th scope="col" class="px-3 text-nowrap">Room</th>
                <th scope="col" class="px-3 text-nowrap">Check-in</th>
                <th scope="col" class="px-3 text-nowrap">Check-out</th>
                <th scope="col" class="px-3 text-nowrap">Price</th>
                <th scope="col" class="px-3 text-nowrap">Status</th>
                <th scope="col" class="px-4 text-nowrap">Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($items as $reservation)
                @php
                  $resId = $reservation->reservation_id ?? $reservation->id;
                  $customerName = optional($reservation->user)->full_name
                    ?? optional($reservation->user)->name
                    ?? 'Guest';
                  $customerEmail = optional($reservation->user)->email ?? '';
                  $roomName = optional($reservation->accommodation)->accommodation_name
                    ?? optional($reservation->accommodation)->name
                    ?? '—';

                  $checkIn = $reservation->check_in_date
                    ? \Illuminate\Support\Carbon::parse($reservation->check_in_date)->format('M j')
                    : '—';
                  $checkOut = $reservation->check_out_date
                    ? \Illuminate\Support\Carbon::parse($reservation->check_out_date)->format('M j')
                    : '—';

                  $price = $reservation->total_price ?? 0;
                  $rawStatus = $reservation->reservation_status ?? 'Pending';
                  $displayStatus = $rawStatus === 'Denied' ? 'Declined' : $rawStatus;

                  $badgeClass = match ($rawStatus) {
                    'Approved' => 'emp-badge-approved',
                    'Denied', 'Declined', 'Cancelled' => 'emp-badge-cancelled',
                    default => 'emp-badge-pending',
                  };
                @endphp
                <tr>
                  <td class="fw-bold text-nowrap px-4">#{{ $resId }}</td>
                  <td class="px-3">
                    <div class="fw-semibold text-dark">{{ $customerName }}</div>
                    @if($customerEmail)
                      <div class="text-secondary small">{{ $customerEmail }}</div>
                    @endif
                  </td>
                  <td class="text-nowrap px-3">{{ $roomName }}</td>
                  <td class="text-nowrap px-3">{{ $checkIn }}</td>
                  <td class="text-nowrap px-3">{{ $checkOut }}</td>
                  <td class="text-nowrap px-3">&#8369;{{ number_format((float) $price, 0) }}</td>
                  <td class="text-nowrap px-3">
                    <span class="badge rounded-pill px-3 py-1 fw-semibold emp-status-badge {{ $badgeClass }}">
                      {{ $displayStatus }}
                    </span>
                  </td>
                  <td class="text-nowrap px-4">
                    <div class="d-inline-flex align-items-center gap-2">
                      @if(Route::has('employee.reservations.updateStatus'))
                        <form method="POST"
                              action="{{ route('employee.reservations.updateStatus', $resId) }}"
                              class="d-inline">
                          @csrf
                          @method('PATCH')
                          <input type="hidden" name="status" value="Approved" />
                          <button type="submit" class="btn emp-btn-accept d-inline-flex align-items-center gap-1">
                            <i class="bi bi-check"></i>
                            <span>Accept</span>
                          </button>
                        </form>

                        <form method="POST"
                              action="{{ route('employee.reservations.updateStatus', $resId) }}"
                              class="d-inline">
                          @csrf
                          @method('PATCH')
                          <input type="hidden" name="status" value="Denied" />
                          <button type="submit" class="btn emp-btn-deny d-inline-flex align-items-center gap-1">
                            <i class="bi bi-x"></i>
                            <span>Deny</span>
                          </button>
                        </form>
                      @else
                        <button type="button" class="btn emp-btn-accept d-inline-flex align-items-center gap-1">
                          <i class="bi bi-check"></i>
                          <span>Accept</span>
                        </button>
                        <button type="button" class="btn emp-btn-deny d-inline-flex align-items-center gap-1">
                          <i class="bi bi-x"></i>
                          <span>Deny</span>
                        </button>
                      @endif
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="8" class="text-center py-4 text-muted">
                    No reservations found.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- Pagination Footer -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 px-4 py-3 bg-white border-top">
          <small class="text-secondary">
            @if($isPaginator && $items->total() > 0)
              Showing {{ $items->firstItem() }}–{{ $items->lastItem() }} of {{ $items->total() }}
            @elseif(!$isPaginator && count($items) > 0)
              Showing 1–{{ count($items) }} of {{ count($items) }}
            @else
              Showing 0 of 0
            @endif
          </small>

          <div class="d-flex align-items-center gap-2">
            @if($isPaginator)
              @if($items->onFirstPage())
                <button type="button" class="btn emp-page-btn disabled" disabled>Previous</button>
              @else
                <a href="{{ $items->previousPageUrl() }}" class="btn emp-page-btn text-decoration-none">Previous</a>
              @endif

              @if($items->hasMorePages())
                <a href="{{ $items->nextPageUrl() }}" class="btn emp-page-btn fw-semibold text-dark text-decoration-none">Next</a>
              @else
                <button type="button" class="btn emp-page-btn disabled" disabled>Next</button>
              @endif
            @else
              <button type="button" class="btn emp-page-btn disabled" disabled>Previous</button>
              <button type="button" class="btn emp-page-btn fw-semibold text-dark" disabled>Next</button>
            @endif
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