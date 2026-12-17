<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Employee Accommodations</title>

  <!-- Bootstrap Icons -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    rel="stylesheet"
  />
  <!-- Custom Styles -->
@vite(['resources/scss/app.scss', 'resources/css/app.css', 'resources/js/main.js'])
</head>
<body class="emp-body">
  <div class="admin-shell employee-shell d-flex flex-column flex-lg-row min-vh-100">

    <!-- ==========================================
         SIDEBAR
         ========================================== -->
    <x-employee.sidebar />

    <!-- ==========================================
         MAIN CONTENT
         ========================================== -->
    <main class="admin-main flex-grow-1 p-4 p-lg-5">

      <!-- TOP HEADER -->
      <header class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <button type="button" class="btn admin-menu-toggle employee-menu-toggle"
          id="employeeMenuToggle" aria-controls="employeeSidebar" aria-expanded="true"
          aria-label="Toggle employee navigation">
          <span class="admin-menu-icon" aria-hidden="true"><span></span><span></span><span></span></span>
        </button>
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
                      <button type="button" class="btn accommodation-action-button"
                              aria-label="Edit accommodation"
                              data-bs-toggle="modal" data-bs-target="#editAccommodationModal"
                              data-update-url="{{ route('employee.accommodations.update', $accommodation) }}"
                              data-name="{{ $accommodation->accommodation_name }}"
                              data-type="{{ $accommodation->accommodation_type }}"
                              data-capacity="{{ $accommodation->capacity }}"
                              data-price="{{ $accommodation->price_per_night }}"
                              data-status="{{ $accommodation->availability_status }}"
                              data-description="{{ $accommodation->description }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                          <path d="M12 20h9"></path>
                          <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"></path>
                        </svg>
                      </button>
                      <button type="button"
                              class="btn accommodation-action-button accommodation-delete-button"
                              aria-label="Delete accommodation" data-bs-toggle="modal"
                              data-bs-target="#deleteAccommodationModal"
                              data-delete-url="{{ route('employee.accommodations.destroy', $id) }}"
                              data-accommodation-name="{{ $accommodation->accommodation_name }}"
                              data-accommodation-code="A-{{ str_pad((string) $id, 2, '0', STR_PAD_LEFT) }}"
                              data-upcoming-reservations="{{ $accommodation->upcoming_reservations_count }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                          <path d="M3 6h18"></path>
                          <path d="M8 6V4h8v2"></path>
                          <path d="M19 6l-1 14H6L5 6"></path>
                          <path d="M10 11v5M14 11v5"></path>
                        </svg>
                      </button>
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

  <div class="modal fade" id="addAccommodationModal" tabindex="-1"
       aria-labelledby="addAccommodationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered accommodation-modal-dialog">
      <div class="modal-content accommodation-modal-content">
        <form method="POST" action="{{ route('employee.accommodations.store') }}">
          @csrf
          <input type="hidden" name="form_mode" value="add">
          <div class="modal-header accommodation-modal-header">
            <h2 class="modal-title" id="addAccommodationModalLabel">Add Accommodations</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body accommodation-modal-body">
            <div class="mb-4">
              <label class="form-label accommodation-form-label" for="newAccommodationName">Name *</label>
              <input id="newAccommodationName" class="form-control accommodation-form-control"
                     type="text" name="accommodation_name" value="{{ old('accommodation_name') }}"
                     placeholder="e.g. Isabella Valley" required>
            </div>
            <div class="row g-4 mb-4">
              <div class="col-12 col-md-6">
                <label class="form-label accommodation-form-label" for="newAccommodationType">Type *</label>
                <select id="newAccommodationType" class="form-select accommodation-form-control"
                        name="accommodation_type" required>
                  @foreach (['Room', 'Villa', 'Cottage'] as $type)
                    <option value="{{ $type }}" @selected(old('accommodation_type', 'Room') === $type)>
                      {{ $type }}
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label accommodation-form-label"
                       for="newAccommodationCapacity">Capacity *</label>
                <input id="newAccommodationCapacity" class="form-control accommodation-form-control"
                       type="number" name="capacity" value="{{ old('capacity') }}" min="1" max="100"
                       placeholder="e.g. 4" required>
              </div>
            </div>
            <div class="row g-4 mb-4">
              <div class="col-12 col-md-6">
                <label class="form-label accommodation-form-label"
                       for="newAccommodationPrice">Price Per Night (₱) *</label>
                <input id="newAccommodationPrice" class="form-control accommodation-form-control"
                       type="number" name="price_per_night" value="{{ old('price_per_night') }}"
                       min="0" step="0.01" placeholder="00.0" required>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label accommodation-form-label"
                       for="newAccommodationStatus">Status *</label>
                <select id="newAccommodationStatus" class="form-select accommodation-form-control"
                        name="availability_status" required>
                  @foreach (['Available', 'Pending', 'Unavailable'] as $status)
                    <option value="{{ $status }}"
                            @selected(old('availability_status', 'Available') === $status)>
                      {{ $status }}
                    </option>
                  @endforeach
                </select>
              </div>
            </div>
            <div>
              <label class="form-label accommodation-form-label"
                     for="newAccommodationDescription">Description (optional)</label>
              <textarea id="newAccommodationDescription"
                        class="form-control accommodation-form-control accommodation-description"
                        name="description" rows="5">{{ old('description') }}</textarea>
            </div>
          </div>
          <div class="modal-footer accommodation-modal-footer">
            <button type="button" class="btn accommodation-modal-cancel"
                    data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn accommodation-modal-save">Save Accommodation</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="modal fade" id="editAccommodationModal" tabindex="-1"
       aria-labelledby="editAccommodationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered accommodation-modal-dialog">
      <div class="modal-content accommodation-modal-content">
        <form id="editAccommodationForm" method="POST" action="{{ old('edit_url', '#') }}">
          @csrf
          @method('PATCH')
          <input type="hidden" name="form_mode" value="edit">
          <input id="editAccommodationUrl" type="hidden" name="edit_url" value="{{ old('edit_url') }}">
          <div class="modal-header accommodation-modal-header">
            <h2 class="modal-title" id="editAccommodationModalLabel">Edit Accommodation</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body accommodation-modal-body">
            <div class="mb-4">
              <label class="form-label accommodation-form-label"
                     for="editAccommodationName">Name *</label>
              <input id="editAccommodationName" class="form-control accommodation-form-control"
                     type="text" name="accommodation_name" value="{{ old('accommodation_name') }}"
                     required>
            </div>
            <div class="row g-4 mb-4">
              <div class="col-12 col-md-6">
                <label class="form-label accommodation-form-label"
                       for="editAccommodationType">Type *</label>
                <select id="editAccommodationType" class="form-select accommodation-form-control"
                        name="accommodation_type" required>
                  @foreach (['Room', 'Villa', 'Cottage'] as $type)
                    <option value="{{ $type }}" @selected(old('accommodation_type', 'Room') === $type)>
                      {{ $type }}
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label accommodation-form-label"
                       for="editAccommodationCapacity">Capacity *</label>
                <input id="editAccommodationCapacity" class="form-control accommodation-form-control"
                       type="number" name="capacity" value="{{ old('capacity') }}" min="1" max="100"
                       required>
              </div>
            </div>
            <div class="row g-4 mb-4">
              <div class="col-12 col-md-6">
                <label class="form-label accommodation-form-label"
                       for="editAccommodationPrice">Price Per Night (₱) *</label>
                <input id="editAccommodationPrice" class="form-control accommodation-form-control"
                       type="number" name="price_per_night" value="{{ old('price_per_night') }}"
                       min="0" step="0.01" required>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label accommodation-form-label"
                       for="editAccommodationStatus">Status *</label>
                <select id="editAccommodationStatus" class="form-select accommodation-form-control"
                        name="availability_status" required>
                  @foreach (['Available', 'Pending', 'Unavailable'] as $status)
                    <option value="{{ $status }}"
                            @selected(old('availability_status', 'Available') === $status)>
                      {{ $status }}
                    </option>
                  @endforeach
                </select>
              </div>
            </div>
            <div>
              <label class="form-label accommodation-form-label"
                     for="editAccommodationDescription">Description (optional)</label>
              <textarea id="editAccommodationDescription"
                        class="form-control accommodation-form-control accommodation-description"
                        name="description" rows="5">{{ old('description') }}</textarea>
            </div>
          </div>
          <div class="modal-footer accommodation-modal-footer">
            <button type="button" class="btn accommodation-modal-cancel"
                    data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn accommodation-modal-save">Save Changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="modal fade" id="deleteAccommodationModal" tabindex="-1"
       aria-labelledby="deleteAccommodationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered accommodation-delete-dialog">
      <div class="modal-content accommodation-delete-content">
        <form id="deleteAccommodationForm" method="POST" action="">
          @csrf
          @method('DELETE')
          <div class="modal-body accommodation-delete-body">
            <span class="accommodation-delete-icon" aria-hidden="true"></span>
            <h2 class="accommodation-delete-title" id="deleteAccommodationModalLabel">
              Delete Accommodation?
            </h2>
            <p class="accommodation-delete-copy">
              <strong id="deleteAccommodationName">This accommodation</strong>
              (<span id="deleteAccommodationCode">A-01</span>) will be permanently
              removed from the system. This can't be undone.
              <span id="deleteAccommodationReservationCopy">
                It has upcoming reservations that you should reassign first.
              </span>
            </p>
          </div>
          <div class="modal-footer accommodation-delete-footer">
            <button type="button" class="btn accommodation-modal-cancel"
                    data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn accommodation-modal-delete">
              Delete Accommodation
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Bootstrap 5 JS Bundle -->
  <script>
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
    document.getElementById('deleteAccommodationModal').addEventListener('show.bs.modal', event => {
      const button = event.relatedTarget;
      const form = document.getElementById('deleteAccommodationForm');
      form.action = button.dataset.deleteUrl;
      document.getElementById('deleteAccommodationName').textContent =
        button.dataset.accommodationName;
      document.getElementById('deleteAccommodationCode').textContent =
        button.dataset.accommodationCode;
      const reservationCount = Number(button.dataset.upcomingReservations);
      document.getElementById('deleteAccommodationReservationCopy').textContent =
        reservationCount > 0
          ? `It has ${reservationCount} upcoming reservation${reservationCount === 1 ? '' : 's'} that you should reassign first.`
          : 'It has no upcoming reservations.';
    });
    @if($errors->any() && old('form_mode') === 'edit')
      new bootstrap.Modal(document.getElementById('editAccommodationModal')).show();
    @elseif($errors->any())
      new bootstrap.Modal(document.getElementById('addAccommodationModal')).show();
    @endif
  </script>
</body>
</html>