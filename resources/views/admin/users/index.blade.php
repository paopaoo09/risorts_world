@extends('layouts.admin')

@section('title', __('Users'))

@section('content')
    <div class="users-page-header d-flex align-items-start justify-content-between gap-3 mb-4">
        <x-admin.page-header title="Users"
            subtitle="Manage admin, staff and customer accounts, and control who can access the system." />

        <button type="button" class="btn user-add-button" data-bs-toggle="modal"
            data-bs-target="#addUserModal">
            + Add User
        </button>
    </div>

    @if ($counts['Inactive'] > 0)
        <div class="user-deactivated-alert d-flex align-items-center gap-2 mb-4" role="status">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="9"></circle>
                <path d="M12 7v6M12 17h.01"></path>
            </svg>
            <span>{{ $counts['Inactive'] }} account{{ $counts['Inactive'] === 1 ? '' : 's' }}
                are deactivated and cannot sign in.</span>
        </div>
    @endif

    <section class="card admin-panel user-table-card">
        <div class="user-toolbar d-flex flex-wrap align-items-center gap-3">
            <div class="user-role-tabs d-flex flex-wrap gap-2" role="group"
                aria-label="Filter users by role">
                @foreach (['All', 'Admin', 'Employee', 'Customer'] as $filter)
                    @php
                        $label = $filter === 'Employee' ? 'Staff' : $filter;
                    @endphp
                    <a href="{{ route('admin.users.index', array_merge(request()->only('search'), ['role' => $filter])) }}"
                        @class(['user-role-tab', 'active' => $role === $filter])>
                        {{ $label }} ({{ $counts[$filter] }})
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('admin.users.index') }}"
                class="user-search-form ms-md-auto">
                <input type="hidden" name="role" value="{{ $role }}">
                <label class="visually-hidden" for="userSearch">Search users</label>
                <input id="userSearch" class="form-control user-search" type="search"
                    name="search" value="{{ request('search') }}" placeholder="Search">
            </form>
        </div>

        <div class="table-responsive">
            <table class="table user-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Username</th>
                        <th scope="col">Email</th>
                        <th scope="col">Role</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>#{{ $user->user_id }}</td>
                            <td>{{ $user->full_name }}</td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="user-role-badge">
                                    {{ $user->role === 'Employee' ? 'Staff' : $user->role }}
                                </span>
                            </td>
                            <td>
                                <span @class([
                                    'user-status-badge',
                                    'active' => $user->is_active,
                                    'inactive' => ! $user->is_active,
                                ])>
                                    {{ $user->is_active ? 'Active' : 'Deactivated' }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-end gap-2">
                                    <button type="button"
                                        class="btn user-action-button user-edit-button"
                                        aria-label="Edit user" data-bs-toggle="modal"
                                        data-bs-target="#editUserModal"
                                        data-update-url="{{ route('admin.users.update', $user) }}"
                                        data-full-name="{{ $user->full_name }}"
                                        data-username="{{ $user->username }}"
                                        data-role="{{ $user->role }}"
                                        data-email="{{ $user->email }}">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M12 20h9"></path>
                                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"></path>
                                        </svg>
                                        <span>Edit</span>
                                    </button>
                                    @if ($user->is_active)
                                        <button type="button"
                                            class="btn user-action-button user-deactivate-button"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deactivateUserModal"
                                            data-status-url="{{ route('admin.users.update-status', $user) }}"
                                            data-user-name="{{ $user->full_name }}">
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M6 6l12 12M18 6 6 18"></path>
                                            </svg>
                                            <span>Deactivate</span>
                                        </button>
                                    @else
                                        <form method="POST"
                                            action="{{ route('admin.users.update-status', $user) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="is_active" value="1">
                                            <button type="submit"
                                                class="btn user-action-button user-reactivate-button">
                                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="m5 12 4 4L19 6"></path>
                                                </svg>
                                                <span>Reactivate</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-body-secondary py-5">
                                No users match these filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="user-pagination d-flex flex-wrap justify-content-between align-items-center gap-3">
            <small class="text-body-secondary">
                @if ($users->total())
                    Showing {{ $users->firstItem() }}–{{ $users->lastItem() }}
                    of {{ $users->total() }}
                @else
                    Showing 0 of 0
                @endif
            </small>

            {{ $users->onEachSide(0)->links('pagination::bootstrap-5') }}
        </div>
    </section>

    <div class="modal fade" id="addUserModal" tabindex="-1"
        aria-labelledby="addUserModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered user-modal-dialog">
            <div class="modal-content user-modal-content">
                <form method="POST" action="{{ route('admin.users.store') }}">
                    @csrf
                    <input type="hidden" name="form_mode" value="add">

                    <div class="modal-header user-modal-header">
                        <h2 class="modal-title" id="addUserModalLabel">Add User</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <div class="modal-body user-modal-body">
                        <x-modal-validation-errors />
                        <div class="mb-4">
                            <label class="form-label user-form-label" for="userFullName">
                                Full Name *
                            </label>
                            <input id="userFullName" class="form-control user-form-control"
                                type="text" name="full_name" value="{{ old('full_name') }}"
                                placeholder="e.g. Isabella Valley" required>
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-12 col-md-6">
                                <label class="form-label user-form-label" for="userUsername">
                                    Username *
                                </label>
                                <input id="userUsername" class="form-control user-form-control"
                                    type="text" name="username" value="{{ old('username') }}"
                                    placeholder="e.g. blanca" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label user-form-label" for="userRole">
                                    Role *
                                </label>
                                <select id="userRole" class="form-select user-form-control"
                                    name="role" required>
                                    @foreach (['Employee', 'Admin', 'Customer'] as $roleOption)
                                        <option value="{{ $roleOption }}"
                                            @selected(old('role', 'Employee') === $roleOption)>
                                            {{ $roleOption }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label user-form-label" for="userEmail">
                                Email
                            </label>
                            <input id="userEmail" class="form-control user-form-control"
                                type="email" name="email" value="{{ old('email') }}"
                                placeholder="name@gmail.com" required>
                        </div>

                        <div>
                            <label class="form-label user-form-label" for="userPassword">
                                Temporary password
                            </label>
                            <input id="userPassword" class="form-control user-form-control"
                                type="password" name="password" minlength="8"
                                placeholder="At least 8 characters" required>
                        </div>
                    </div>

                    <div class="modal-footer user-modal-footer">
                        <button type="button" class="btn user-modal-cancel"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn user-modal-save">
                            Save User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editUserModal" tabindex="-1"
        aria-labelledby="editUserModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered user-modal-dialog">
            <div class="modal-content user-modal-content">
                <form id="editUserForm" method="POST" action="{{ old('edit_url', '#') }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="form_mode" value="edit">
                    <input id="editUserUrl" type="hidden" name="edit_url"
                        value="{{ old('edit_url') }}">

                    <div class="modal-header user-modal-header">
                        <h2 class="modal-title" id="editUserModalLabel">Edit User</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <div class="modal-body user-modal-body">
                        <x-modal-validation-errors />
                        <div class="mb-4">
                            <label class="form-label user-form-label" for="editUserFullName">
                                Full Name *
                            </label>
                            <input id="editUserFullName" class="form-control user-form-control"
                                type="text" name="full_name" value="{{ old('full_name') }}" required>
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-12 col-md-6">
                                <label class="form-label user-form-label" for="editUserUsername">
                                    Username *
                                </label>
                                <input id="editUserUsername" class="form-control user-form-control"
                                    type="text" name="username" value="{{ old('username') }}" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label user-form-label" for="editUserRole">
                                    Role *
                                </label>
                                <select id="editUserRole" class="form-select user-form-control"
                                    name="role" required>
                                    @foreach (['Employee', 'Admin', 'Customer'] as $roleOption)
                                        <option value="{{ $roleOption }}"
                                            @selected(old('role', 'Employee') === $roleOption)>
                                            {{ $roleOption }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label user-form-label" for="editUserEmail">
                                Email
                            </label>
                            <input id="editUserEmail" class="form-control user-form-control"
                                type="email" name="email" value="{{ old('email') }}" required>
                        </div>

                        <div>
                            <label class="form-label user-form-label" for="editUserPassword">
                                New temporary password (optional)
                            </label>
                            <input id="editUserPassword" class="form-control user-form-control"
                                type="password" name="password" minlength="8"
                                placeholder="Leave blank to keep current password">
                        </div>
                    </div>

                    <div class="modal-footer user-modal-footer">
                        <button type="button" class="btn user-modal-cancel"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn user-modal-save">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deactivateUserModal" tabindex="-1"
        aria-labelledby="deactivateUserModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered user-deactivate-dialog">
            <div class="modal-content user-deactivate-content">
                <form id="deactivateUserForm" method="POST" action="">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="is_active" value="0">

                    <div class="modal-body user-deactivate-body">
                        <span class="user-deactivate-icon" aria-hidden="true"></span>
                        <h2 class="user-deactivate-title" id="deactivateUserModalLabel">
                            Deactivate this User?
                        </h2>
                        <p class="user-deactivate-copy">
                            <strong id="deactivateUserName">This user</strong> will no longer be able to sign in.
                            Their reservation history is kept, and you can reactivate the account at any time.
                        </p>
                    </div>

                    <div class="modal-footer user-deactivate-footer">
                        <button type="button" class="btn user-modal-cancel"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn user-modal-deactivate">
                            Deactivate User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const deactivateModal = document.getElementById('deactivateUserModal');
                const deactivateForm = document.getElementById('deactivateUserForm');
                const deactivateName = document.getElementById('deactivateUserName');
                const editModal = document.getElementById('editUserModal');
                const editForm = document.getElementById('editUserForm');
                const editUrl = document.getElementById('editUserUrl');

                editModal?.addEventListener('show.bs.modal', (event) => {
                    const trigger = event.relatedTarget;
                    if (!trigger) return;
                    editForm.action = trigger.dataset.updateUrl;
                    editUrl.value = trigger.dataset.updateUrl;
                    document.getElementById('editUserFullName').value =
                        trigger.dataset.fullName;
                    document.getElementById('editUserUsername').value = trigger.dataset.username;
                    document.getElementById('editUserRole').value = trigger.dataset.role;
                    document.getElementById('editUserEmail').value = trigger.dataset.email;
                    document.getElementById('editUserPassword').value = '';
                });

                deactivateModal?.addEventListener('show.bs.modal', (event) => {
                    const trigger = event.relatedTarget;
                    if (!trigger) return;
                    deactivateForm.action = trigger.dataset.statusUrl;
                    deactivateName.textContent = trigger.dataset.userName;
                });

                @if ($errors->any() && old('form_mode') === 'edit')
                    window.bootstrap.Modal.getOrCreateInstance(editModal).show();
                @elseif ($errors->any() && old('form_mode') === 'add')
                    window.bootstrap.Modal.getOrCreateInstance(
                        document.getElementById('addUserModal')
                    ).show();
                @endif
            });
        </script>
    @endpush
@endsection