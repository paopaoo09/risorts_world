@extends('layouts.admin')

@section('title', __('Accommodations'))

@section('content')
    <div class="accommodations-page-header d-flex align-items-start justify-content-between gap-3 mb-4">
        <x-admin.page-header title="Accommodations" subtitle="Manage rooms, rates and availability." />

        <button type="button" class="btn accommodation-add-button" data-bs-toggle="modal"
            data-bs-target="#addAccommodationModal">
            + Add Accommodation
        </button>
    </div>

    <div class="row g-3 mb-4">
        @foreach ($stats as $stat)
            <div class="col-12 col-md-4">
                <div class="card accommodation-stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="accommodation-stat-dot" aria-hidden="true"></span>
                        <div>
                            <div class="accommodation-stat-value">{{ $stat['value'] }}</div>
                            <div class="accommodation-stat-label">{{ $stat['label'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <section class="card admin-panel accommodation-table-card">
        <form method="GET" action="{{ route('admin.accommodations.index') }}"
            class="accommodation-toolbar d-flex flex-wrap align-items-center gap-3">
            <label class="visually-hidden" for="accommodationSearch">Search accommodations</label>
            <input id="accommodationSearch" class="form-control accommodation-search" type="search"
                name="search" value="{{ request('search') }}" placeholder="Search">

            <label class="visually-hidden" for="accommodationStatusFilter">Filter accommodations</label>
            <div class="accommodation-filter d-flex align-items-center gap-2 ms-md-auto">
                <span>Filter All:</span>
                <select id="accommodationStatusFilter" class="form-select" name="status"
                    onchange="this.form.submit()">
                    <option value="">All</option>
                    @foreach (['Available', 'Pending', 'Unavailable'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table accommodation-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Capacity</th>
                        <th scope="col">Price/Night</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($accommodations as $accommodation)
                        <tr>
                            <td>#{{ $accommodation->accommodation_id }}</td>
                            <td>{{ $accommodation->accommodation_name }}</td>
                            <td>{{ $accommodation->capacity }} guests</td>
                            <td>₱{{ number_format((float) $accommodation->price_per_night, 2) }}</td>
                            <td>
                                <x-admin.status-badge :status="$accommodation->availability_status" />
                            </td>
                            <td>
                                <div class="d-flex justify-content-end gap-2">
                                    <button type="button" class="btn accommodation-action-button"
                                        aria-label="Edit accommodation" data-bs-toggle="modal"
                                        data-bs-target="#editAccommodationModal"
                                        data-update-url="{{ route('admin.accommodations.update', $accommodation) }}"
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
                                        data-delete-url="{{ route('admin.accommodations.destroy', $accommodation) }}"
                                        data-accommodation-name="{{ $accommodation->accommodation_name }}"
                                        data-accommodation-code="A-{{ str_pad((string) $accommodation->accommodation_id, 2, '0', STR_PAD_LEFT) }}"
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
                            <td colspan="6" class="text-center text-body-secondary py-5">
                                No accommodations match these filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="accommodation-pagination d-flex flex-wrap justify-content-between align-items-center gap-3">
            <small class="text-body-secondary">
                @if ($accommodations->total())
                    Showing {{ $accommodations->firstItem() }}–{{ $accommodations->lastItem() }}
                    of {{ $accommodations->total() }}
                @else
                    Showing 0 of 0
                @endif
            </small>

            {{ $accommodations->onEachSide(0)->links('pagination::bootstrap-5') }}
        </div>
    </section>

    <div class="modal fade" id="addAccommodationModal" tabindex="-1"
        aria-labelledby="addAccommodationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered accommodation-modal-dialog">
            <div class="modal-content accommodation-modal-content">
                <form method="POST" action="{{ route('admin.accommodations.store') }}">
                    @csrf
                    <input type="hidden" name="form_mode" value="add">

                    <div class="modal-header accommodation-modal-header">
                        <h2 class="modal-title" id="addAccommodationModalLabel">Add Accommodations</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <div class="modal-body accommodation-modal-body">
                        <x-modal-validation-errors />
                        <div class="mb-4">
                            <label class="form-label accommodation-form-label" for="accommodationName">
                                Name *
                            </label>
                            <input id="accommodationName" class="form-control accommodation-form-control"
                                type="text" name="accommodation_name" value="{{ old('accommodation_name') }}"
                                placeholder="e.g. Isabella Valley" required>
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-12 col-md-6">
                                <label class="form-label accommodation-form-label" for="accommodationType">
                                    Type *
                                </label>
                                <select id="accommodationType" class="form-select accommodation-form-control"
                                    name="accommodation_type" required>
                                    @foreach (['Room', 'Villa', 'Cottage'] as $type)
                                        <option value="{{ $type }}" @selected(old('accommodation_type', 'Room') === $type)>
                                            {{ $type }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label accommodation-form-label" for="accommodationCapacity">
                                    Capacity *
                                </label>
                                <input id="accommodationCapacity"
                                    class="form-control accommodation-form-control" type="number"
                                    name="capacity" value="{{ old('capacity') }}" min="1" max="100"
                                    placeholder="e.g. 4" required>
                            </div>
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-12 col-md-6">
                                <label class="form-label accommodation-form-label" for="accommodationPrice">
                                    Price Per Night (₱) *
                                </label>
                                <input id="accommodationPrice" class="form-control accommodation-form-control"
                                    type="number" name="price_per_night" value="{{ old('price_per_night') }}"
                                    min="0" step="0.01" placeholder="00.0" required>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label accommodation-form-label" for="accommodationStatus">
                                    Status *
                                </label>
                                <select id="accommodationStatus" class="form-select accommodation-form-control"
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
                            <label class="form-label accommodation-form-label" for="accommodationDescription">
                                Description (optional)
                            </label>
                            <textarea id="accommodationDescription"
                                class="form-control accommodation-form-control accommodation-description"
                                name="description" rows="5">{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <div class="modal-footer accommodation-modal-footer">
                        <button type="button" class="btn accommodation-modal-cancel"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn accommodation-modal-save">
                            Save Accommodation
                        </button>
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
                    <input id="editAccommodationUrl" type="hidden" name="edit_url"
                        value="{{ old('edit_url') }}">

                    <div class="modal-header accommodation-modal-header">
                        <h2 class="modal-title" id="editAccommodationModalLabel">Edit Accommodation</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <div class="modal-body accommodation-modal-body">
                        <x-modal-validation-errors />
                        <div class="mb-4">
                            <label class="form-label accommodation-form-label" for="editAccommodationName">
                                Name *
                            </label>
                            <input id="editAccommodationName"
                                class="form-control accommodation-form-control" type="text"
                                name="accommodation_name" value="{{ old('accommodation_name') }}" required>
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-12 col-md-6">
                                <label class="form-label accommodation-form-label" for="editAccommodationType">
                                    Type *
                                </label>
                                <select id="editAccommodationType"
                                    class="form-select accommodation-form-control"
                                    name="accommodation_type" required>
                                    @foreach (['Room', 'Villa', 'Cottage'] as $type)
                                        <option value="{{ $type }}"
                                            @selected(old('accommodation_type', 'Room') === $type)>
                                            {{ $type }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label accommodation-form-label"
                                    for="editAccommodationCapacity">Capacity *</label>
                                <input id="editAccommodationCapacity"
                                    class="form-control accommodation-form-control" type="number"
                                    name="capacity" value="{{ old('capacity') }}" min="1" max="100"
                                    required>
                            </div>
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-12 col-md-6">
                                <label class="form-label accommodation-form-label"
                                    for="editAccommodationPrice">Price Per Night (₱) *</label>
                                <input id="editAccommodationPrice"
                                    class="form-control accommodation-form-control" type="number"
                                    name="price_per_night" value="{{ old('price_per_night') }}"
                                    min="0" step="0.01" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label accommodation-form-label"
                                    for="editAccommodationStatus">Status *</label>
                                <select id="editAccommodationStatus"
                                    class="form-select accommodation-form-control"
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
                        <button type="submit" class="btn accommodation-modal-save">
                            Save Changes
                        </button>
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

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const deleteModal = document.getElementById('deleteAccommodationModal');
                const deleteForm = document.getElementById('deleteAccommodationForm');
                const deleteName = document.getElementById('deleteAccommodationName');
                const deleteCode = document.getElementById('deleteAccommodationCode');
                const reservationCopy = document.getElementById('deleteAccommodationReservationCopy');
                const editModal = document.getElementById('editAccommodationModal');
                const editForm = document.getElementById('editAccommodationForm');
                const editUrl = document.getElementById('editAccommodationUrl');

                editModal?.addEventListener('show.bs.modal', (event) => {
                    const trigger = event.relatedTarget;
                    if (!trigger) return;
                    editForm.action = trigger.dataset.updateUrl;
                    editUrl.value = trigger.dataset.updateUrl;
                    document.getElementById('editAccommodationName').value = trigger.dataset.name;
                    document.getElementById('editAccommodationType').value = trigger.dataset.type;
                    document.getElementById('editAccommodationCapacity').value = trigger.dataset.capacity;
                    document.getElementById('editAccommodationPrice').value = trigger.dataset.price;
                    document.getElementById('editAccommodationStatus').value = trigger.dataset.status;
                    document.getElementById('editAccommodationDescription').value =
                        trigger.dataset.description;
                });

                deleteModal?.addEventListener('show.bs.modal', (event) => {
                    const trigger = event.relatedTarget;
                    if (!trigger) return;
                    deleteForm.action = trigger.dataset.deleteUrl;
                    deleteName.textContent = trigger.dataset.accommodationName;
                    deleteCode.textContent = trigger.dataset.accommodationCode;

                    const reservationCount = Number(trigger.dataset.upcomingReservations);
                    reservationCopy.textContent = reservationCount > 0
                        ? `It has ${reservationCount} upcoming reservation${reservationCount === 1 ? '' : 's'} that you should reassign first.`
                        : 'It has no upcoming reservations.';
                });

                @if ($errors->any() && old('form_mode') === 'edit')
                    window.bootstrap.Modal.getOrCreateInstance(editModal).show();
                @elseif ($errors->any() && old('form_mode') === 'add')
                    window.bootstrap.Modal.getOrCreateInstance(
                        document.getElementById('addAccommodationModal')
                    ).show();
                @endif
            });
        </script>
    @endpush
@endsection