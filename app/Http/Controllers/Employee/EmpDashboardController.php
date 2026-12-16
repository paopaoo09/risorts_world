<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use App\Models\Log;
use App\Models\Reservation;
use Illuminate\Http\Request;

class EmpDashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalRooms = Accommodation::count();

        $approvedCount = Reservation::whereRaw('LOWER(reservation_status) = ?', ['approved'])->count();
        $pendingCount = Reservation::whereRaw('LOWER(reservation_status) = ?', ['pending'])->count();
        $reservedCount = $approvedCount + $pendingCount;
        $bookedPercent = $totalRooms > 0 ? round(($reservedCount / $totalRooms) * 100) : 0;

        $reservations = Reservation::with('user')
            ->when($request->filled('status') && $request->status !== 'all', function ($query) use ($request) {
                $query->whereRaw('LOWER(reservation_status) = ?', [strtolower($request->status)]);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('reservation_id', 'like', "%{$search}%")
                      ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest('created_at')
            ->take(5)
            ->get();

        $logs = Log::latest('created_at')->take(5)->get();

        return view('employee.dashboard', compact(
            'totalRooms',
            'reservedCount',
            'bookedPercent',
            'approvedCount',
            'pendingCount',
            'reservations',
            'logs'
        ));
    }
}