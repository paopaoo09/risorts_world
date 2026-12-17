@extends('layouts.admin')

@section('title', __('Packages'))

@section('content')
    <div class="packages-page-header d-flex align-items-start justify-content-between gap-3 mb-4">
        <x-admin.page-header title="Packages"
            subtitle="Bundled stays and amenities offered to guests." />

        <button type="button" class="btn package-add-button" data-bs-toggle="modal"
            data-bs-target="#addPackageModal">
            + Add Package
        </button>
    </div>

    <section class="card admin-panel package-table-card">
        <form method="GET" action="{{ route('admin.packages.index') }}"
            class="package-toolbar">
            <label class="visually-hidden" for="packageSearch">Search packages</label>
            <input id="packageSearch" class="form-control package-search" type="search"
                name="search" value="{{ request('search') }}" placeholder="Search">
        </form>

        <div class="table-responsive">
            <table class="table package-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Price</th>
                        <th scope="col">Inclusions</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($packages as $package)
                        <tr>
                            <td>#{{ $package->package_id }}</td>
                            <td>{{ $package->package_name }}</td>
                            <td>₱{{ number_format((float) $package->price, 2) }}</td>
                            <td>
                                @php
                                    $inclusions = preg_split('/[\r\n,]+/', (string) $package->inclusion_details);
                                @endphp
                                <div class="package-inclusions">
                                    @foreach (array_filter($inclusions) as $inclusion)
                                        <span class="package-inclusion-badge">
                                            {{ trim($inclusion) }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                <div class="d-flex justify-content-end gap-2">
                                    <button type="button"
                                        class="btn package-action-button package-edit-button"
                                        aria-label="Edit package" data-bs-toggle="modal"
                                        data-bs-target="#editPackageModal"
                                        data-update-url="{{ route('admin.packages.update', $package) }}"
                                        data-name="{{ $package->package_name }}"
                                        data-price="{{ $package->price }}"
                                        data-inclusion-details="{{ $package->inclusion_details }}">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M12 20h9"></path>
                                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"></path>
                                        </svg>
                                        <span>Edit</span>
                                    </button>
                                    <button type="button"
                                        class="btn package-action-button package-delete-button"
                                        aria-label="Delete package" data-bs-toggle="modal"
                                        data-bs-target="#deletePackageModal"
                                        data-delete-url="{{ route('admin.packages.destroy', $package) }}"
                                        data-package-name="{{ $package->package_name }}"
                                        data-package-code="P-{{ str_pad((string) $package->package_id, 2, '0', STR_PAD_LEFT) }}">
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
                            <td colspan="5" class="text-center text-body-secondary py-5">
                                No packages match this search.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="package-pagination d-flex flex-wrap justify-content-between align-items-center gap-3">
            <small class="text-body-secondary">
                @if ($packages->total())
                    Showing {{ $packages->firstItem() }}–{{ $packages->lastItem() }}
                    of {{ $packages->total() }}
                @else
                    Showing 0 of 0
                @endif
            </small>

            {{ $packages->onEachSide(0)->links('pagination::bootstrap-5') }}
        </div>
    </section>

    <div class="modal fade" id="addPackageModal" tabindex="-1"
        aria-labelledby="addPackageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered package-modal-dialog">
            <div class="modal-content package-modal-content">
                <form method="POST" action="{{ route('admin.packages.store') }}">
                    @csrf
                    <input type="hidden" name="form_mode" value="add">

                    <div class="modal-header package-modal-header">
                        <h2 class="modal-title" id="addPackageModalLabel">Add Package</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <div class="modal-body package-modal-body">
                        <x-modal-validation-errors />
                        <div class="mb-4">
                            <label class="form-label package-form-label" for="packageName">
                                Package name *
                            </label>
                            <input id="packageName" class="form-control package-form-control"
                                type="text" name="package_name" value="{{ old('package_name') }}"
                                placeholder="e.g. Isabella Valley" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label package-form-label" for="packagePrice">
                                Price Per Use (₱) *
                            </label>
                            <input id="packagePrice" class="form-control package-form-control"
                                type="number" name="price" value="{{ old('price') }}"
                                min="0" step="0.01" placeholder="00.0" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label package-form-label" for="packageAccommodation">
                                Accommodation included
                            </label>
                            <select id="packageAccommodation"
                                class="form-select package-form-control" name="accommodation_id" required>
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
                                        <input type="checkbox" name="amenity_ids[]"
                                            value="{{ $amenity->amenity_id }}"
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
                        <button type="submit" class="btn package-modal-save">
                            Save Package
                        </button>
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
                    <input id="editPackageUrl" type="hidden" name="edit_url"
                        value="{{ old('edit_url') }}">

                    <div class="modal-header package-modal-header">
                        <h2 class="modal-title" id="editPackageModalLabel">Edit Package</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <div class="modal-body package-modal-body">
                        <x-modal-validation-errors />
                        <div class="mb-4">
                            <label class="form-label package-form-label" for="editPackageName">
                                Package name *
                            </label>
                            <input id="editPackageName" class="form-control package-form-control"
                                type="text" name="package_name"
                                value="{{ old('package_name') }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label package-form-label" for="editPackagePrice">
                                Price Per Use (₱) *
                            </label>
                            <input id="editPackagePrice" class="form-control package-form-control"
                                type="number" name="price" value="{{ old('price') }}"
                                min="0" step="0.01" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label package-form-label"
                                for="editPackageAccommodation">Accommodation included</label>
                            <select id="editPackageAccommodation"
                                class="form-select package-form-control"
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
                                        <input type="checkbox" name="amenity_ids[]"
                                            value="{{ $amenity->amenity_id }}"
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
                        <button type="submit" class="btn package-modal-save">
                            Save Changes
                        </button>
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
                        <h2 class="package-delete-title" id="deletePackageModalLabel">
                            Delete Package?
                        </h2>
                        <p class="package-delete-copy">
                            <strong id="deletePackageName">This package</strong>
                            (<span id="deletePackageCode">P-01</span>) will be permanently removed.
                            Existing reservations are not affected. This can't be undone.
                        </p>
                    </div>

                    <div class="modal-footer package-delete-footer">
                        <button type="button" class="btn package-modal-cancel"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn package-modal-delete">
                            Delete Package
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const deleteModal = document.getElementById('deletePackageModal');
                const deleteForm = document.getElementById('deletePackageForm');
                const deleteName = document.getElementById('deletePackageName');
                const deleteCode = document.getElementById('deletePackageCode');
                const editModal = document.getElementById('editPackageModal');
                const editForm = document.getElementById('editPackageForm');
                const editUrl = document.getElementById('editPackageUrl');

                editModal?.addEventListener('show.bs.modal', (event) => {
                    const trigger = event.relatedTarget;
                    if (!trigger) return;
                    editForm.action = trigger.dataset.updateUrl;
                    editUrl.value = trigger.dataset.updateUrl;
                    document.getElementById('editPackageName').value = trigger.dataset.name;
                    document.getElementById('editPackagePrice').value = trigger.dataset.price;

                    const inclusionItems = (trigger.dataset.inclusionDetails || '')
                        .split(/[\r\n,]+/)
                        .map((item) => item.trim())
                        .filter(Boolean);
                    const accommodationSelect =
                        document.getElementById('editPackageAccommodation');
                    const accommodationOption = [...accommodationSelect.options].find(
                        (option) => inclusionItems.includes(option.textContent.trim())
                    );
                    accommodationSelect.value = accommodationOption?.value || '';

                    editModal.querySelectorAll('input[name="amenity_ids[]"]').forEach((checkbox) => {
                        const amenityName = checkbox.closest('label').textContent.trim();
                        checkbox.checked = inclusionItems.includes(amenityName);
                    });
                });

                deleteModal?.addEventListener('show.bs.modal', (event) => {
                    const trigger = event.relatedTarget;
                    if (!trigger) return;
                    deleteForm.action = trigger.dataset.deleteUrl;
                    deleteName.textContent = trigger.dataset.packageName;
                    deleteCode.textContent = trigger.dataset.packageCode;
                });

                @if ($errors->any() && old('form_mode') === 'edit')
                    window.bootstrap.Modal.getOrCreateInstance(editModal).show();
                @elseif ($errors->any() && old('form_mode') === 'add')
                    window.bootstrap.Modal.getOrCreateInstance(
                        document.getElementById('addPackageModal')
                    ).show();
                @endif
            });
        </script>
    @endpush
@endsection