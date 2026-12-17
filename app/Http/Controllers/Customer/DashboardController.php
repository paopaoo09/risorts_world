<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'check_in' => ['nullable', 'required_with:check_out', 'date', 'after_or_equal:today'],
            'check_out' => ['nullable', 'required_with:check_in', 'date', 'after:check_in'],
            'guests' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $availableRooms = null;

        if (! empty($filters['check_in']) && ! empty($filters['check_out'])) {
            $checkIn = $filters['check_in'];
            $checkOut = $filters['check_out'];
            $guests = (int) ($filters['guests'] ?? 1);

            $availableRooms = Accommodation::availableForStay($checkIn, $checkOut, $guests)
                ->orderBy('price_per_night')
                ->get();
        }

        return view('customer.dashboard', [
            'availableRooms' => $availableRooms,
            'search' => $filters,
        ]);
    }
}