@extends('layouts.admin')

@section('title', __('Amenities'))

@section('content')
    <div class="amenities-page-header d-flex align-items-start justify-content-between gap-3 mb-4">
        <x-admin.page-header title="Amenities"
            subtitle="Add-ons guests can book during their stay." />

        <button type="button" class="btn amenity-add-button" data-bs-toggle="modal"
            data-bs-target="#addAmenityModal">
            + Add Amenity
        </button>
    </div>

    <section class="card admin-panel amenity-table-card">
        <form method="GET" action="{{ route('admin.amenities.index') }}"
            class="amenity-toolbar">
            <label class="visually-hidden" for="amenitySearch">Search amenities</label>
            <input id="amenitySearch" class="form-control amenity-search" type="search"
                name="search" value="{{ request('search') }}" placeholder="Search">
        </form>

        <div class="table-responsive">
            <table class="table amenity-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Description</th>
                        <th scope="col">Price Per Use</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($amenities as $amenity)
                        <tr>
                            <td>#{{ $amenity->amenity_id }}</td>
                            <td>{{ $amenity->amenity_name }}</td>
                            <td>{{ $amenity->description ?: '—' }}</td>
                            <td>
                                @if ($amenity->price_per_use !== null)
                                    ₱{{ number_format((float) $amenity->price_per_use, 2) }}
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-end gap-2">
                                    <button type="button"
                                        class="btn amenity-action-button amenity-edit-button"
                                        aria-label="Edit amenity" data-bs-toggle="modal"
                                        data-bs-target="#editAmenityModal"
                                        data-update-url="{{ route('admin.amenities.update', $amenity) }}"
                                        data-name="{{ $amenity->amenity_name }}"
                                        data-description="{{ $amenity->description }}"
                                        data-price="{{ $amenity->price_per_use }}">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M12 20h9"></path>
                                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"></path>
                                        </svg>
                                        <span>Edit</span>
                                    </button>
                                    <button type="button"
                                        class="btn amenity-action-button amenity-delete-button"
                                        aria-label="Delete amenity" data-bs-toggle="modal"
                                        data-bs-target="#deleteAmenityModal"
                                        data-delete-url="{{ route('admin.amenities.destroy', $amenity) }}"
                                        data-amenity-name="{{ $amenity->amenity_name }}"
                                        data-amenity-code="M-{{ str_pad((string) $amenity->amenity_id, 2, '0', STR_PAD_LEFT) }}">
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
                                No amenities match this search.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="amenity-pagination d-flex flex-wrap justify-content-between align-items-center gap-3">
            <small class="text-body-secondary">
                @if ($amenities->total())
                    Showing {{ $amenities->firstItem() }}–{{ $amenities->lastItem() }}
                    of {{ $amenities->total() }}
                @else
                    Showing 0 of 0
                @endif
            </small>

            {{ $amenities->onEachSide(0)->links('pagination::bootstrap-5') }}
        </div>
    </section>

    <div class="modal fade" id="addAmenityModal" tabindex="-1"
        aria-labelledby="addAmenityModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered amenity-modal-dialog">
            <div class="modal-content amenity-modal-content">
                <form method="POST" action="{{ route('admin.amenities.store') }}">
                    @csrf
                    <input type="hidden" name="form_mode" value="add">

                    <div class="modal-header amenity-modal-header">
                        <h2 class="modal-title" id="addAmenityModalLabel">Add Amenity</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <div class="modal-body amenity-modal-body">
                        <x-modal-validation-errors />
                        <div class="mb-4">
                            <label class="form-label amenity-form-label" for="amenityName">
                                Name *
                            </label>
                            <input id="amenityName" class="form-control amenity-form-control"
                                type="text" name="amenity_name" value="{{ old('amenity_name') }}"
                                placeholder="e.g. Isabella Valley" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label amenity-form-label" for="amenityDescription">
                                Description (optional)
                            </label>
                            <textarea id="amenityDescription"
                                class="form-control amenity-form-control amenity-description"
                                name="description" rows="5"
                                placeholder="What is included, and any limits">{{ old('description') }}</textarea>
                        </div>

                        <div>
                            <label class="form-label amenity-form-label" for="amenityPrice">
                                Price Per Use (₱) *
                            </label>
                            <input id="amenityPrice" class="form-control amenity-form-control"
                                type="number" name="price_per_use" value="{{ old('price_per_use') }}"
                                min="0" step="0.01" placeholder="00.0" required>
                        </div>
                    </div>

                    <div class="modal-footer amenity-modal-footer">
                        <button type="button" class="btn amenity-modal-cancel"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn amenity-modal-save">
                            Save Amenity
                        </button>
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
                    <input id="editAmenityUrl" type="hidden" name="edit_url"
                        value="{{ old('edit_url') }}">

                    <div class="modal-header amenity-modal-header">
                        <h2 class="modal-title" id="editAmenityModalLabel">Edit Amenity</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <div class="modal-body amenity-modal-body">
                        <x-modal-validation-errors />
                        <div class="mb-4">
                            <label class="form-label amenity-form-label" for="editAmenityName">
                                Name *
                            </label>
                            <input id="editAmenityName" class="form-control amenity-form-control"
                                type="text" name="amenity_name"
                                value="{{ old('amenity_name') }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label amenity-form-label" for="editAmenityDescription">
                                Description (optional)
                            </label>
                            <textarea id="editAmenityDescription"
                                class="form-control amenity-form-control amenity-description"
                                name="description" rows="5">{{ old('description') }}</textarea>
                        </div>

                        <div>
                            <label class="form-label amenity-form-label" for="editAmenityPrice">
                                Price Per Use (₱) *
                            </label>
                            <input id="editAmenityPrice" class="form-control amenity-form-control"
                                type="number" name="price_per_use"
                                value="{{ old('price_per_use') }}" min="0" step="0.01" required>
                        </div>
                    </div>

                    <div class="modal-footer amenity-modal-footer">
                        <button type="button" class="btn amenity-modal-cancel"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn amenity-modal-save">
                            Save Changes
                        </button>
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
                        <h2 class="amenity-delete-title" id="deleteAmenityModalLabel">
                            Delete Amenity?
                        </h2>
                        <p class="amenity-delete-copy">
                            <strong id="deleteAmenityName">This amenity</strong>
                            (<span id="deleteAmenityCode">M-02</span>) will be permanently removed.
                            It will also disappear from any package that includes it. This can't be undone.
                        </p>
                    </div>

                    <div class="modal-footer amenity-delete-footer">
                        <button type="button" class="btn amenity-modal-cancel"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn amenity-modal-delete">
                            Delete Amenity
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const deleteModal = document.getElementById('deleteAmenityModal');
                const deleteForm = document.getElementById('deleteAmenityForm');
                const deleteName = document.getElementById('deleteAmenityName');
                const deleteCode = document.getElementById('deleteAmenityCode');
                const editModal = document.getElementById('editAmenityModal');
                const editForm = document.getElementById('editAmenityForm');
                const editUrl = document.getElementById('editAmenityUrl');

                editModal?.addEventListener('show.bs.modal', (event) => {
                    const trigger = event.relatedTarget;
                    if (!trigger) return;
                    editForm.action = trigger.dataset.updateUrl;
                    editUrl.value = trigger.dataset.updateUrl;
                    document.getElementById('editAmenityName').value = trigger.dataset.name;
                    document.getElementById('editAmenityDescription').value =
                        trigger.dataset.description;
                    document.getElementById('editAmenityPrice').value = trigger.dataset.price;
                });

                deleteModal?.addEventListener('show.bs.modal', (event) => {
                    const trigger = event.relatedTarget;
                    if (!trigger) return;
                    deleteForm.action = trigger.dataset.deleteUrl;
                    deleteName.textContent = trigger.dataset.amenityName;
                    deleteCode.textContent = trigger.dataset.amenityCode;
                });

                @if ($errors->any() && old('form_mode') === 'edit')
                    window.bootstrap.Modal.getOrCreateInstance(editModal).show();
                @elseif ($errors->any() && old('form_mode') === 'add')
                    window.bootstrap.Modal.getOrCreateInstance(
                        document.getElementById('addAmenityModal')
                    ).show();
                @endif
            });
        </script>
    @endpush
@endsection