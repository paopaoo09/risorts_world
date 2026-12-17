<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Employee Packages — Amaryllis Cove Resorts</title>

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
          <h1 class="fw-bold mb-1 emp-page-title text-dark">Packages</h1>
          <p class="mb-0 text-secondary small">Bundled stays and amenities offered to guests.</p>
        </div>

        <button type="button" class="btn emp-btn-add rounded-3 px-4 py-2 fw-semibold text-white"
                data-bs-toggle="modal" data-bs-target="#addPackageModal">
          + Add Package
        </button>
      </header>

      @if(session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
      @endif
      @if($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
      @endif

      <!-- PACKAGES TABLE CARD -->
      <section class="emp-reservations-card rounded-4 overflow-hidden">
        <!-- Slate Search Header -->
        <div class="emp-reservations-header px-4 py-3">
          <form method="GET" action="{{ Route::has('employee.packages.index') ? route('employee.packages.index') : url()->current() }}">
            <input
              type="search"
              name="search"
              value="{{ request('search') }}"
              class="form-control bg-white border-0 rounded-2 emp-pkg-search"
              placeholder="Search"
              aria-label="Search packages"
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
                <th scope="col" class="px-3 text-nowrap">Price</th>
                <th scope="col" class="px-3 text-nowrap">Inclusions</th>
                <th scope="col" class="px-4 text-nowrap">Actions</th>
              </tr>
            </thead>
            <tbody>
              @php
                $items = $packages ?? collect();
                $isPaginator = $items instanceof \Illuminate\Contracts\Pagination\Paginator;
              @endphp

              @forelse($items as $package)
                @php
                  $pkgId = $package->package_id ?? $package->id;
                  $pkgName = $package->package_name ?? $package->name ?? 'Package';
                  $pkgPrice = $package->price ?? $package->package_price ?? 0;

                  // Split newline-separated inclusion_details into individual pills
                  $inclusions = array_filter(
                    array_map('trim', preg_split('/\r\n|\r|\n/', $package->inclusion_details ?? ''))
                  );
                @endphp
                <tr>
                  <td class="fw-bold text-nowrap px-4">#{{ $pkgId }}</td>
                  <td class="fw-bold text-nowrap px-3">{{ $pkgName }}</td>
                  <td class="text-nowrap px-3">&#8369;{{ number_format((float) $pkgPrice, 0) }}</td>
                  <td class="px-3">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                      @forelse($inclusions as $inclusion)
                        <span class="emp-inclusion-pill">{{ $inclusion }}</span>
                      @empty
                        <span class="text-muted small">No inclusions listed</span>
                      @endforelse
                    </div>
                  </td>
                  <td class="text-nowrap px-4">
                    <div class="d-inline-flex align-items-center gap-2">
                      <button type="button" class="btn package-action-button package-edit-button"
                              aria-label="Edit package" data-bs-toggle="modal"
                              data-bs-target="#editPackageModal"
                              data-update-url="{{ route('employee.packages.update', $package) }}"
                              data-name="{{ $pkgName }}" data-price="{{ $pkgPrice }}"
                              data-inclusions="{{ $package->inclusion_details }}"
                              data-inclusion-details="{{ $package->inclusion_details }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                          <path d="M12 20h9"></path>
                          <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"></path>
                        </svg>
                        <span>Edit</span>
                      </button>

                      <button type="button" class="btn package-action-button package-delete-button"
                              aria-label="Delete package" data-bs-toggle="modal"
                              data-bs-target="#deletePackageModal"
                              data-delete-url="{{ route('employee.packages.destroy', $pkgId) }}"
                              data-package-name="{{ $pkgName }}"
                              data-package-code="P-{{ str_pad((string) $pkgId, 2, '0', STR_PAD_LEFT) }}">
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
                    No packages found.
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

  <div class="modal fade" id="addPackageModal" tabindex="-1"
       aria-labelledby="addPackageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered package-modal-dialog">
      <div class="modal-content package-modal-content">
        <form method="POST" action="{{ route('employee.packages.store') }}">
          @csrf
          <input type="hidden" name="form_mode" value="add">
          <div class="modal-header package-modal-header">
            <h2 class="modal-title" id="addPackageModalLabel">Add Package</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body package-modal-body">
            <x-modal-validation-errors />
            <div class="mb-4">
              <label class="form-label package-form-label" for="newPackageName">Package name *</label>
              <input id="newPackageName" class="form-control package-form-control"
                     type="text" name="package_name" value="{{ old('package_name') }}"
                     placeholder="e.g. Isabella Valley" required>
            </div>
            <div class="mb-4">
              <label class="form-label package-form-label" for="newPackagePrice">
                Price Per Use (₱) *
              </label>
              <input id="newPackagePrice" class="form-control package-form-control"
                     type="number" name="price" value="{{ old('price') }}" min="0"
                     step="0.01" placeholder="00.0" required>
            </div>
            <div class="mb-4">
              <label class="form-label package-form-label"
                     for="newPackageAccommodation">Accommodation included</label>
              <select id="newPackageAccommodation" class="form-select package-form-control"
                      name="accommodation_id" required>
                <option value="">Select accommodation</option>
                @foreach ($accommodations as $accommodation)
                  <option value="{{ $accommodation->accommodation_id }}"
                          @selected((int) old('accommodation_id') === $accommodation->accommodation_id)>
                    {{ $accommodation->accommodation_name }}
                  </option>
                @endforeach
              </select>
            </div>
            <fieldset>
              <legend class="form-label package-form-label">Amenities included</legend>
              <div class="package-amenity-grid">
                @foreach ($amenities as $amenity)
                  <label class="package-amenity-option">
                    <input type="checkbox" name="amenity_ids[]" value="{{ $amenity->amenity_id }}"
                           @checked(in_array($amenity->amenity_id, old('amenity_ids', [])))>
                    <span>{{ $amenity->amenity_name }}</span>
                  </label>
                @endforeach
              </div>
            </fieldset>
          </div>
          <div class="modal-footer package-modal-footer">
            <button type="button" class="btn package-modal-cancel"
                    data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn package-modal-save">Save Package</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="modal fade" id="editPackageModal" tabindex="-1"
       aria-labelledby="editPackageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered package-modal-dialog">
      <div class="modal-content package-modal-content">
        <form id="editPackageForm" method="POST" action="{{ old('edit_url', '#') }}">
          @csrf
          @method('PATCH')
          <input type="hidden" name="form_mode" value="edit">
          <input id="editPackageUrl" type="hidden" name="edit_url" value="{{ old('edit_url') }}">
          <div class="modal-header package-modal-header">
            <h2 class="modal-title" id="editPackageModalLabel">Edit Package</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body package-modal-body">
            <x-modal-validation-errors />
            <div class="mb-4">
              <label class="form-label package-form-label" for="editPackageName">Package name *</label>
              <input id="editPackageName" class="form-control package-form-control"
                     type="text" name="package_name" value="{{ old('package_name') }}" required>
            </div>
            <div class="mb-4">
              <label class="form-label package-form-label"
                     for="editPackagePrice">Price Per Use (₱) *</label>
              <input id="editPackagePrice" class="form-control package-form-control"
                     type="number" name="price" value="{{ old('price') }}" min="0"
                     step="0.01" required>
            </div>
            <div class="mb-4">
              <label class="form-label package-form-label"
                     for="editPackageAccommodation">Accommodation included</label>
              <select id="editPackageAccommodation" class="form-select package-form-control"
                      name="accommodation_id" required>
                <option value="">Select accommodation</option>
                @foreach ($accommodations as $accommodation)
                  <option value="{{ $accommodation->accommodation_id }}"
                          @selected((int) old('accommodation_id') === $accommodation->accommodation_id)>
                    {{ $accommodation->accommodation_name }}
                  </option>
                @endforeach
              </select>
            </div>
            <fieldset>
              <legend class="form-label package-form-label">Amenities included</legend>
              <div class="package-amenity-grid">
                @foreach ($amenities as $amenity)
                  <label class="package-amenity-option">
                    <input type="checkbox" name="amenity_ids[]" value="{{ $amenity->amenity_id }}"
                           @checked(in_array($amenity->amenity_id, old('amenity_ids', [])))>
                    <span>{{ $amenity->amenity_name }}</span>
                  </label>
                @endforeach
              </div>
            </fieldset>
          </div>
          <div class="modal-footer package-modal-footer">
            <button type="button" class="btn package-modal-cancel"
                    data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn package-modal-save">Save Changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="modal fade" id="deletePackageModal" tabindex="-1"
       aria-labelledby="deletePackageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered package-delete-dialog">
      <div class="modal-content package-delete-content">
        <form id="deletePackageForm" method="POST" action="">
          @csrf
          @method('DELETE')
          <div class="modal-body package-delete-body">
            <span class="package-delete-icon" aria-hidden="true"></span>
            <h2 class="package-delete-title" id="deletePackageModalLabel">Delete Package?</h2>
            <p class="package-delete-copy">
              <strong id="deletePackageName">This package</strong>
              (<span id="deletePackageCode">P-01</span>) will be permanently removed.
              Existing reservations are not affected. This can't be undone.
            </p>
          </div>
          <div class="modal-footer package-delete-footer">
            <button type="button" class="btn package-modal-cancel"
                    data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn package-modal-delete">Delete Package</button>
          </div>
        </form>
      </div>
    </div>
  </div>


  <script>
      document.getElementById('editPackageModal').addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget;
        if (!button) return;
        const form = document.getElementById('editPackageForm');
        form.action = button.dataset.updateUrl;
        document.getElementById('editPackageUrl').value = button.dataset.updateUrl;
        form.elements.package_name.value = button.dataset.name;
        form.elements.price.value = button.dataset.price;
        const inclusions = button.dataset.inclusions.split(/\r?\n/).map(value => value.trim()).filter(Boolean);
        const accommodation = Array.from(form.elements.accommodation_id.options).find(option => inclusions.includes(option.text.trim()));
        form.elements.accommodation_id.value = accommodation ? accommodation.value : '';
        form.querySelectorAll('input[name="amenity_ids[]"]').forEach(input => {
          input.checked = inclusions.includes(input.parentElement.textContent.trim());
        });
      });
      document.getElementById('deletePackageModal').addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget;
        if (!button) return;
        const form = document.getElementById('deletePackageForm');
        form.action = button.dataset.deleteUrl;
        document.getElementById('deletePackageName').textContent = button.dataset.packageName;
        document.getElementById('deletePackageCode').textContent = button.dataset.packageCode;
      });
      @if($errors->any() && old('form_mode') === 'edit')
        new bootstrap.Modal(document.getElementById('editPackageModal')).show();
      @elseif($errors->any() && old('form_mode') === 'add')
        new bootstrap.Modal(document.getElementById('addPackageModal')).show();
      @endif
  </script>
</body>
</html>