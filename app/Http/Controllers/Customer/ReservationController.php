<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use App\Models\Reservation;
use App\Support\ReservationTotal;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    private const ADDONS = [
        'spa' => [
            'label' => 'Spa Massage',
            'price' => 500,
            'unit' => 'person / day',
            'fields' => ['guests' => 'Guests', 'days' => 'Days'],
        ],
        'kayak' => [
            'label' => 'Kayak Rental',
            'price' => 700,
            'unit' => 'person / day',
            'fields' => ['guests' => 'Guests', 'days' => 'Days'],
        ],
        'airport' => [
            'label' => 'Airport Pickup',
            'price' => 1000,
            'unit' => 'trip',
            'fields' => ['trips' => 'Trips'],
        ],
        'buffet' => [
            'label' => 'Buffet Dining',
            'price' => 600,
            'unit' => 'person / day',
            'fields' => ['guests' => 'Guests', 'days' => 'Days'],
            'note' => 'Only applicable on mornings, 7am – 10am',
        ],
    ];

    private const PACKAGES = [
        'none' => ['label' => 'None', 'price' => 0, 'items' => []],
        'honeymoon' => ['label' => 'Honeymoon Package', 'price' => 3000, 'items' => ['Wine', 'Flowers', 'Late check-out']],
        'family' => ['label' => 'Family Bundle', 'price' => 5000, 'items' => ['Breakfast ×4', 'Kids activities']],
    ];

    public function index(Request $request)
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(['All', 'Pending', 'Approved', 'Declined'])],
        ]);
        $status = $filters['status'] ?? 'All';
        $customerReservations = Reservation::query()
            ->where('user_id', $request->user()->user_id);

        $reservations = (clone $customerReservations)
            ->with('accommodation')
            ->when($status === 'Pending' || $status === 'Approved', function ($query) use ($status) {
                $query->whereRaw('LOWER(reservation_status) = ?', [strtolower($status)]);
            })
            ->when($status === 'Declined', function ($query) {
                $query->whereRaw('LOWER(reservation_status) IN (?, ?)', ['denied', 'declined']);
            })
            ->latest('reservation_id')
            ->paginate(6)
            ->withQueryString();

        $counts = [
            'All' => (clone $customerReservations)->count(),
            'Pending' => (clone $customerReservations)
                ->whereRaw('LOWER(reservation_status) = ?', ['pending'])
                ->count(),
            'Approved' => (clone $customerReservations)
                ->whereRaw('LOWER(reservation_status) = ?', ['approved'])
                ->count(),
            'Declined' => (clone $customerReservations)
                ->whereRaw('LOWER(reservation_status) IN (?, ?)', ['denied', 'declined'])
                ->count(),
        ];

        return view('customer.reservations.index', compact('reservations', 'counts', 'status'));
    }

    public function create(Request $request)
    {
        $filters = $request->validate([
            'check_in' => ['nullable', 'required_with:check_out', 'date', 'after_or_equal:today'],
            'check_out' => ['nullable', 'required_with:check_in', 'date', 'after:check_in'],
            'guests' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $checkIn = $filters['check_in'] ?? null;
        $checkOut = $filters['check_out'] ?? null;
        $guests = isset($filters['guests']) ? (int) $filters['guests'] : null;
        $rooms = Accommodation::availableForStay($checkIn, $checkOut, $guests)
            ->orderBy('price_per_night')
            ->get()
            ->keyBy('accommodation_id')
            ->map(fn (Accommodation $room) => [
                'name' => $room->accommodation_name,
                'price' => (float) $room->price_per_night,
                'capacity' => $room->capacity,
                'amenities' => $room->description,
                'image' => asset($room->imagePath()),
            ]);

        $draft = $request->session()->get('reservation_draft');
        $selectedRoom = old(
            'accommodation_id',
            $request->input('accommodation_id', $draft['accommodation_id'] ?? null),
        );

        if (! $selectedRoom) {
            return redirect()->route('rooms.index', $filters);
        }

        if ($rooms->isEmpty() || ! $rooms->has($selectedRoom)) {
            return redirect()
                ->route('rooms.index', $filters)
                ->withErrors(['accommodation_id' => 'That room is no longer available. Please choose an available room.']);
        }

        return view('customer.reservations.ReservationForm', [
            'rooms' => $rooms->all(),
            'selectedRoom' => (string) $selectedRoom,
            'addons' => self::ADDONS,
            'packages' => self::PACKAGES,
            'draft' => $draft,
        ]);
    }

    public function store(Request $request)
    {
        $requestedRoom = Accommodation::query()->find($request->input('accommodation_id'));
        $rules = [
            'accommodation_id' => ['required', 'integer', Rule::exists('accommodations', 'accommodation_id')],
            'guests' => ['required', 'integer', 'min:1', 'max:' . ($requestedRoom?->capacity ?? 100)],
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'addons' => ['nullable', 'array'],
            'addons.*' => ['distinct', Rule::in(array_keys(self::ADDONS))],
            'package' => ['required', Rule::in(array_keys(self::PACKAGES))],
        ];

        $validated = $request->validate($rules, [
            'accommodation_id.required' => 'Please choose a room.',
            'accommodation_id.exists' => 'That room is no longer available. Please choose another room.',
            'guests.max' => 'This room can only accommodate up to :max guests.',
            'check_in.after_or_equal' => 'Check-in date cannot be in the past.',
            'check_out.after' => 'Check-out date must be after the check-in date.',
            'addons.*.in' => 'Please select a valid add-on.',
            'addons.*.distinct' => 'An add-on was selected more than once.',
            'package.required' => 'Please choose a package (or None).',
            'package.in' => 'Please choose a valid package.',
        ]);

        $checkIn = Carbon::parse($validated['check_in']);
        $checkOut = Carbon::parse($validated['check_out']);
        $nights = $checkIn->diffInDays($checkOut);
        $guests = (int) $validated['guests'];
        $room = Accommodation::availableForStay(
            $checkIn->toDateString(),
            $checkOut->toDateString(),
            $guests,
        )->whereKey($validated['accommodation_id'])->first();

        if (! $room) {
            throw ValidationException::withMessages([
                'accommodation_id' => 'That room is no longer available for your selected dates and guest count.',
            ]);
        }

        $roomPrice = (float) $room->price_per_night;
        $total = $roomPrice * $nights;
        $breakdown = [[
            'label' => "{$room->accommodation_name} ({$nights} " . ($nights === 1 ? 'night' : 'nights') . ' × ₱' . number_format($roomPrice) . ')',
            'amount' => $roomPrice * $nights,
        ]];
        $addonLabels = [];
        $addonQuantities = [];

        $addonRules = [];

        foreach ($validated['addons'] ?? [] as $code) {
            $addon = self::ADDONS[$code];
            $quantity = 1;
            $quantityDescription = [];

            foreach ($addon['fields'] as $field => $label) {
                $fieldName = "{$code}_{$field}";
                $addonRules[$fieldName] = ['required', 'integer', 'min:1'];

                if ($field === 'guests') {
                    $addonRules[$fieldName][] = 'lte:guests';
                } elseif ($field === 'days') {
                    $addonRules[$fieldName][] = "max:{$nights}";
                } elseif ($field === 'trips') {
                    $addonRules[$fieldName][] = 'max:2';
                }

                $quantityValue = (int) $request->input($fieldName);
                $addonQuantities[$fieldName] = $quantityValue;
                $quantity *= $quantityValue;
                $quantityDescription[] = $quantityValue . ' ' . strtolower($label);
            }

            $addonTotal = $addon['price'] * $quantity;
            $total += $addonTotal;
            $addonLabels[] = $addon['label'];
            $breakdown[] = [
                'label' => $addon['label'] . ' (' . implode(' × ', $quantityDescription) . ')',
                'amount' => $addonTotal,
            ];
        }

        if ($addonRules !== []) {
            $request->validate($addonRules);
        }

        $packageCode = $validated['package'];
        $package = self::PACKAGES[$packageCode];
        if ($package['price'] > 0) {
            $breakdown[] = [
                'label' => $package['label'],
                'amount' => $package['price'],
            ];
            $total += $package['price'];
        }

        ReservationTotal::assertFits($total, 'check_out');

        $draft = [
            'user_id' => $request->user()->user_id,
            'name' => $request->user()->full_name,
            'accommodation_id' => $room->accommodation_id,
            'room' => $room->accommodation_name,
            'room_description' => $room->description,
            'image' => asset($room->imagePath()),
            'guests' => $guests,
            'check_in_date' => $checkIn->toDateString(),
            'check_out_date' => $checkOut->toDateString(),
            'check_in' => $checkIn->format('M j, Y'),
            'check_out' => $checkOut->format('M j, Y'),
            'nights' => $nights,
            'room_price' => $roomPrice,
            'addons' => $addonLabels,
            'addon_codes' => $validated['addons'] ?? [],
            'addon_quantities' => $addonQuantities,
            'package' => $packageCode === 'none' ? null : $package['label'],
            'package_code' => $packageCode,
            'breakdown' => $breakdown,
            'total' => $total,
        ];

        $request->session()->put('reservation_draft', $draft);

        return redirect()->route('reservation.confirmed');
    }

    public function confirmed(Request $request)
    {
        $reservation = $request->session()->get('reservation_draft');

        if (! $reservation || $reservation['user_id'] !== $request->user()->user_id) {
            return redirect()->route('rooms.index');
        }

        return view('customer.reservations.ReservationConfirmed', [
            'reservation' => $reservation,
            'isConfirmed' => false,
        ]);
    }

    public function confirm(Request $request)
    {
        $request->validate([
            'agree_terms' => ['accepted'],
            'agree_policy' => ['accepted'],
        ]);

        $draft = $request->session()->get('reservation_draft');
        if (! $draft || $draft['user_id'] !== $request->user()->user_id) {
            return redirect()->route('rooms.index');
        }

        $reservation = DB::transaction(function () use ($draft) {
            $room = Accommodation::query()
                ->lockForUpdate()
                ->find($draft['accommodation_id']);

            $stillAvailable = $room && Accommodation::availableForStay(
                $draft['check_in_date'],
                $draft['check_out_date'],
                $draft['guests'],
            )->whereKey($room->accommodation_id)->exists();

            if (! $stillAvailable) {
                throw ValidationException::withMessages([
                    'reservation' => 'This room is no longer available for your selected dates. Please choose another room.',
                ]);
            }

            return Reservation::create([
                'user_id' => $draft['user_id'],
                'accommodation_id' => $room->accommodation_id,
                'check_in_date' => $draft['check_in_date'],
                'check_out_date' => $draft['check_out_date'],
                'guest_count' => $draft['guests'],
                'total_price' => $draft['total'],
                'reservation_details' => [
                    'addons' => $draft['addons'],
                    'package' => $draft['package'],
                    'room_description' => $draft['room_description'],
                    'breakdown' => $draft['breakdown'],
                ],
                'reservation_status' => 'Pending',
            ]);
        });

        $request->session()->forget('reservation_draft');

        return redirect()->route('reservation.receipt', $reservation);
    }

    public function receipt(Request $request, Reservation $reservation)
    {
        abort_unless($reservation->user_id === $request->user()->user_id, 404);

        $reservation->load(['accommodation', 'user']);
        $details = $reservation->reservation_details ?? [];
        $checkIn = Carbon::parse($reservation->check_in_date);
        $checkOut = Carbon::parse($reservation->check_out_date);

        return view('customer.reservations.ReservationConfirmed', [
            'isConfirmed' => true,
            'reservation' => [
                'id' => $reservation->reservation_id,
                'name' => $reservation->user->full_name,
                'room' => $reservation->accommodation->accommodation_name,
                'room_description' => $details['room_description'] ?? $reservation->accommodation->description,
                'guests' => $reservation->guest_count,
                'check_in' => $checkIn->format('M j, Y'),
                'check_out' => $checkOut->format('M j, Y'),
                'nights' => $checkIn->diffInDays($checkOut),
                'addons' => $details['addons'] ?? [],
                'package' => $details['package'] ?? null,
                'breakdown' => $details['breakdown'] ?? [],
                'total' => (float) $reservation->total_price,
                'status' => $reservation->reservation_status,
            ],
        ]);
    }
}
