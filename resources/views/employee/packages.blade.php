<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Employee Packages — Amaryllis Cove Resorts</title>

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

        <a class="emp-nav-link active d-flex align-items-center gap-3 rounded-3 px-3 py-2 text-decoration-none"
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
                      <button type="button" class="btn emp-btn-edit d-inline-flex align-items-center gap-1"
                         data-bs-toggle="modal" data-bs-target="#editPackageModal"
                         data-update-url="{{ route('employee.packages.update', $package) }}"
                         data-name="{{ $pkgName }}" data-price="{{ $pkgPrice }}"
                         data-inclusions="{{ $package->inclusion_details }}">
                        <i class="bi bi-pencil-square"></i>
                        <span>Edit</span>
                      </button>

                      @if(Route::has('employee.packages.destroy'))
                        <form method="POST"
                              action="{{ route('employee.packages.destroy', $pkgId) }}"
                              onsubmit="return confirm('Delete this package?');"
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

  <div class="modal fade" id="addPackageModal" tabindex="-1" aria-labelledby="addPackageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
      <form method="POST" action="{{ route('employee.packages.store') }}">@csrf
        <div class="modal-header"><h2 class="modal-title fs-5" id="addPackageModalLabel">Add Package</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body">
          <label class="form-label" for="newPackageName">Package name</label><input id="newPackageName" class="form-control mb-3" name="package_name" value="{{ old('package_name') }}" required>
          <label class="form-label" for="newPackagePrice">Price (₱)</label><input id="newPackagePrice" class="form-control mb-3" type="number" min="0" step="0.01" name="price" value="{{ old('price') }}" required>
          <label class="form-label" for="newPackageAccommodation">Accommodation included</label>
          <select id="newPackageAccommodation" class="form-select mb-3" name="accommodation_id" required><option value="">Select accommodation</option>@foreach($accommodations as $accommodation)<option value="{{ $accommodation->accommodation_id }}" @selected((int) old('accommodation_id') === $accommodation->accommodation_id)>{{ $accommodation->accommodation_name }}</option>@endforeach</select>
          <fieldset><legend class="form-label">Amenities included</legend><div class="d-flex flex-wrap gap-3">@foreach($amenities as $amenity)<label class="form-check-label"><input class="form-check-input" type="checkbox" name="amenity_ids[]" value="{{ $amenity->amenity_id }}" @checked(in_array($amenity->amenity_id, old('amenity_ids', [])))> {{ $amenity->amenity_name }}</label>@endforeach</div></fieldset>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn emp-btn-add text-white">Save Package</button></div>
      </form>
    </div></div>
  </div>
  <div class="modal fade" id="editPackageModal" tabindex="-1" aria-labelledby="editPackageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
      <form id="editPackageForm" method="POST" action="{{ old('edit_url', '#') }}">@csrf @method('PATCH')
        <input type="hidden" name="form_mode" value="edit"><input id="editPackageUrl" type="hidden" name="edit_url" value="{{ old('edit_url') }}">
        <div class="modal-header"><h2 class="modal-title fs-5" id="editPackageModalLabel">Edit Package</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body">
          <label class="form-label" for="editPackageName">Package name</label><input id="editPackageName" class="form-control mb-3" name="package_name" value="{{ old('package_name') }}" required>
          <label class="form-label" for="editPackagePrice">Price (₱)</label><input id="editPackagePrice" class="form-control mb-3" type="number" min="0" step="0.01" name="price" value="{{ old('price') }}" required>
          <label class="form-label" for="editPackageAccommodation">Accommodation included</label>
          <select id="editPackageAccommodation" class="form-select mb-3" name="accommodation_id" required><option value="">Select accommodation</option>@foreach($accommodations as $accommodation)<option value="{{ $accommodation->accommodation_id }}">{{ $accommodation->accommodation_name }}</option>@endforeach</select>
          <fieldset><legend class="form-label">Amenities included</legend><div class="d-flex flex-wrap gap-3">@foreach($amenities as $amenity)<label class="form-check-label"><input class="form-check-input" type="checkbox" name="amenity_ids[]" value="{{ $amenity->amenity_id }}"> {{ $amenity->amenity_name }}</label>@endforeach</div></fieldset>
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
      @if($errors->any() && old('form_mode') === 'edit')
        new bootstrap.Modal(document.getElementById('editPackageModal')).show();
      @elseif($errors->any())
        new bootstrap.Modal(document.getElementById('addPackageModal')).show();
      @endif
  </script>
</body>
</html>