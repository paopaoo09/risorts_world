<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use App\Models\Log as ActivityLog;
use App\Models\Reservation;
use Illuminate\Http\Request;

class EmpDashboardController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'max:30'],
        ]);

        $search = trim($filters['search'] ?? '');
        $status = $filters['status'] ?? null;

        $totalRooms = Accommodation::count();
        $approvedCount = Reservation::whereRaw('LOWER(reservation_status) = ?', ['approved'])->count();
        $pendingCount = Reservation::whereRaw('LOWER(reservation_status) = ?', ['pending'])->count();
        $reservedCount = $approvedCount + $pendingCount;
        $bookedPercent = $totalRooms > 0 ? (int) round(($reservedCount / $totalRooms) * 100) : 0;

        $reservations = Reservation::query()
            ->with(['user', 'accommodation'])
            ->when($status && strtolower($status) !== 'all', function ($query) use ($status) {
                $query->whereRaw('LOWER(reservation_status) = ?', [strtolower($status)]);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('full_name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                        ->orWhereHas('accommodation', function ($accQuery) use ($search) {
                            $accQuery->where('accommodation_name', 'like', "%{$search}%");
                        });

                    if (ctype_digit($search)) {
                        $q->orWhere('reservation_id', (int) $search);
                    }
                });
            })
            ->latest('reservation_id')
            ->limit(5)
            ->get();

        $logs = ActivityLog::with('user')
            ->latest('created_at')
            ->limit(5)
            ->get();

        $stats = [
            [
                'label' => 'Total rooms',
                'value' => $totalRooms,
                'detail' => 'Across all accommodations',
            ],
            [
                'label' => 'Reserved',
                'value' => $reservedCount,
                'detail' => "{$bookedPercent}% of rooms booked",
            ],
            [
                'label' => 'Approved',
                'value' => $approvedCount,
                'detail' => 'Confirmed stays',
            ],
            [
                'label' => 'Pending approval',
                'value' => $pendingCount,
                'detail' => 'Review required',
                'variant' => 'warning',
            ],
        ];

        return view('employee.dashboard', compact(
            'totalRooms',
            'reservedCount',
            'bookedPercent',
            'approvedCount',
            'pendingCount',
            'reservations',
            'logs',
            'stats',
        ));
    }
}