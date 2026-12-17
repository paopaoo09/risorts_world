<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Employee Accommodations</title>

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
      <header class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
          <h1 class="fw-bold mb-1 emp-page-title emp-text-maroon">Accommodations</h1>
          <p class="mb-0 text-secondary small">Manage rooms, rates and availability.</p>
        </div>

        <button type="button" class="btn emp-btn-add rounded-3 px-3 py-2 fw-semibold text-white"
                data-bs-toggle="modal" data-bs-target="#addAccommodationModal">
          + Add Accommodation
        </button>
      </header>

      @if(session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
      @endif
      @if($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
      @endif

      <!-- SUMMARY STAT CARDS (Matched to Dashboard Palette) -->
      <section class="row g-3 mb-4">
        <div class="col-12 col-md-4">
          <div class="emp-kpi-green rounded-3 px-3 py-3 d-flex align-items-center gap-3">
            <span class="rounded-circle flex-shrink-0 emp-stat-dot"></span>
            <div class="lh-sm">
              <div class="fw-bold fs-4 text-dark">{{ $availableCount }}</div>
              <small class="text-dark emp-stat-label fw-medium">Available</small>
            </div>
          </div>
        </div>

        <div class="col-12 col-md-4">
          <div class="emp-kpi-slate rounded-3 px-3 py-3 d-flex align-items-center gap-3">
            <span class="rounded-circle flex-shrink-0 emp-stat-dot"></span>
            <div class="lh-sm">
              <div class="fw-bold fs-4 text-white">{{ $occupiedCount }}</div>
              <small class="text-white-50 emp-stat-label fw-medium">Occupied</small>
            </div>
          </div>
        </div>

        <div class="col-12 col-md-4">
          <div class="emp-kpi-yellow rounded-3 px-3 py-3 d-flex align-items-center gap-3">
            <span class="rounded-circle flex-shrink-0 emp-stat-dot"></span>
            <div class="lh-sm">
              <div class="fw-bold fs-4 emp-text-amber">{{ $maintenanceCount }}</div>
              <small class="emp-text-amber emp-stat-label fw-medium">Maintenance</small>
            </div>
          </div>
        </div>
      </section>

      <!-- ACCOMMODATIONS TABLE SECTION -->
      <section class="emp-reservations-card rounded-4 overflow-hidden">
        <!-- Slate Header Bar (Search + Filter) -->
        <div class="emp-reservations-header px-3 py-3">
          <form method="GET" action="{{ route('employee.accommodations.index') }}"
                class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="flex-grow-1">
              <input
                type="search"
                name="search"
                value="{{ request('search') }}"
                class="form-control bg-white border-0 rounded-3 emp-acc-search"
                placeholder="Search accommodations..."
                aria-label="Search accommodations"
              />
            </div>

            <div class="d-flex align-items-center gap-2">
              <label for="statusFilter" class="small fw-semibold text-white text-nowrap mb-0">Filter:</label>
              <select
                id="statusFilter"
                name="status"
                class="form-select bg-white border-0 rounded-3 emp-acc-filter"
                onchange="this.form.submit()"
              >
                <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>All</option>
                <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Available</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="unavailable" {{ request('status') === 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                <option value="occupied" {{ request('status') === 'occupied' ? 'selected' : '' }}>Occupied</option>
                <option value="maintenance" {{ request('status') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
              </select>
            </div>
          </form>
        </div>

        <!-- Table -->
        <div class="table-responsive">
          <table class="table align-middle mb-0 emp-reservations-table">
            <thead>
              <tr>
                <th scope="col" class="fw-bold text-dark text-nowrap py-3 px-3">ID</th>
                <th scope="col" class="fw-bold text-dark text-nowrap py-3 px-3">Name</th>
                <th scope="col" class="fw-bold text-dark text-nowrap py-3 px-3">Capacity</th>
                <th scope="col" class="fw-bold text-dark text-nowrap py-3 px-3">Price/Night</th>
                <th scope="col" class="fw-bold text-dark text-nowrap py-3 px-3 text-center">Status</th>
                <th scope="col" class="fw-bold text-dark text-nowrap py-3 px-3 text-center">Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($accommodations as $accommodation)
                @php
                  $status = strtolower($accommodation->availability_status ?? 'available');
                  $badgeClass = match($status) {
                    'available' => 'emp-badge-approved',
                    'occupied', 'booked' => 'emp-acc-badge-blue',
                    default => 'emp-badge-pending',
                  };
                  $id = $accommodation->accommodation_id;
                @endphp
                <tr>
                  <td class="fw-bold text-nowrap py-3 px-3">#{{ $id }}</td>
                  <td class="text-nowrap py-3 px-3">{{ $accommodation->accommodation_name }}</td>
                  <td class="text-nowrap py-3 px-3">{{ $accommodation->capacity }} guests</td>
                  <td class="text-nowrap py-3 px-3">&#8369;{{ number_format($accommodation->price_per_night ?? 0, 0) }}</td>
                  <td class="text-nowrap py-3 px-3 text-center">
                    <span class="d-inline-block rounded-pill fw-semibold px-3 py-1 emp-status-badge {{ $badgeClass }}">
                      {{ ucfirst($status) }}
                    </span>
                  </td>
                  <td class="text-nowrap py-3 px-3 text-center">
                    <div class="d-inline-flex align-items-center gap-1">
                      <button type="button" class="btn btn-sm emp-action-btn" title="Edit"
                              aria-label="Edit accommodation"
                              data-bs-toggle="modal" data-bs-target="#editAccommodationModal"
                              data-update-url="{{ route('employee.accommodations.update', $accommodation) }}"
                              data-name="{{ $accommodation->accommodation_name }}"
                              data-type="{{ $accommodation->accommodation_type }}"
                              data-capacity="{{ $accommodation->capacity }}"
                              data-price="{{ $accommodation->price_per_night }}"
                              data-status="{{ $accommodation->availability_status }}"
                              data-description="{{ $accommodation->description }}">
                        <i class="bi bi-pencil-square text-dark"></i>
                      </button>
                      @if(Route::has('employee.accommodations.destroy'))
                        <form method="POST" action="{{ route('employee.accommodations.destroy', $id) }}"
                              onsubmit="return confirm('Delete this accommodation?');">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-sm emp-action-btn" title="Delete">
                            <i class="bi bi-trash text-danger"></i>
                          </button>
                        </form>
                      @else
                        <button type="button" class="btn btn-sm emp-action-btn" title="Delete">
                          <i class="bi bi-trash text-danger"></i>
                        </button>
                      @endif
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="text-center py-4 text-muted">
                    No accommodations found.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- Pagination Footer -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 px-3 py-3 border-top">
          <small class="text-secondary">
            @if($accommodations->total() > 0)
              Showing {{ $accommodations->firstItem() }}–{{ $accommodations->lastItem() }} of {{ $accommodations->total() }}
            @else
              Showing 0 of 0
            @endif
          </small>

          <div class="d-flex align-items-center gap-2">
            @if($accommodations->onFirstPage())
              <button type="button" class="btn emp-page-btn disabled" disabled>Previous</button>
            @else
              <a href="{{ $accommodations->previousPageUrl() }}" class="btn emp-page-btn">Previous</a>
            @endif

            @if($accommodations->hasMorePages())
              <a href="{{ $accommodations->nextPageUrl() }}" class="btn emp-page-btn fw-semibold text-dark">Next</a>
            @else
              <button type="button" class="btn emp-page-btn disabled" disabled>Next</button>
            @endif
          </div>
        </div>
      </section>

    </main>
  </div>

  <div class="modal fade" id="addAccommodationModal" tabindex="-1" aria-labelledby="addAccommodationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
      <form method="POST" action="{{ route('employee.accommodations.store') }}">
        @csrf
        <div class="modal-header"><h2 class="modal-title fs-5" id="addAccommodationModalLabel">Add Accommodation</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body">
          <label class="form-label" for="newAccommodationName">Name</label>
          <input id="newAccommodationName" class="form-control mb-3" name="accommodation_name" value="{{ old('accommodation_name') }}" required>
          <label class="form-label" for="newAccommodationType">Type</label>
          <select id="newAccommodationType" class="form-select mb-3" name="accommodation_type" required>@foreach(['Room', 'Villa', 'Cottage'] as $type)<option value="{{ $type }}" @selected(old('accommodation_type', 'Room') === $type)>{{ $type }}</option>@endforeach</select>
          <label class="form-label" for="newAccommodationCapacity">Capacity</label>
          <input id="newAccommodationCapacity" class="form-control mb-3" type="number" min="1" max="100" name="capacity" value="{{ old('capacity') }}" required>
          <label class="form-label" for="newAccommodationPrice">Price per night (₱)</label>
          <input id="newAccommodationPrice" class="form-control mb-3" type="number" min="0" step="0.01" name="price_per_night" value="{{ old('price_per_night') }}" required>
          <label class="form-label" for="newAccommodationStatus">Status</label>
          <select id="newAccommodationStatus" class="form-select mb-3" name="availability_status" required>@foreach(['Available', 'Pending', 'Unavailable'] as $status)<option value="{{ $status }}" @selected(old('availability_status', 'Available') === $status)>{{ $status }}</option>@endforeach</select>
          <label class="form-label" for="newAccommodationDescription">Description</label>
          <textarea id="newAccommodationDescription" class="form-control" name="description">{{ old('description') }}</textarea>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn emp-btn-add text-white">Save Accommodation</button></div>
      </form>
    </div></div>
  </div>
  <div class="modal fade" id="editAccommodationModal" tabindex="-1" aria-labelledby="editAccommodationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
      <form id="editAccommodationForm" method="POST" action="{{ old('edit_url', '#') }}">
        @csrf @method('PATCH')
        <input type="hidden" name="form_mode" value="edit"><input id="editAccommodationUrl" type="hidden" name="edit_url" value="{{ old('edit_url') }}">
        <div class="modal-header"><h2 class="modal-title fs-5" id="editAccommodationModalLabel">Edit Accommodation</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body">
          <label class="form-label" for="editAccommodationName">Name</label><input id="editAccommodationName" class="form-control mb-3" name="accommodation_name" value="{{ old('accommodation_name') }}" required>
          <label class="form-label" for="editAccommodationType">Type</label><select id="editAccommodationType" class="form-select mb-3" name="accommodation_type" required>@foreach(['Room', 'Villa', 'Cottage'] as $type)<option value="{{ $type }}" @selected(old('accommodation_type') === $type)>{{ $type }}</option>@endforeach</select>
          <label class="form-label" for="editAccommodationCapacity">Capacity</label><input id="editAccommodationCapacity" class="form-control mb-3" type="number" min="1" max="100" name="capacity" value="{{ old('capacity') }}" required>
          <label class="form-label" for="editAccommodationPrice">Price per night (₱)</label><input id="editAccommodationPrice" class="form-control mb-3" type="number" min="0" step="0.01" name="price_per_night" value="{{ old('price_per_night') }}" required>
          <label class="form-label" for="editAccommodationStatus">Status</label><select id="editAccommodationStatus" class="form-select mb-3" name="availability_status" required>@foreach(['Available', 'Pending', 'Unavailable'] as $status)<option value="{{ $status }}" @selected(old('availability_status') === $status)>{{ $status }}</option>@endforeach</select>
          <label class="form-label" for="editAccommodationDescription">Description</label><textarea id="editAccommodationDescription" class="form-control" name="description">{{ old('description') }}</textarea>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn emp-btn-add text-white">Save Changes</button></div>
      </form>
    </div></div>
  </div>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById('sidebarToggle').addEventListener('click', () => {
      document.getElementById('sidebar').classList.toggle('collapsed');
    });
    document.getElementById('editAccommodationModal').addEventListener('show.bs.modal', event => {
      const button = event.relatedTarget;
      if (!button) return;
      const form = document.getElementById('editAccommodationForm');
      form.action = button.dataset.updateUrl;
      document.getElementById('editAccommodationUrl').value = button.dataset.updateUrl;
      form.elements.accommodation_name.value = button.dataset.name;
      form.elements.accommodation_type.value = button.dataset.type;
      form.elements.capacity.value = button.dataset.capacity;
      form.elements.price_per_night.value = button.dataset.price;
      form.elements.availability_status.value = button.dataset.status;
      form.elements.description.value = button.dataset.description;
    });
    @if($errors->any() && old('form_mode') === 'edit')
      new bootstrap.Modal(document.getElementById('editAccommodationModal')).show();
    @elseif($errors->any())
      new bootstrap.Modal(document.getElementById('addAccommodationModal')).show();
    @endif
  </script>
</body>
</html>