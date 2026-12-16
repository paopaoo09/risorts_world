<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Employee Amenities — Amaryllis Cove Resorts</title>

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

        <a class="emp-nav-link active d-flex align-items-center gap-3 rounded-3 px-3 py-2 text-decoration-none"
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
      <header class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
          <h1 class="fw-bold mb-1 emp-page-title text-dark">Amenities</h1>
          <p class="mb-0 text-secondary small">Add-ons guests can book during their stay.</p>
        </div>

        <a href="{{ Route::has('employee.amenities.create') ? route('employee.amenities.create') : '#' }}"
           class="btn emp-btn-add rounded-3 px-4 py-2 fw-semibold text-white text-decoration-none">
          + Add Amenity
        </a>
      </header>

      @if(session('status'))
        <div class="alert alert-success alert-dismissible fade show py-2 px-3 small mb-3" role="alert">
          {{ session('status') }}
          <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <!-- AMENITIES TABLE CARD -->
      <section class="emp-reservations-card rounded-4 overflow-hidden">
        <!-- Slate Search Header -->
        <div class="emp-reservations-header px-4 py-3">
          <form method="GET" action="{{ Route::has('employee.amenities.index') ? route('employee.amenities.index') : url()->current() }}">
            <input
              type="search"
              name="search"
              value="{{ request('search') }}"
              class="form-control bg-white border-0 rounded-2 emp-pkg-search"
              placeholder="Search"
              aria-label="Search amenities"
            />
          </form>
        </div>

        <!-- Table -->
        <div class="table-responsive">
          <table class="table align-middle mb-0 emp-reservations-table emp-pkg-table">
            <thead>
              <tr>
                <th scope="col" class="px-4 text-nowrap">ID</th>
                <th scope="col" class="px-3 text-nowrap">Name</th>
                <th scope="col" class="px-3 text-nowrap">Description</th>
                <th scope="col" class="px-3 text-nowrap">Price Per Use</th>
                <th scope="col" class="px-4 text-nowrap">Actions</th>
              </tr>
            </thead>
            <tbody>
              @php
                $items = $amenities ?? collect();
                $isPaginator = $items instanceof \Illuminate\Contracts\Pagination\Paginator;
              @endphp

              @forelse($items as $amenity)
                @php
                  $amenityId = $amenity->amenity_id ?? $amenity->id;
                  $amenityName = $amenity->amenity_name ?? $amenity->name ?? 'Amenity';
                  $amenityDesc = $amenity->description ?? '—';
                  $amenityPrice = $amenity->price_per_use ?? $amenity->price ?? 0;
                @endphp
                <tr>
                  <td class="fw-bold text-nowrap px-4">#{{ $amenityId }}</td>
                  <td class="fw-bold text-nowrap px-3">{{ $amenityName }}</td>
                  <td class="px-3 emp-amenity-desc">{{ $amenityDesc }}</td>
                  <td class="text-nowrap px-3">&#8369;{{ number_format((float) $amenityPrice, 0) }}</td>
                  <td class="text-nowrap px-4">
                    <div class="d-inline-flex align-items-center gap-2">
                      <a href="{{ Route::has('employee.amenities.edit') ? route('employee.amenities.edit', $amenityId) : '#' }}"
                         class="btn emp-btn-edit d-inline-flex align-items-center gap-1 text-decoration-none">
                        <i class="bi bi-pencil-square"></i>
                        <span>Edit</span>
                      </a>

                      @if(Route::has('employee.amenities.destroy'))
                        <form method="POST"
                              action="{{ route('employee.amenities.destroy', $amenityId) }}"
                              onsubmit="return confirm('Delete this amenity?');"
                              class="d-inline">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn emp-btn-delete d-inline-flex align-items-center gap-1">
                            <i class="bi bi-trash"></i>
                            <span>Delete</span>
                          </button>
                        </form>
                      @else
                        <button type="button" class="btn emp-btn-delete d-inline-flex align-items-center gap-1">
                          <i class="bi bi-trash"></i>
                          <span>Delete</span>
                        </button>
                      @endif
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center py-4 text-muted">
                    No amenities found.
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