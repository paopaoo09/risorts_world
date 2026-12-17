<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'check_in' => ['nullable', 'required_with:check_out', 'date', 'after_or_equal:today'],
            'check_out' => ['nullable', 'required_with:check_in', 'date', 'after:check_in'],
            'guests' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $checkIn = $filters['check_in'] ?? null;
        $checkOut = $filters['check_out'] ?? null;
        $guests = isset($filters['guests']) ? (int) $filters['guests'] : 2;

        $rooms = Accommodation::availableForStay($checkIn, $checkOut, $guests)
            ->orderBy('price_per_night')
            ->orderBy('accommodation_id')
            ->get();

        return view('customer.rooms.index', compact('rooms', 'filters', 'guests'));
    }
}
