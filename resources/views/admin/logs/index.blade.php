@extends('layouts.admin')

@section('title', __('Logs'))

@section('content')
    <x-admin.page-header title="Logs"
        subtitle="Review activity across the system. Filter by user or date range to find specific actions." />

    <section class="card admin-panel log-table-card">
        <form method="GET" action="{{ route('admin.logs.index') }}"
            class="log-toolbar">
            <div class="log-filter-grid">
                <div>
                    <label class="form-label log-filter-label" for="logUser">User</label>
                    <select id="logUser" class="form-select log-filter-control" name="user_id">
                        <option value="">All</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->user_id }}" @selected((int) $userId === $user->user_id)>
                                {{ $user->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label log-filter-label" for="logFrom">From</label>
                    <input id="logFrom" class="form-control log-filter-control" type="date"
                        name="from" value="{{ $from }}">
                </div>

                <div>
                    <label class="form-label log-filter-label" for="logTo">To</label>
                    <input id="logTo" class="form-control log-filter-control" type="date"
                        name="to" value="{{ $to }}">
                </div>

                <div class="log-filter-actions d-flex align-items-end gap-2">
                    <button type="submit" class="btn log-apply-button">Apply</button>
                    <a href="{{ route('admin.logs.index') }}" class="btn log-reset-button">Reset</a>
                </div>
            </div>

            <div class="log-range-tabs d-flex flex-wrap gap-2">
                @foreach ([
                    'today' => 'Today',
                    '7days' => 'Last 7 days',
                    '30days' => 'Last 30 days',
                    'this-month' => 'This month',
                ] as $rangeValue => $rangeLabel)
                    <button type="submit" name="range" value="{{ $rangeValue }}"
                        @class(['log-range-tab', 'active' => $range === $rangeValue])>
                        {{ $rangeLabel }}
                    </button>
                @endforeach
            </div>
        </form>

        <div class="table-responsive">
            <table class="table log-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name / User</th>
                        <th scope="col">Action</th>
                        <th scope="col">Date / Time</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td>#{{ $log->log_id }}</td>
                            <td>
                                <div class="log-user-name">{{ $log->user->full_name }}</div>
                                <small class="text-body-secondary">{{ $log->user->username }}</small>
                            </td>
                            <td>{{ $log->action }}</td>
                            <td>
                                <div>{{ $log->created_at->format('M j, Y') }}</div>
                                <small class="text-body-secondary">{{ $log->created_at->format('h:i A') }}</small>
                            </td>
                            <td>
                                <div class="d-flex justify-content-end gap-2">
                                    <button type="button"
                                        class="btn log-action-button log-edit-button"
                                        aria-label="Edit log" data-bs-toggle="modal"
                                        data-bs-target="#editLogModal"
                                        data-update-url="{{ route('admin.logs.update', $log) }}"
                                        data-action="{{ $log->action }}"
                                        data-created-at="{{ $log->created_at->format('Y-m-d\TH:i') }}">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M12 20h9"></path>
                                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"></path>
                                        </svg>
                                        <span>Edit</span>
                                    </button>
                                    <button type="button" class="btn log-action-button log-delete-button"
                                        aria-label="Delete log">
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
                                No logs match these filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="log-pagination d-flex flex-wrap justify-content-between align-items-center gap-3">
            <small class="text-body-secondary">
                @if ($logs->total())
                    Showing {{ $logs->firstItem() }}–{{ $logs->lastItem() }}
                    of {{ $logs->total() }}
                @else
                    Showing 0 of 0
                @endif
            </small>

            {{ $logs->onEachSide(0)->links('pagination::bootstrap-5') }}
        </div>
    </section>

    <div class="modal fade" id="editLogModal" tabindex="-1"
        aria-labelledby="editLogModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered log-modal-dialog">
            <div class="modal-content log-modal-content">
                <form id="editLogForm" method="POST"
                    action="{{ old('edit_url', '#') }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="form_mode" value="edit">
                    <input id="editLogUrl" type="hidden" name="edit_url"
                        value="{{ old('edit_url') }}">

                    <div class="modal-header log-modal-header">
                        <h2 class="modal-title" id="editLogModalLabel">Edit Log</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <div class="modal-body log-modal-body">
                        <x-modal-validation-errors />
                        <div class="mb-4">
                            <label class="form-label log-form-label" for="editLogAction">
                                Action *
                            </label>
                            <input id="editLogAction" class="form-control log-form-control"
                                type="text" name="action" value="{{ old('action') }}" required>
                        </div>

                        <div>
                            <label class="form-label log-form-label" for="editLogCreatedAt">
                                Date / Time *
                            </label>
                            <input id="editLogCreatedAt" class="form-control log-form-control"
                                type="datetime-local" name="created_at"
                                value="{{ old('created_at') }}" required>
                        </div>
                    </div>

                    <div class="modal-footer log-modal-footer">
                        <button type="button" class="btn log-modal-cancel"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn log-modal-save">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const editModal = document.getElementById('editLogModal');
                const editForm = document.getElementById('editLogForm');
                const editUrl = document.getElementById('editLogUrl');

                editModal?.addEventListener('show.bs.modal', (event) => {
                    const trigger = event.relatedTarget;
                    if (!trigger) return;
                    editForm.action = trigger.dataset.updateUrl;
                    editUrl.value = trigger.dataset.updateUrl;
                    document.getElementById('editLogAction').value = trigger.dataset.action;
                    document.getElementById('editLogCreatedAt').value =
                        trigger.dataset.createdAt;
                });

                @if ($errors->any() && old('form_mode') === 'edit')
                    window.bootstrap.Modal.getOrCreateInstance(editModal).show();
                @endif
            });
        </script>
    @endpush
@endsection