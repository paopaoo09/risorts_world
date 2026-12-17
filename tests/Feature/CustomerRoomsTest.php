<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class CustomerRoomsTest extends TestCase
{
    use RefreshDatabase;

    public function test_room_page_lists_available_database_rooms_for_the_selected_dates(): void
    {
        $checkIn = Carbon::today()->addDays(30);
        $checkOut = $checkIn->copy()->addDays(2);
        $customer = User::factory()->create();
        $availableRoom = $this->createRoom('Cove Standard Room', 2);
        $bookedRoom = $this->createRoom('Booked Deluxe Room', 2);
        $smallRoom = $this->createRoom('Small Family Room', 1);
        $this->createRoom('Maintenance Room', 2, 'Unavailable');

        Reservation::create([
            'user_id' => $customer->user_id,
            'accommodation_id' => $bookedRoom->accommodation_id,
            'check_in_date' => $checkIn->toDateString(),
            'check_out_date' => $checkOut->toDateString(),
            'total_price' => 7000,
            'reservation_status' => 'Pending',
        ]);

        $response = $this->get(route('rooms.index', [
            'check_in' => $checkIn->toDateString(),
            'check_out' => $checkOut->toDateString(),
            'guests' => 2,
        ]));

        $response->assertOk()
            ->assertSee('Cove Standard Room')
            ->assertSee('Reserve this room')
            ->assertDontSee('Booked Deluxe Room')
            ->assertDontSee('Small Family Room')
            ->assertDontSee('Maintenance Room')
            ->assertSee('accommodation_id=' . $availableRoom->accommodation_id);
    }

    private function createRoom(string $name, int $capacity, string $status = 'Available'): Accommodation
    {
        return Accommodation::create([
            'accommodation_name' => $name,
            'accommodation_type' => 'Room',
            'description' => 'A peaceful room with a view of the cove.',
            'capacity' => $capacity,
            'price_per_night' => 3500,
            'availability_status' => $status,
        ]);
    }
}
