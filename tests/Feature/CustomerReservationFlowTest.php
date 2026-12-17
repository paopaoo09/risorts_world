<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class CustomerReservationFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_reviews_reservation_before_it_is_saved_and_then_confirms_it(): void
    {
        $customer = User::factory()->create();
        $room = Accommodation::create([
            'accommodation_name' => 'Cove Standard Room',
            'accommodation_type' => 'Room',
            'description' => 'A quiet room overlooking the cove.',
            'capacity' => 2,
            'price_per_night' => 3500,
            'availability_status' => 'Available',
        ]);
        $checkIn = Carbon::today()->addDays(30);
        $checkOut = $checkIn->copy()->addDays(2);

        $this->actingAs($customer)
            ->get(route('reservation.create', [
                'accommodation_id' => $room->accommodation_id,
                'check_in' => $checkIn->toDateString(),
                'check_out' => $checkOut->toDateString(),
                'guests' => 2,
            ]))
            ->assertOk()
            ->assertSee('Reservation Form')
            ->assertSee('Cove Standard Room');

        $this->post(route('reservation.store'), [
            'accommodation_id' => $room->accommodation_id,
            'guests' => 2,
            'check_in' => $checkIn->toDateString(),
            'check_out' => $checkOut->toDateString(),
            'package' => 'family',
        ])->assertRedirect(route('reservation.confirmed'));

        $this->assertDatabaseCount('reservations', 0);
        $this->get(route('reservation.confirmed'))
            ->assertOk()
            ->assertSee('Review your stay')
            ->assertSee('Cove Standard Room')
            ->assertSee('Confirm Reservation')
            ->assertSee('₱12,000');

        $this->post(route('reservation.confirm'), [
            'agree_terms' => '1',
            'agree_policy' => '1',
        ])->assertRedirect();

        $reservation = Reservation::query()->firstOrFail();
        $this->assertDatabaseHas('reservations', [
            'reservation_id' => $reservation->reservation_id,
            'user_id' => $customer->user_id,
            'accommodation_id' => $room->accommodation_id,
            'guest_count' => 2,
            'total_price' => 12000,
            'reservation_status' => 'Pending',
        ]);

        $this->get(route('reservation.receipt', $reservation))
            ->assertOk()
            ->assertSee('Reservation Received')
            ->assertSee('Reservation #' . $reservation->reservation_id)
            ->assertSee('Cove Standard Room');
    }

    public function test_confirmation_rechecks_room_availability_before_saving(): void
    {
        $customer = User::factory()->create();
        $room = Accommodation::create([
            'accommodation_name' => 'Cove Standard Room',
            'accommodation_type' => 'Room',
            'description' => 'A quiet room overlooking the cove.',
            'capacity' => 2,
            'price_per_night' => 3500,
            'availability_status' => 'Available',
        ]);
        $checkIn = Carbon::today()->addDays(30);
        $checkOut = $checkIn->copy()->addDays(2);

        $this->actingAs($customer)->post(route('reservation.store'), [
            'accommodation_id' => $room->accommodation_id,
            'guests' => 2,
            'check_in' => $checkIn->toDateString(),
            'check_out' => $checkOut->toDateString(),
            'package' => 'none',
        ])->assertRedirect(route('reservation.confirmed'));

        Reservation::create([
            'user_id' => User::factory()->create()->user_id,
            'accommodation_id' => $room->accommodation_id,
            'check_in_date' => $checkIn->toDateString(),
            'check_out_date' => $checkOut->toDateString(),
            'total_price' => 7000,
            'reservation_status' => 'Approved',
        ]);

        $this->post(route('reservation.confirm'), [
            'agree_terms' => '1',
            'agree_policy' => '1',
        ])->assertSessionHasErrors('reservation');

        $this->assertDatabaseCount('reservations', 1);
    }

    public function test_customer_cannot_continue_with_a_total_above_the_database_limit(): void
    {
        $customer = User::factory()->create();
        $room = Accommodation::create([
            'accommodation_name' => 'High-value Room',
            'accommodation_type' => 'Room',
            'description' => 'A room for total-boundary testing.',
            'capacity' => 2,
            'price_per_night' => 60000000,
            'availability_status' => 'Available',
        ]);
        $checkIn = Carbon::today()->addDays(30);
        $checkOut = $checkIn->copy()->addDays(2);

        $this->actingAs($customer)
            ->post(route('reservation.store'), [
                'accommodation_id' => $room->accommodation_id,
                'guests' => 2,
                'check_in' => $checkIn->toDateString(),
                'check_out' => $checkOut->toDateString(),
                'package' => 'none',
            ])
            ->assertSessionHasErrors('check_out');

        $this->assertDatabaseCount('reservations', 0);
        $this->assertFalse(session()->has('reservation_draft'));
    }

    public function test_customer_reservation_page_is_scoped_and_can_filter_by_status(): void
    {
        $customer = User::factory()->create();
        $otherCustomer = User::factory()->create();
        $room = Accommodation::create([
            'accommodation_name' => 'Cove Standard Room',
            'accommodation_type' => 'Room',
            'description' => 'A quiet room overlooking the cove.',
            'capacity' => 2,
            'price_per_night' => 3500,
            'availability_status' => 'Available',
        ]);

        $pending = $this->createReservation($customer, $room, 'Pending');
        $approved = $this->createReservation($customer, $room, 'Approved');
        $declined = $this->createReservation($customer, $room, 'Denied');
        $private = $this->createReservation($otherCustomer, $room, 'Pending');

        $this->actingAs($customer)
            ->get(route('customer.reservations.index'))
            ->assertOk()
            ->assertSee('My Reservations')
            ->assertSee('Reservation #' . $pending->reservation_id)
            ->assertSee('Reservation #' . $approved->reservation_id)
            ->assertSee('Reservation #' . $declined->reservation_id)
            ->assertDontSee('Reservation #' . $private->reservation_id)
            ->assertSee(route('customer.reservations.index'), false);

        $this->get(route('customer.reservations.index', ['status' => 'Approved']))
            ->assertOk()
            ->assertSee('Reservation #' . $approved->reservation_id)
            ->assertDontSee('Reservation #' . $pending->reservation_id)
            ->assertDontSee('Reservation #' . $declined->reservation_id)
            ->assertDontSee('Reservation #' . $private->reservation_id);

        $this->get(route('customer.reservations.index', ['status' => 'Declined']))
            ->assertOk()
            ->assertSee('Reservation #' . $declined->reservation_id)
            ->assertDontSee('Reservation #' . $pending->reservation_id)
            ->assertDontSee('Reservation #' . $approved->reservation_id);
    }

    public function test_customer_profile_uses_resort_account_layout_and_keeps_settings_forms(): void
    {
        $customer = User::factory()->create([
            'full_name' => 'Alex Cove',
        ]);

        $this->actingAs($customer)
            ->get(route('profile.show'))
            ->assertOk()
            ->assertSee('Your resort account')
            ->assertSee('Welcome back, Alex Cove')
            ->assertSee('Personal information')
            ->assertSee('Update Password')
            ->assertSee('Active sessions');
    }

    public function test_reservation_list_requires_a_customer_account(): void
    {
        $this->get(route('customer.reservations.index'))
            ->assertRedirect(route('login'));

        $employee = User::factory()->employee()->create();

        $this->actingAs($employee)
            ->get(route('customer.reservations.index'))
            ->assertForbidden();
    }

    private function createReservation(User $user, Accommodation $room, string $status): Reservation
    {
        return Reservation::create([
            'user_id' => $user->user_id,
            'accommodation_id' => $room->accommodation_id,
            'check_in_date' => Carbon::today()->addDays(30),
            'check_out_date' => Carbon::today()->addDays(32),
            'guest_count' => 1,
            'total_price' => 7000,
            'reservation_status' => $status,
        ]);
    }
}
