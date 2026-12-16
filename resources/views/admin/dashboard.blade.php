@extends('layouts.admin')

@section('title', __('Admin Dashboard'))

@section('content')
    <x-admin.page-header title="Dashboard" :subtitle="'Welcome back, ' . auth()->user()->full_name . '!'" />

    <div class="row g-3 mb-4">
        @foreach ($stats as $stat)
            <div class="col-12 col-sm-6 col-xxl-3">
                <x-admin.stat-card :label="$stat['label']" :value="$stat['value']" :detail="$stat['detail']" :variant="$stat['variant'] ?? 'default'" />
            </div>
        @endforeach
    </div>

    <div class="row g-3">
        <section class="col-12 col-xl-8">
            <div class="card admin-panel dashboard-reservations-panel h-100">
                <div class="card-header dashboard-panel-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h2 class="h5 mb-0">Recent Reservations</h2>

                    <div class="dashboard-status-tabs d-flex gap-2" role="group" aria-label="Filter reservations">
                        <a class="dashboard-status-tab {{ request('status') ? '' : 'active' }}"
                            href="{{ route('admin.dashboard', request()->only('search')) }}">All</a>
                        <a class="dashboard-status-tab {{ request('status') === 'Pending' ? 'active' : '' }}"
                            href="{{ route('admin.dashboard', array_merge(request()->only('search'), ['status' => 'Pending'])) }}">Pending</a>
                        <a class="dashboard-status-tab {{ request('status') === 'Approved' ? 'active' : '' }}"
                            href="{{ route('admin.dashboard', array_merge(request()->only('search'), ['status' => 'Approved'])) }}">Approved</a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 dashboard-reservation-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Guest</th>
                                <th scope="col">Date in</th>
                                <th scope="col">Date out</th>
                                <th scope="col">Total</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentReservations as $reservation)
                                <tr>
                                    <td>#{{ $reservation->reservation_id }}</td>
                                    <td>{{ $reservation->user->full_name }}</td>
                                    <td>{{ \Illuminate\Support\Carbon::parse($reservation->check_in_date)->format('M j') }}
                                    </td>
                                    <td>{{ \Illuminate\Support\Carbon::parse($reservation->check_out_date)->format('M j') }}
                                    </td>
                                    <td>₱{{ number_format((float) $reservation->total_price, 2) }}</td>
                                    <td>
                                        <x-admin.status-badge :status="$reservation->reservation_status" />
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.reservations.index', ['status' => 'Pending']) }}"
                                            class="dashboard-table-action">
                                            {{ $reservation->reservation_status === 'Pending' ? 'Review' : 'View' }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-body-secondary py-4">
                                        No reservations match these filters.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="dashboard-panel-footer dashboard-reservations-footer">
                    <a href="{{ route('admin.reservations.index', ['status' => 'All']) }}">
                        View all reservations
                    </a>
                </div>
            </div>
        </section>

        <aside class="col-12 col-xl-4">
            <div class="card admin-panel dashboard-logs-panel h-100">
                <div class="card-header dashboard-panel-header">
                    <h2 class="h5 mb-0">Recent Logs</h2>
                </div>

                <ul class="list-group list-group-flush dashboard-log-list">
                    @forelse ($recentLogs as $log)
                        <li class="list-group-item admin-log-item">
                            <span class="admin-log-dot"></span>
                            <div>
                                <div class="dashboard-log-action">{{ $log->action }}</div>
                                <small class="text-body-secondary">
                                    {{ $log->created_at?->diffForHumans() }}
                                </small>
                            </div>
                        </li>
                    @empty
                        <li class="list-group-item text-body-secondary">
                            No recent activity.
                        </li>
                    @endforelse
                </ul>

                <div class="dashboard-panel-footer">
                    <a href="{{ route('admin.logs.index') }}">View all logs</a>
                </div>
            </div>
        </aside>
    </div>
@endsection
