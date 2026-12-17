<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use App\Models\Reservation;
use App\Models\User;
use App\Support\AdminActivityLogger;
use App\Support\ReservationTotal;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class EmpReservationController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:Pending,Approved,Declined,Denied,All'],
        ]);

        $search = trim($filters['search'] ?? '');
        $requestedStatus = $filters['status'] ?? 'Pending';
        $dbStatus = $requestedStatus === 'Declined' ? 'Denied' : $requestedStatus;

        $reservations = Reservation::query()
            ->with(['user', 'accommodation'])
            ->when($dbStatus !== 'All', fn ($query) => $query->where('reservation_status', $dbStatus))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->whereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('full_name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                        ->orWhereHas('accommodation', function ($accommodationQuery) use ($search) {
                            $accommodationQuery->where('accommodation_name', 'like', "%{$search}%");
                        });

                    if (ctype_digit($search)) {
                        $query->orWhere('reservation_id', (int) $search);
                    }
                });
            })
            ->latest('reservation_id')
            ->paginate(6)
            ->withQueryString();

        $counts = [
            'Pending' => Reservation::where('reservation_status', 'Pending')->count(),
            'Approved' => Reservation::where('reservation_status', 'Approved')->count(),
            'Declined' => Reservation::where('reservation_status', 'Denied')->count(),
            'All' => Reservation::count(),
        ];

        $accommodations = Accommodation::orderBy('accommodation_name')->get();

        return view('employee.reservations', compact(
            'reservations',
            'counts',
            'requestedStatus',
            'accommodations',
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'accommodation_id' => ['required', 'integer', 'exists:accommodations,accommodation_id'],
            'check_in_date' => ['required', 'date'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:100'],
            'reservation_status' => ['required', 'in:Pending,Approved,Declined,Denied'],
        ]);
        $this->ensureCustomerEmail($validated['customer_email']);

        $status = $validated['reservation_status'] === 'Declined' ? 'Denied' : $validated['reservation_status'];
        $accommodation = Accommodation::findOrFail($validated['accommodation_id']);

        if ($validated['guest_count'] > $accommodation->capacity) {
            return back()
                ->withErrors([
                    'guest_count' => "This accommodation can host up to {$accommodation->capacity} guests.",
                ])
                ->withInput();
        }

        $checkIn = Carbon::parse($validated['check_in_date']);
        $checkOut = Carbon::parse($validated['check_out_date']);
        $nights = max(1, $checkIn->diffInDays($checkOut));
        $totalPrice = (float) $accommodation->price_per_night * $nights;
        ReservationTotal::assertFits($totalPrice, 'check_out_date');

        $reservation = DB::transaction(function () use ($validated, $accommodation, $totalPrice, $status) {
            $customer = User::where('email', $validated['customer_email'])->first();

            if (! $customer) {
                $usernameBase = Str::slug(Str::before($validated['customer_email'], '@'));
                $username = $usernameBase ?: 'guest';
                $suffix = 1;

                while (User::where('username', $username)->exists()) {
                    $username = "{$usernameBase}{$suffix}";
                    $suffix++;
                }

                $customer = User::create([
                    'full_name' => $validated['customer_name'],
                    'username' => $username,
                    'email' => $validated['customer_email'],
                    'password' => Hash::make(Str::random(32)),
                    'role' => User::ROLE_CUSTOMER,
                ]);
            } else {
                $customer->update(['full_name' => $validated['customer_name']]);
            }

            return Reservation::create([
                'user_id' => $customer->user_id,
                'accommodation_id' => $accommodation->accommodation_id,
                'check_in_date' => $validated['check_in_date'],
                'check_out_date' => $validated['check_out_date'],
                'guest_count' => $validated['guest_count'],
                'total_price' => $totalPrice,
                'reservation_status' => $status,
            ]);
        });

        AdminActivityLogger::record(
            "Added reservation #{$reservation->reservation_id} for {$validated['customer_name']}",
        );

        return redirect()
            ->route('employee.reservations.index', ['status' => 'Pending'])
            ->with('status', 'Reservation added successfully.');
    }

    public function update(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'accommodation_id' => ['required', 'integer', 'exists:accommodations,accommodation_id'],
            'check_in_date' => ['required', 'date'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:100'],
            'reservation_status' => ['required', 'in:Pending,Approved,Declined,Denied'],
        ]);
        $this->ensureCustomerEmail($validated['customer_email']);

        $status = $validated['reservation_status'] === 'Declined' ? 'Denied' : $validated['reservation_status'];
        $accommodation = Accommodation::findOrFail($validated['accommodation_id']);

        if ($validated['guest_count'] > $accommodation->capacity) {
            return back()
                ->withErrors([
                    'guest_count' => "This accommodation can host up to {$accommodation->capacity} guests.",
                ])
                ->withInput();
        }

        $checkIn = Carbon::parse($validated['check_in_date']);
        $checkOut = Carbon::parse($validated['check_out_date']);
        $nights = max(1, $checkIn->diffInDays($checkOut));
        $totalPrice = (float) $accommodation->price_per_night * $nights;
        ReservationTotal::assertFits($totalPrice, 'check_out_date');

        DB::transaction(function () use ($validated, $reservation, $accommodation, $totalPrice, $status) {
            $customer = User::where('email', $validated['customer_email'])->first();

            if (! $customer) {
                $usernameBase = Str::slug(Str::before($validated['customer_email'], '@'));
                $username = $usernameBase ?: 'guest';
                $suffix = 1;

                while (User::where('username', $username)->exists()) {
                    $username = "{$usernameBase}{$suffix}";
                    $suffix++;
                }

                $customer = User::create([
                    'full_name' => $validated['customer_name'],
                    'username' => $username,
                    'email' => $validated['customer_email'],
                    'password' => Hash::make(Str::random(32)),
                    'role' => User::ROLE_CUSTOMER,
                ]);
            } else {
                $customer->update(['full_name' => $validated['customer_name']]);
            }

            $reservation->update([
                'user_id' => $customer->user_id,
                'accommodation_id' => $accommodation->accommodation_id,
                'check_in_date' => $validated['check_in_date'],
                'check_out_date' => $validated['check_out_date'],
                'guest_count' => $validated['guest_count'],
                'total_price' => $totalPrice,
                'reservation_status' => $status,
            ]);
        });

        AdminActivityLogger::record(
            "Updated reservation #{$reservation->reservation_id}",
        );

        return redirect()
            ->route('employee.reservations.index', ['status' => 'Pending'])
            ->with('status', 'Reservation updated successfully.');
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Approved,Declined,Denied'],
        ]);

        $dbStatus = $validated['status'] === 'Declined' ? 'Denied' : $validated['status'];
        abort_unless($reservation->reservation_status === 'Pending', 409, 'Only pending reservations can be reviewed.');
        $reservation->update(['reservation_status' => $dbStatus]);

        AdminActivityLogger::record(
            "{$dbStatus} reservation #{$reservation->reservation_id}",
        );

        return redirect()
            ->route('employee.reservations.index', ['status' => 'Pending'])
            ->with('status', 'Reservation status updated successfully.');
    }

    public function destroy(Reservation $reservation)
    {
        $reservationId = $reservation->reservation_id;
        $reservation->delete();

        AdminActivityLogger::record("Deleted reservation #{$reservationId}");

        return redirect()
            ->route('employee.reservations.index', ['status' => 'Pending'])
            ->with('status', 'Reservation deleted successfully.');
    }

    private function ensureCustomerEmail(string $email): void
    {
        $account = User::where('email', $email)->first();

        if ($account && ! $account->isCustomer()) {
            throw ValidationException::withMessages([
                'customer_email' => 'This email belongs to a non-customer account.',
            ]);
        }
    }
}