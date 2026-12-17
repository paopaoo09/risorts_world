<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Employee Reservations — Amaryllis Cove Resorts</title>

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
      <header class="d-flex align-items-start justify-content-between gap-3 mb-4">
        <button type="button" class="btn admin-menu-toggle employee-menu-toggle"
          id="employeeMenuToggle" aria-controls="employeeSidebar" aria-expanded="true"
          aria-label="Toggle employee navigation">
          <span class="admin-menu-icon" aria-hidden="true"><span></span><span></span><span></span></span>
        </button>
        <div>
          <h1 class="fw-bold mb-1 emp-page-title text-dark">Reservations</h1>
          <p class="mb-0 text-secondary small">Review new requests from customers and accept or deny them.</p>
        </div>
        <button type="button" class="btn btn-primary text-nowrap" data-bs-toggle="modal"
                data-bs-target="#addReservationModal">
          + Add Reservation
        </button>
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
                      <button type="button" class="btn btn-sm btn-outline-primary"
                              aria-label="Edit reservation #{{ $resId }}"
                              data-bs-toggle="modal" data-bs-target="#editReservationModal"
                              data-update-url="{{ route('employee.reservations.update', $resId) }}"
                              data-customer-name="{{ $customerName }}"
                              data-customer-email="{{ $customerEmail }}"
                              data-accommodation-id="{{ $reservation->accommodation_id }}"
                              data-check-in="{{ \Illuminate\Support\Carbon::parse($reservation->check_in_date)->format('Y-m-d') }}"
                              data-check-out="{{ \Illuminate\Support\Carbon::parse($reservation->check_out_date)->format('Y-m-d') }}"
                              data-guests="{{ $reservation->guest_count }}"
                              data-status="{{ $rawStatus }}">
                        <i class="bi bi-pencil" aria-hidden="true"></i>
                        <span class="visually-hidden">Edit</span>
                      </button>
                      @if($rawStatus === 'Pending' && Route::has('employee.reservations.updateStatus'))
                        <form method="POST"
                              action="{{ route('employee.reservations.updateStatus', $resId) }}"
                              onsubmit="return confirm('Accept this reservation?');"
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
                              onsubmit="return confirm('Deny this reservation?');"
                              class="d-inline">
                          @csrf
                          @method('PATCH')
                          <input type="hidden" name="status" value="Denied" />
                          <button type="submit" class="btn emp-btn-deny d-inline-flex align-items-center gap-1">
                            <i class="bi bi-x"></i>
                            <span>Deny</span>
                          </button>
                        </form>
                      @elseif($rawStatus !== 'Pending')
                        <span class="text-secondary small">Reviewed</span>
                      @endif
                      <button type="button" class="btn btn-sm btn-outline-danger"
                              aria-label="Delete reservation #{{ $resId }}"
                              data-bs-toggle="modal" data-bs-target="#deleteReservationModal"
                              data-delete-url="{{ route('employee.reservations.destroy', $resId) }}"
                              data-reservation-id="{{ $resId }}"
                              data-customer-name="{{ $customerName }}"
                              data-check-in="{{ $checkIn }}"
                              data-check-out="{{ $checkOut }}">
                        <i class="bi bi-trash" aria-hidden="true"></i>
                        <span class="visually-hidden">Delete</span>
                      </button>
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

      <div class="modal fade" id="addReservationModal" tabindex="-1"
           aria-labelledby="addReservationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content">
            <form method="POST" action="{{ route('employee.reservations.store') }}">
              @csrf
              <input type="hidden" name="form_mode" value="add">
              <div class="modal-header">
                <h2 class="modal-title fs-5" id="addReservationModalLabel">Add Reservation</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <x-modal-validation-errors />
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label" for="reservationCustomerName">Customer Name *</label>
                    <input id="reservationCustomerName" class="form-control" type="text"
                           name="customer_name" value="{{ old('customer_name') }}" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="reservationCustomerEmail">Customer Email *</label>
                    <input id="reservationCustomerEmail" class="form-control" type="email"
                           name="customer_email" value="{{ old('customer_email') }}" required>
                  </div>
                  <div class="col-12">
                    <label class="form-label" for="reservationAccommodation">Accommodation *</label>
                    <select id="reservationAccommodation" class="form-select"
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
                  <div class="col-md-6">
                    <label class="form-label" for="reservationCheckIn">Check-in *</label>
                    <input id="reservationCheckIn" class="form-control" type="date"
                           name="check_in_date" value="{{ old('check_in_date') }}" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="reservationCheckOut">Check-out *</label>
                    <input id="reservationCheckOut" class="form-control" type="date"
                           name="check_out_date" value="{{ old('check_out_date') }}" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="reservationGuests">Guests *</label>
                    <input id="reservationGuests" class="form-control" type="number"
                           name="guest_count" value="{{ old('guest_count') }}" min="1" max="100" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="reservationStatus">Status *</label>
                    <select id="reservationStatus" class="form-select"
                            name="reservation_status" required>
                      @foreach (['Pending', 'Approved', 'Denied'] as $statusOption)
                        <option value="{{ $statusOption }}"
                                @selected(old('reservation_status', 'Pending') === $statusOption)>
                          {{ $statusOption }}
                        </option>
                      @endforeach
                    </select>
                  </div>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Reservation</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <div class="modal fade" id="editReservationModal" tabindex="-1"
          aria-labelledby="editReservationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered reservation-modal-dialog">
          <div class="modal-content reservation-modal-content">
            <form id="editReservationForm" method="POST" action="{{ old('edit_url', '#') }}">
              @csrf
              @method('PATCH')
              <input type="hidden" name="form_mode" value="edit">
              <input id="editReservationUrl" type="hidden" name="edit_url" value="{{ old('edit_url') }}">

              <div class="modal-header reservation-modal-header">
                <h2 class="modal-title" id="editReservationModalLabel">Edit Reservation</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>

              <div class="modal-body reservation-modal-body">
                <x-modal-validation-errors />
                <div class="row g-4 mb-4">
                  <div class="col-12 col-md-6">
                    <label class="form-label reservation-form-label" for="editReservationCustomerName">
                      Customer Name *
                    </label>
                    <input id="editReservationCustomerName"
                           class="form-control reservation-form-control" type="text"
                           name="customer_name" value="{{ old('customer_name') }}" required>
                  </div>
                  <div class="col-12 col-md-6">
                    <label class="form-label reservation-form-label" for="editReservationCustomerEmail">
                      Customer Email *
                    </label>
                    <input id="editReservationCustomerEmail"
                           class="form-control reservation-form-control" type="email"
                           name="customer_email" value="{{ old('customer_email') }}" required>
                  </div>
                </div>

                <div class="mb-4">
                  <label class="form-label reservation-form-label"
                         for="editReservationAccommodation">Accommodation *</label>
                  <select id="editReservationAccommodation"
                          class="form-select reservation-form-control"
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

                <div class="row g-4 mb-4">
                  <div class="col-12 col-md-6">
                    <label class="form-label reservation-form-label"
                           for="editReservationCheckIn">Check-in *</label>
                    <input id="editReservationCheckIn"
                           class="form-control reservation-form-control" type="date"
                           name="check_in_date" value="{{ old('check_in_date') }}" required>
                  </div>
                  <div class="col-12 col-md-6">
                    <label class="form-label reservation-form-label"
                           for="editReservationCheckOut">Check-out *</label>
                    <input id="editReservationCheckOut"
                           class="form-control reservation-form-control" type="date"
                           name="check_out_date" value="{{ old('check_out_date') }}" required>
                  </div>
                </div>

                <div class="row g-4">
                  <div class="col-12 col-md-6">
                    <label class="form-label reservation-form-label"
                           for="editReservationGuests">Guests *</label>
                    <input id="editReservationGuests"
                           class="form-control reservation-form-control" type="number"
                           name="guest_count" value="{{ old('guest_count') }}" min="1"
                           max="100" required>
                  </div>
                  <div class="col-12 col-md-6">
                    <label class="form-label reservation-form-label"
                           for="editReservationStatus">Status *</label>
                    <select id="editReservationStatus"
                            class="form-select reservation-form-control"
                            name="reservation_status" required>
                      @foreach (['Pending', 'Approved', 'Denied'] as $statusOption)
                        <option value="{{ $statusOption }}"
                                @selected(old('reservation_status', 'Pending') === $statusOption)>
                          {{ $statusOption }}
                        </option>
                      @endforeach
                    </select>
                  </div>
                </div>
              </div>

              <div class="modal-footer reservation-modal-footer">
                <button type="button" class="btn reservation-modal-cancel"
                        data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn reservation-modal-save">Save Changes</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <div class="modal fade" id="deleteReservationModal" tabindex="-1"
          aria-labelledby="deleteReservationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered reservation-delete-dialog">
          <div class="modal-content reservation-delete-content">
            <form id="deleteReservationForm" method="POST" action="">
              @csrf
              @method('DELETE')

              <div class="modal-body reservation-delete-body">
                <span class="reservation-delete-icon" aria-hidden="true"></span>
                <h2 class="reservation-delete-title" id="deleteReservationModalLabel">
                  Delete Reservation?
                </h2>
                <p class="reservation-delete-copy">
                  Reservation #<span id="deleteReservationId"></span> for
                  <strong id="deleteReservationCustomer"></strong>
                  (<span id="deleteReservationDates"></span>) will be permanently removed.
                  This can't be undone. To keep a record, deny it instead.
                </p>
              </div>

              <div class="modal-footer reservation-delete-footer">
                <button type="button" class="btn reservation-modal-cancel"
                        data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn reservation-modal-delete">Delete Reservation</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </main>
  </div>


  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const editModal = document.getElementById('editReservationModal');
      const editForm = document.getElementById('editReservationForm');
      const editUrl = document.getElementById('editReservationUrl');
      editModal.addEventListener('show.bs.modal', (event) => {
        const trigger = event.relatedTarget;
        if (!trigger) return;
        editForm.action = trigger.dataset.updateUrl;
        editUrl.value = trigger.dataset.updateUrl;
        document.getElementById('editReservationCustomerName').value = trigger.dataset.customerName;
        document.getElementById('editReservationCustomerEmail').value = trigger.dataset.customerEmail;
        document.getElementById('editReservationAccommodation').value = trigger.dataset.accommodationId;
        document.getElementById('editReservationCheckIn').value = trigger.dataset.checkIn;
        document.getElementById('editReservationCheckOut').value = trigger.dataset.checkOut;
        document.getElementById('editReservationGuests').value = trigger.dataset.guests;
        document.getElementById('editReservationStatus').value = trigger.dataset.status;
      });

      const deleteModal = document.getElementById('deleteReservationModal');
      const deleteForm = document.getElementById('deleteReservationForm');
      deleteModal.addEventListener('show.bs.modal', (event) => {
        const trigger = event.relatedTarget;
        if (!trigger) return;
        deleteForm.action = trigger.dataset.deleteUrl;
        document.getElementById('deleteReservationId').textContent = trigger.dataset.reservationId;
        document.getElementById('deleteReservationCustomer').textContent = trigger.dataset.customerName;
        document.getElementById('deleteReservationDates').textContent =
          `${trigger.dataset.checkIn}–${trigger.dataset.checkOut}`;
      });

      @if ($errors->any() && old('form_mode') === 'edit')
        bootstrap.Modal.getOrCreateInstance(editModal).show();
      @elseif ($errors->any() && old('form_mode') === 'add')
        bootstrap.Modal.getOrCreateInstance(document.getElementById('addReservationModal')).show();
      @endif
    });

  </script>
</body>
</html>