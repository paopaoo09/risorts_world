<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class CustomerDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_room_search_filters_by_guest_capacity_availability_and_overlapping_reservations(): void
    {
        $checkIn = Carbon::today()->addDays(30);
        $checkOut = $checkIn->copy()->addDays(2);
        $customer = User::factory()->create();

        $this->createRoom('Cove Room', 2);
        $boundaryRoom = $this->createRoom('Boundary Room', 2);
        $bookedRoom = $this->createRoom('Booked Room', 2);
        $this->createRoom('Small Room', 1);
        $this->createRoom('Unavailable Room', 2, 'Unavailable');

        Reservation::create([
            'user_id' => $customer->user_id,
            'accommodation_id' => $boundaryRoom->accommodation_id,
            'check_in_date' => $checkIn->copy()->subDays(2)->toDateString(),
            'check_out_date' => $checkIn->toDateString(),
            'total_price' => 10000,
            'reservation_status' => 'Approved',
        ]);
        Reservation::create([
            'user_id' => $customer->user_id,
            'accommodation_id' => $bookedRoom->accommodation_id,
            'check_in_date' => $checkIn->toDateString(),
            'check_out_date' => $checkOut->toDateString(),
            'total_price' => 10000,
            'reservation_status' => 'Pending',
        ]);

        $this->get(route('home', [
            'check_in' => $checkIn->toDateString(),
            'check_out' => $checkOut->toDateString(),
            'guests' => 2,
        ]))
            ->assertOk()
            ->assertSee('Available Rooms')
            ->assertSee('Cove Room')
            ->assertSee('Boundary Room')
            ->assertDontSee('Booked Room')
            ->assertDontSee('Small Room')
            ->assertDontSee('Unavailable Room');
    }

    private function createRoom(string $name, int $capacity, string $status = 'Available'): Accommodation
    {
        return Accommodation::create([
            'accommodation_name' => $name,
            'accommodation_type' => 'Room',
            'description' => 'A comfortable room.',
            'capacity' => $capacity,
            'price_per_night' => 7500,
            'availability_status' => $status,
        ]);
    }
}
