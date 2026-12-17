@extends('layouts.admin')

@section('title', __('Reservations'))

@section('content')
    <div class="reservations-page-header d-flex align-items-start justify-content-between gap-3 mb-4">
        <x-admin.page-header title="Reservations"
            subtitle="Review new requests from customers and accept or deny them." />

        <button type="button" class="btn reservation-add-button" data-bs-toggle="modal"
            data-bs-target="#addReservationModal">
            + Add Reservation
        </button>
    </div>

    @if ($counts['Pending'] > 0)
        <div class="reservation-review-alert d-flex align-items-center gap-2 mb-4" role="status">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="9"></circle>
                <path d="M12 7v6M12 17h.01"></path>
            </svg>
            <span>{{ $counts['Pending'] }} reservation{{ $counts['Pending'] === 1 ? '' : 's' }}
                waiting for your review.</span>
        </div>
    @endif

    <section class="card admin-panel reservation-table-card">
        <div class="reservation-toolbar d-flex flex-wrap align-items-center gap-3">
            <div class="reservation-status-tabs d-flex flex-wrap gap-2" role="group"
                aria-label="Filter reservations">
                @foreach (['Pending', 'Approved', 'Denied', 'All'] as $filter)
                    @php
                        $isActive = $status === $filter;
                        $routeStatus = $filter;
                    @endphp
                    <a href="{{ route('admin.reservations.index', array_merge(request()->only('search'), ['status' => $routeStatus])) }}"
                        @class(['reservation-status-tab', 'active' => $isActive])>
                        {{ $filter }} ({{ $counts[$filter] }})
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('admin.reservations.index') }}"
                class="reservation-search-form ms-md-auto">
                <input type="hidden" name="status" value="{{ $status }}">
                <label class="visually-hidden" for="reservationSearch">Search reservations</label>
                <input id="reservationSearch" class="form-control reservation-search" type="search"
                    name="search" value="{{ request('search') }}" placeholder="Search">
            </form>
        </div>

        <div class="table-responsive">
            <table class="table reservation-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Room</th>
                        <th scope="col">Check-in</th>
                        <th scope="col">Check-out</th>
                        <th scope="col">Price</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservations as $reservation)
                        <tr>
                            <td>#{{ $reservation->reservation_id }}</td>
                            <td>
                                <div class="reservation-customer-name">{{ $reservation->user->full_name }}</div>
                                <small class="text-body-secondary">{{ $reservation->user->email }}</small>
                            </td>
                            <td>{{ $reservation->accommodation->accommodation_name }}</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($reservation->check_in_date)->format('M j') }}</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($reservation->check_out_date)->format('M j') }}</td>
                            <td>₱{{ number_format((float) $reservation->total_price, 2) }}</td>
                            <td>
                                <x-admin.status-badge :status="$reservation->reservation_status" />
                            </td>
                            <td>
                                <div class="d-flex justify-content-end gap-2">
                                    <button type="button"
                                        class="btn reservation-action-button reservation-edit-button"
                                        aria-label="Edit reservation" data-bs-toggle="modal"
                                        data-bs-target="#editReservationModal"
                                        data-update-url="{{ route('admin.reservations.update', $reservation) }}"
                                        data-customer-name="{{ $reservation->user->full_name }}"
                                        data-customer-email="{{ $reservation->user->email }}"
                                        data-accommodation-id="{{ $reservation->accommodation_id }}"
                                        data-check-in="{{ $reservation->check_in_date }}"
                                        data-check-out="{{ $reservation->check_out_date }}"
                                        data-guests="{{ $reservation->guest_count }}"
                                        data-status="{{ $reservation->reservation_status }}">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M12 20h9"></path>
                                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"></path>
                                        </svg>
                                        <span>Edit</span>
                                    </button>
                                    @if ($reservation->reservation_status === 'Pending')
                                        <form method="POST"
                                            action="{{ route('admin.reservations.update-status', $reservation) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="Approved">
                                            <button type="submit"
                                                class="btn reservation-action-button reservation-accept-button">
                                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="m5 12 4 4L19 6"></path>
                                                </svg>
                                                <span>Accept</span>
                                            </button>
                                        </form>
                                        <form method="POST"
                                            action="{{ route('admin.reservations.update-status', $reservation) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="Denied">
                                            <button type="submit"
                                                class="btn reservation-action-button reservation-deny-button">
                                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M6 6l12 12M18 6 6 18"></path>
                                                </svg>
                                                <span>Deny</span>
                                            </button>
                                        </form>
                                    @endif
                                    <button type="button"
                                        class="btn reservation-action-button reservation-delete-button"
                                        aria-label="Delete reservation" data-bs-toggle="modal"
                                        data-bs-target="#deleteReservationModal"
                                        data-delete-url="{{ route('admin.reservations.destroy', $reservation) }}"
                                        data-reservation-id="{{ $reservation->reservation_id }}"
                                        data-customer-name="{{ $reservation->user->full_name }}"
                                        data-check-in="{{ \Illuminate\Support\Carbon::parse($reservation->check_in_date)->format('M j') }}"
                                        data-check-out="{{ \Illuminate\Support\Carbon::parse($reservation->check_out_date)->format('M j') }}">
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
                            <td colspan="8" class="text-center text-body-secondary py-5">
                                No reservations match these filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="reservation-pagination d-flex flex-wrap justify-content-between align-items-center gap-3">
            <small class="text-body-secondary">
                @if ($reservations->total())
                    Showing {{ $reservations->firstItem() }}–{{ $reservations->lastItem() }}
                    of {{ $reservations->total() }}
                @else
                    Showing 0 of 0
                @endif
            </small>

            {{ $reservations->onEachSide(0)->links('pagination::bootstrap-5') }}
        </div>
    </section>

    <div class="modal fade" id="addReservationModal" tabindex="-1"
        aria-labelledby="addReservationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered reservation-modal-dialog">
            <div class="modal-content reservation-modal-content">
                <form method="POST" action="{{ route('admin.reservations.store') }}">
                    @csrf
                    <input type="hidden" name="form_mode" value="add">

                    <div class="modal-header reservation-modal-header">
                        <h2 class="modal-title" id="addReservationModalLabel">Add Reservation</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <div class="modal-body reservation-modal-body">
                        <div class="row g-4 mb-4">
                            <div class="col-12 col-md-6">
                                <label class="form-label reservation-form-label" for="reservationCustomerName">
                                    Customer Name *
                                </label>
                                <input id="reservationCustomerName"
                                    class="form-control reservation-form-control" type="text"
                                    name="customer_name" value="{{ old('customer_name') }}"
                                    placeholder="e.g. Isabella Valley" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label reservation-form-label" for="reservationCustomerEmail">
                                    Customer Email *
                                </label>
                                <input id="reservationCustomerEmail"
                                    class="form-control reservation-form-control" type="email"
                                    name="customer_email" value="{{ old('customer_email') }}"
                                    placeholder="name@gmail.com" required>
                            </div>
                        </div>

                        <x-modal-validation-errors />
                        <div class="mb-4">
                            <label class="form-label reservation-form-label" for="reservationAccommodation">
                                Accommodation *
                            </label>
                            <select id="reservationAccommodation"
                                class="form-select reservation-form-control" name="accommodation_id" required>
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
                                <label class="form-label reservation-form-label" for="reservationCheckIn">
                                    Check-in *
                                </label>
                                <input id="reservationCheckIn"
                                    class="form-control reservation-form-control" type="date"
                                    name="check_in_date" value="{{ old('check_in_date') }}" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label reservation-form-label" for="reservationCheckOut">
                                    Check-out *
                                </label>
                                <input id="reservationCheckOut"
                                    class="form-control reservation-form-control" type="date"
                                    name="check_out_date" value="{{ old('check_out_date') }}" required>
                            </div>
                        </div>

                        <div class="row g-4">
                            <div class="col-12 col-md-6">
                                <label class="form-label reservation-form-label" for="reservationGuests">
                                    Guests *
                                </label>
                                <input id="reservationGuests"
                                    class="form-control reservation-form-control" type="number"
                                    name="guest_count" value="{{ old('guest_count') }}" min="1" max="100"
                                    placeholder="e.g. 2" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label reservation-form-label" for="reservationStatus">
                                    Status *
                                </label>
                                <select id="reservationStatus"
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
                        <button type="submit" class="btn reservation-modal-save">
                            Save Reservation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editReservationModal" tabindex="-1"
        aria-labelledby="editReservationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered reservation-modal-dialog">
            <div class="modal-content reservation-modal-content">
                <form id="editReservationForm" method="POST"
                    action="{{ old('edit_url', '#') }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="form_mode" value="edit">
                    <input id="editReservationUrl" type="hidden" name="edit_url"
                        value="{{ old('edit_url') }}">

                    <div class="modal-header reservation-modal-header">
                        <h2 class="modal-title" id="editReservationModalLabel">Edit Reservation</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <div class="modal-body reservation-modal-body">
                        <div class="row g-4 mb-4">
                            <div class="col-12 col-md-6">
                                <label class="form-label reservation-form-label"
                                    for="editReservationCustomerName">Customer Name *</label>
                                <input id="editReservationCustomerName"
                                    class="form-control reservation-form-control" type="text"
                                    name="customer_name" value="{{ old('customer_name') }}" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label reservation-form-label"
                                    for="editReservationCustomerEmail">Customer Email *</label>
                                <input id="editReservationCustomerEmail"
                                    class="form-control reservation-form-control" type="email"
                                    name="customer_email" value="{{ old('customer_email') }}" required>
                            </div>
                        </div>

                        <x-modal-validation-errors />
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
                        <button type="submit" class="btn reservation-modal-save">
                            Save Changes
                        </button>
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
                            Reservation #<span id="deleteReservationId">1042</span> for
                            <strong id="deleteReservationCustomer">Maria Santos</strong>
                            (<span id="deleteReservationDates">Nov 8–11</span>) will be permanently removed.
                            This can't be undone. To keep a record, deny it instead.
                        </p>
                    </div>

                    <div class="modal-footer reservation-delete-footer">
                        <button type="button" class="btn reservation-modal-cancel"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn reservation-modal-delete">
                            Delete Reservation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const deleteModal = document.getElementById('deleteReservationModal');
                const deleteForm = document.getElementById('deleteReservationForm');
                const editModal = document.getElementById('editReservationModal');
                const editForm = document.getElementById('editReservationForm');
                const editUrl = document.getElementById('editReservationUrl');

                editModal?.addEventListener('show.bs.modal', (event) => {
                    const trigger = event.relatedTarget;
                    if (!trigger) return;
                    editForm.action = trigger.dataset.updateUrl;
                    editUrl.value = trigger.dataset.updateUrl;
                    document.getElementById('editReservationCustomerName').value =
                        trigger.dataset.customerName;
                    document.getElementById('editReservationCustomerEmail').value =
                        trigger.dataset.customerEmail;
                    document.getElementById('editReservationAccommodation').value =
                        trigger.dataset.accommodationId;
                    document.getElementById('editReservationCheckIn').value =
                        trigger.dataset.checkIn;
                    document.getElementById('editReservationCheckOut').value =
                        trigger.dataset.checkOut;
                    document.getElementById('editReservationGuests').value =
                        trigger.dataset.guests;
                    document.getElementById('editReservationStatus').value =
                        trigger.dataset.status;
                });

                deleteModal?.addEventListener('show.bs.modal', (event) => {
                    const trigger = event.relatedTarget;
                    if (!trigger) return;
                    deleteForm.action = trigger.dataset.deleteUrl;
                    document.getElementById('deleteReservationId').textContent =
                        trigger.dataset.reservationId;
                    document.getElementById('deleteReservationCustomer').textContent =
                        trigger.dataset.customerName;
                    document.getElementById('deleteReservationDates').textContent =
                        `${trigger.dataset.checkIn}–${trigger.dataset.checkOut}`;
                });

                @if ($errors->any() && old('form_mode') === 'edit')
                    window.bootstrap.Modal.getOrCreateInstance(editModal).show();
                @elseif ($errors->any() && old('form_mode') === 'add')
                    window.bootstrap.Modal.getOrCreateInstance(
                        document.getElementById('addReservationModal')
                    ).show();
                @endif
            });
        </script>
    @endpush
@endsection
