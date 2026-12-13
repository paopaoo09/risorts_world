<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use App\Models\Log as ActivityLog;
use App\Models\Reservation;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:Pending,Approved'],
        ]);

        $search = trim($filters['search'] ?? '');
        $status = $filters['status'] ?? null;

        $recentReservations = Reservation::query()
            ->with(['user', 'accommodation'])
            ->when($status, fn ($query) => $query->where('reservation_status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->whereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('full_name', 'like', "%{$search}%");
                    });

                    if (ctype_digit($search)) {
                        $query->orWhere('reservation_id', (int) $search);
                    }
                });
            })
            ->latest()
            ->limit(5)
            ->get();

        $accommodationCount = Accommodation::count();
        $reservationCount = Reservation::count();
        $reservedPercentage = $accommodationCount > 0
            ? (int) round(($reservationCount / $accommodationCount) * 100)
            : 0;

        $stats = [
            [
                'label' => 'Total rooms',
                'value' => $accommodationCount,
                'detail' => 'Across all accommodations',
            ],
            [
                'label' => 'Reserved',
                'value' => $reservationCount,
                'detail' => "{$reservedPercentage}% of rooms booked",
            ],
            [
                'label' => 'Approved',
                'value' => Reservation::where('reservation_status', 'Approved')->count(),
                'detail' => 'Confirmed stays',
            ],
            [
                'label' => 'Pending approval',
                'value' => Reservation::where('reservation_status', 'Pending')->count(),
                'detail' => 'Review required',
                'variant' => 'warning',
            ],
        ];

        $recentLogs = ActivityLog::with('user')
            ->latest('created_at')
            ->limit(3)
            ->get();

        return view('admin.dashboard', compact(
            'recentReservations',
            'recentLogs',
            'stats',
        ));
    }
}