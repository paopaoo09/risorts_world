<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class ReservationController extends Controller
{
     private const ROOMS = [
        'family-suite' => [
            'name'      => 'Amaryllis Family Suite',
            'price'     => 9500,
            'capacity'  => 6,
            'amenities' => 'Wi-Fi, AC, Pool',
            'image'     => 'images/RFamily.jpg',
        ],
        'deluxe-room' => [
            'name'      => 'Deluxe Room',
            'price'     => 6500,
            'capacity'  => 3,
            'amenities' => 'Wi-Fi, AC, Balcony',
            'image'     => 'images/RDeluxe.jpg',
        ],
        'standard-room' => [
            'name'      => 'Standard Room',
            'price'     => 4500,
            'capacity'  => 2,
            'amenities' => 'Wi-Fi, AC',
            'image'     => 'images/RStandard.jpg',
        ],
    ];

    private const ADDONS = [
        'spa' => [
            'label'  => 'Spa Massage',
            'price'  => 500,
            'unit'   => 'person / day',
            'fields' => ['guests' => 'Guests', 'days' => 'Days'],
        ],
        'kayak' => [
            'label'  => 'Kayak Rental',
            'price'  => 700,
            'unit'   => 'person / day',
            'fields' => ['guests' => 'Guests', 'days' => 'Days'],
        ],
        'airport' => [
            'label'  => 'Airport Pickup',
            'price'  => 1000,
            'unit'   => 'trip',
            'fields' => ['trips' => 'Trips'],
        ],
        'buffet' => [
            'label'  => 'Buffet Dining',
            'price'  => 600,
            'unit'   => 'person / day',
            'fields' => ['guests' => 'Guests', 'days' => 'Days'],
            'note'   => 'Only applicable on mornings, 7am – 10am',
        ],
    ];

    private const PACKAGES = [
        'none'      => ['label' => 'None', 'price' => 0, 'items' => []],
        'honeymoon' => ['label' => 'Honeymoon Package', 'price' => 3000, 'items' => ['Wine', 'Flowers', 'Late check-out']],
        'family'    => ['label' => 'Family Bundle', 'price' => 5000, 'items' => ['Breakfast ×4', 'Kids activities']],
    ];

    public function create()
    {
return view('customer.reservations.ReservationForm', [
            'rooms'    => self::ROOMS,
            'addons'   => self::ADDONS,
            'packages' => self::PACKAGES,
        ]);
    }
    public function store(Request $request)
    {
        $selectedAddons = $request->input('addons', []);
        $selectedAddons = is_array($selectedAddons) ? $selectedAddons : [];

        $room = self::ROOMS[$request->input('room_type')] ?? null;

        $nights = 0;
        try {
            if ($request->filled(['check_in', 'check_out'])) {
                $nights = (int) Carbon::parse($request->input('check_in'))
                    ->diffInDays(Carbon::parse($request->input('check_out')), false);
            }
        } catch (\Throwable) {
            $nights = 0;
        }

        $rules = [
            'room_type' => ['required', Rule::in(array_keys(self::ROOMS))],
            'guests'    => ['required', 'integer', 'min:1', 'max:' . ($room['capacity'] ?? 10)],
            'check_in'  => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'addons'    => ['nullable', 'array'],
            'addons.*'  => ['distinct', Rule::in(array_keys(self::ADDONS))],
            'package'   => ['required', Rule::in(array_keys(self::PACKAGES))],
            'agree_terms'  => ['accepted'],
            'agree_policy' => ['accepted'],
        ];

        $messages = [
            'room_type.required'       => 'Please select a room type.',
            'room_type.in'             => 'Please select a valid room type.',
            'guests.required'          => 'Please enter the number of guests.',
            'guests.integer'           => 'Number of guests must be a whole number.',
            'guests.min'               => 'There must be at least 1 guest.',
            'guests.max'               => 'This room can only accommodate up to :max guests.',
            'check_in.required'        => 'Please choose a check-in date.',
            'check_in.date'            => 'Please enter a valid check-in date.',
            'check_in.after_or_equal'  => 'Check-in date cannot be in the past.',
            'check_out.required'       => 'Please choose a check-out date.',
            'check_out.date'           => 'Please enter a valid check-out date.',
            'check_out.after'          => 'Check-out date must be after the check-in date.',
            'addons.*.in'              => 'Please select a valid add-on.',
            'addons.*.distinct'        => 'An add-on was selected more than once.',
            'package.required'         => 'Please choose a package (or None).',
            'package.in'               => 'Please choose a valid package.',
            'agree_terms.accepted'     => 'Please agree to the Privacy & Policy Terms.',
            'agree_policy.accepted'    => 'Please agree to the General Policy.',
        ];

        foreach (self::ADDONS as $code => $addon) {
            $isSelected = in_array($code, $selectedAddons, true);

            foreach ($addon['fields'] as $field => $label) {
                $name = "{$code}_{$field}";
                $rules[$name] = [Rule::requiredIf($isSelected), 'nullable', 'integer', 'min:1'];

                $messages["{$name}.required"] = "Please enter the number of " . strtolower($label) . " for {$addon['label']}.";
                $messages["{$name}.integer"]  = "{$addon['label']} {$label} must be a whole number.";
                $messages["{$name}.min"]      = "{$addon['label']} {$label} must be at least 1.";

                if ($field === 'guests') {
                    $rules[$name][] = 'lte:guests';
                    $messages["{$name}.lte"] = "{$addon['label']} guests cannot be more than the guests in your booking.";
                }

                if ($field === 'days' && $nights > 0) {
                    $rules[$name][] = "max:{$nights}";
                    $messages["{$name}.max"] = "{$addon['label']} days cannot be more than your number of nights (:max).";
                }

                if ($field === 'trips') {
                    $rules[$name][] = 'max:2';
                    $messages["{$name}.max"] = "{$addon['label']} is limited to 2 trips (arrival and departure).";
                }
            }
        }

        $validated = $request->validate($rules, $messages);

        // Recompute the total on the server (never trust the price shown by JavaScript)
        $room   = self::ROOMS[$validated['room_type']];
        $nights = (int) Carbon::parse($validated['check_in'])->diffInDays(Carbon::parse($validated['check_out']));
        $total  = $room['price'] * $nights;

        foreach ($validated['addons'] ?? [] as $code) {
            $qty = 1;
            foreach (array_keys(self::ADDONS[$code]['fields']) as $field) {
                $qty *= (int) $validated["{$code}_{$field}"];
            }
            $total += self::ADDONS[$code]['price'] * $qty;
        }

        $total += self::PACKAGES[$validated['package']]['price'];

        // TODO: save once your reservations table is ready, e.g.
        // Reservation::create([...$validated, 'user_id' => $request->user()->id, 'total' => $total]);

        // Details shown on the "Thank you" page
        $summary = [
            'name'      => $request->user()->name,
            'room'      => $room['name'],
            'guests'    => (int) $validated['guests'],
            'check_in'  => Carbon::parse($validated['check_in'])->format('M j, Y'),
            'check_out' => Carbon::parse($validated['check_out'])->format('M j, Y'),
            'nights'    => $nights,
            'amenities' => $room['amenities'],
            'addons'    => array_map(fn ($code) => self::ADDONS[$code]['label'], $validated['addons'] ?? []),
            'package'   => $validated['package'] === 'none' ? null : self::PACKAGES[$validated['package']]['label'],
            'total'     => $total,
        ];

        return redirect()->route('reservation.confirmed')->with('reservation', $summary);
    }

    public function confirmed()
    {
        $reservation = session('reservation');
        if (! $reservation) {
            return redirect()->route('reservation.create');
        }

        return view('customer.reservations.ReservationConfirmed', ['reservation' => $reservation]);
    }
}