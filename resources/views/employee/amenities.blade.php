<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Employee Amenities — Amaryllis Cove Resorts</title>

  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    rel="stylesheet"
  />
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
          <h1 class="fw-bold mb-1 emp-page-title text-dark">Amenities</h1>
          <p class="mb-0 text-secondary small">Add-ons guests can book during their stay.</p>
        </div>

        <button type="button" class="btn emp-btn-add rounded-3 px-4 py-2 fw-semibold text-white"
                data-bs-toggle="modal" data-bs-target="#addAmenityModal">
          + Add Amenity
        </button>
      </header>

      @if(session('status'))
        <div class="alert alert-success alert-dismissible fade show py-2 px-3 small mb-3" role="alert">
          {{ session('status') }}
          <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif
      @if($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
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
                      <button type="button" class="btn amenity-action-button amenity-edit-button"
                              aria-label="Edit amenity" data-bs-toggle="modal"
                              data-bs-target="#editAmenityModal"
                              data-update-url="{{ route('employee.amenities.update', $amenity) }}"
                              data-name="{{ $amenityName }}" data-description="{{ $amenityDesc }}"
                              data-price="{{ $amenityPrice }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                          <path d="M12 20h9"></path>
                          <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"></path>
                        </svg>
                        <span>Edit</span>
                      </button>

                      <button type="button" class="btn amenity-action-button amenity-delete-button"
                              aria-label="Delete amenity" data-bs-toggle="modal"
                              data-bs-target="#deleteAmenityModal"
                              data-delete-url="{{ route('employee.amenities.destroy', $amenityId) }}"
                              data-amenity-name="{{ $amenityName }}"
                              data-amenity-code="M-{{ str_pad((string) $amenityId, 2, '0', STR_PAD_LEFT) }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                          <path d="M3 6h18"></path>
                          <path d="M8 6V4h8v2"></path>
                          <path d="M19 6l-1 14H6L5 6"></path>
                          <path d="M10 11v5M14 11v5"></path>
                        </svg>
                        <span>Delete</span>
                      </button>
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

  <div class="modal fade" id="addAmenityModal" tabindex="-1"
       aria-labelledby="addAmenityModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered amenity-modal-dialog">
      <div class="modal-content amenity-modal-content">
        <form method="POST" action="{{ route('employee.amenities.store') }}">
          @csrf
          <input type="hidden" name="form_mode" value="add">
          <div class="modal-header amenity-modal-header">
            <h2 class="modal-title" id="addAmenityModalLabel">Add Amenity</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body amenity-modal-body">
            <x-modal-validation-errors />
            <div class="mb-4">
              <label class="form-label amenity-form-label" for="newAmenityName">Name *</label>
              <input id="newAmenityName" class="form-control amenity-form-control"
                     type="text" name="amenity_name" value="{{ old('amenity_name') }}"
                     placeholder="e.g. Isabella Valley" required>
            </div>
            <div class="mb-4">
              <label class="form-label amenity-form-label"
                     for="newAmenityDescription">Description (optional)</label>
              <textarea id="newAmenityDescription"
                        class="form-control amenity-form-control amenity-description"
                        name="description" rows="5"
                        placeholder="What is included, and any limits">{{ old('description') }}</textarea>
            </div>
            <div>
              <label class="form-label amenity-form-label"
                     for="newAmenityPrice">Price Per Use (₱) *</label>
              <input id="newAmenityPrice" class="form-control amenity-form-control"
                     type="number" name="price_per_use" value="{{ old('price_per_use') }}"
                     min="0" step="0.01" placeholder="00.0" required>
            </div>
          </div>
          <div class="modal-footer amenity-modal-footer">
            <button type="button" class="btn amenity-modal-cancel"
                    data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn amenity-modal-save">Save Amenity</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="modal fade" id="editAmenityModal" tabindex="-1"
       aria-labelledby="editAmenityModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered amenity-modal-dialog">
      <div class="modal-content amenity-modal-content">
        <form id="editAmenityForm" method="POST" action="{{ old('edit_url', '#') }}">
          @csrf
          @method('PATCH')
          <input type="hidden" name="form_mode" value="edit">
          <input id="editAmenityUrl" type="hidden" name="edit_url" value="{{ old('edit_url') }}">
          <div class="modal-header amenity-modal-header">
            <h2 class="modal-title" id="editAmenityModalLabel">Edit Amenity</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body amenity-modal-body">
            <x-modal-validation-errors />
            <div class="mb-4">
              <label class="form-label amenity-form-label"
                     for="editAmenityName">Name *</label>
              <input id="editAmenityName" class="form-control amenity-form-control"
                     type="text" name="amenity_name" value="{{ old('amenity_name') }}" required>
            </div>
            <div class="mb-4">
              <label class="form-label amenity-form-label"
                     for="editAmenityDescription">Description (optional)</label>
              <textarea id="editAmenityDescription"
                        class="form-control amenity-form-control amenity-description"
                        name="description" rows="5">{{ old('description') }}</textarea>
            </div>
            <div>
              <label class="form-label amenity-form-label"
                     for="editAmenityPrice">Price Per Use (₱) *</label>
              <input id="editAmenityPrice" class="form-control amenity-form-control"
                     type="number" name="price_per_use" value="{{ old('price_per_use') }}"
                     min="0" step="0.01" required>
            </div>
          </div>
          <div class="modal-footer amenity-modal-footer">
            <button type="button" class="btn amenity-modal-cancel"
                    data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn amenity-modal-save">Save Changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="modal fade" id="deleteAmenityModal" tabindex="-1"
       aria-labelledby="deleteAmenityModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered amenity-delete-dialog">
      <div class="modal-content amenity-delete-content">
        <form id="deleteAmenityForm" method="POST" action="">
          @csrf
          @method('DELETE')
          <div class="modal-body amenity-delete-body">
            <span class="amenity-delete-icon" aria-hidden="true"></span>
            <h2 class="amenity-delete-title" id="deleteAmenityModalLabel">Delete Amenity?</h2>
            <p class="amenity-delete-copy">
              <strong id="deleteAmenityName">This amenity</strong>
              (<span id="deleteAmenityCode">M-02</span>) will be permanently removed.
              It will also disappear from any package that includes it. This can't be undone.
            </p>
          </div>
          <div class="modal-footer amenity-delete-footer">
            <button type="button" class="btn amenity-modal-cancel"
                    data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn amenity-modal-delete">Delete Amenity</button>
          </div>
        </form>
      </div>
    </div>
  </div>


  <script>
      document.getElementById('editAmenityModal').addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget;
        if (!button) return;
        const form = document.getElementById('editAmenityForm');
        form.action = button.dataset.updateUrl;
        document.getElementById('editAmenityUrl').value = button.dataset.updateUrl;
        form.elements.amenity_name.value = button.dataset.name;
        form.elements.description.value = button.dataset.description;
        form.elements.price_per_use.value = button.dataset.price;
      });
      document.getElementById('deleteAmenityModal').addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget;
        if (!button) return;
        const form = document.getElementById('deleteAmenityForm');
        form.action = button.dataset.deleteUrl;
        document.getElementById('deleteAmenityName').textContent = button.dataset.amenityName;
        document.getElementById('deleteAmenityCode').textContent = button.dataset.amenityCode;
      });
      @if($errors->any() && old('form_mode') === 'edit')
        new bootstrap.Modal(document.getElementById('editAmenityModal')).show();
      @elseif($errors->any() && old('form_mode') === 'add')
        new bootstrap.Modal(document.getElementById('addAmenityModal')).show();
      @endif
  </script>
</body>
</html>