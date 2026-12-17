<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminReservationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_filter_pending_reservations(): void
    {
        $customer = User::factory()->create();
        $accommodation = Accommodation::create([
            'accommodation_name' => 'Broom Broom',
            'accommodation_type' => 'Room',
            'description' => 'A comfortable room.',
            'capacity' => 2,
            'price_per_night' => 7500,
            'availability_status' => 'Available',
        ]);

        Reservation::create([
            'user_id' => $customer->user_id,
            'accommodation_id' => $accommodation->accommodation_id,
            'check_in_date' => '2026-11-08',
            'check_out_date' => '2026-11-11',
            'total_price' => 25500,
            'reservation_status' => 'Pending',
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.reservations.index', ['status' => 'Pending']))
            ->assertOk()
            ->assertSee('Broom Broom')
            ->assertSee('Pending');
    }

    public function test_admin_can_approve_a_reservation(): void
    {
        $customer = User::factory()->create();
        $accommodation = Accommodation::create([
            'accommodation_name' => 'Broom Broom',
            'accommodation_type' => 'Room',
            'description' => 'A comfortable room.',
            'capacity' => 2,
            'price_per_night' => 7500,
            'availability_status' => 'Available',
        ]);
        $reservation = Reservation::create([
            'user_id' => $customer->user_id,
            'accommodation_id' => $accommodation->accommodation_id,
            'check_in_date' => '2026-11-08',
            'check_out_date' => '2026-11-11',
            'total_price' => 25500,
            'reservation_status' => 'Pending',
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->patch(route('admin.reservations.update-status', $reservation), [
                'status' => 'Approved',
            ])
            ->assertRedirect(route('admin.reservations.index', ['status' => 'Pending']));

        $this->assertDatabaseHas('reservations', [
            'reservation_id' => $reservation->reservation_id,
            'reservation_status' => 'Approved',
        ]);
        $this->assertDatabaseHas('logs', [
            'action' => 'Approved reservation #1',
        ]);
    }

    public function test_admin_can_add_a_reservation(): void
    {
        $accommodation = Accommodation::create([
            'accommodation_name' => 'Broom Broom',
            'accommodation_type' => 'Room',
            'description' => 'A comfortable room.',
            'capacity' => 4,
            'price_per_night' => 7500,
            'availability_status' => 'Available',
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.reservations.store'), [
                'customer_name' => 'Maria Santos',
                'customer_email' => 'maria@example.com',
                'accommodation_id' => $accommodation->accommodation_id,
                'check_in_date' => '2026-11-08',
                'check_out_date' => '2026-11-11',
                'guest_count' => 2,
                'reservation_status' => 'Pending',
            ])
            ->assertRedirect(route('admin.reservations.index', ['status' => 'Pending']));

        $this->assertDatabaseHas('reservations', [
            'guest_count' => 2,
            'total_price' => 22500,
            'reservation_status' => 'Pending',
        ]);
        $this->assertDatabaseHas('users', [
            'full_name' => 'Maria Santos',
            'email' => 'maria@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);
        $this->assertDatabaseHas('logs', [
            'action' => 'Added reservation #1 for Maria Santos',
        ]);
    }

    public function test_admin_cannot_save_a_reservation_total_above_the_database_limit(): void
    {
        $accommodation = Accommodation::create([
            'accommodation_name' => 'High-value Room',
            'accommodation_type' => 'Room',
            'description' => 'A room for total-boundary testing.',
            'capacity' => 2,
            'price_per_night' => 60000000,
            'availability_status' => 'Available',
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.reservations.store'), [
                'customer_name' => 'Maria Santos',
                'customer_email' => 'maria@example.com',
                'accommodation_id' => $accommodation->accommodation_id,
                'check_in_date' => '2027-01-15',
                'check_out_date' => '2027-01-17',
                'guest_count' => 2,
                'reservation_status' => 'Pending',
            ])
            ->assertSessionHasErrors('check_out_date');

        $this->assertDatabaseCount('reservations', 0);
    }

    public function test_admin_can_delete_a_reservation(): void
    {
        $customer = User::factory()->create();
        $accommodation = Accommodation::create([
            'accommodation_name' => 'Broom Broom',
            'accommodation_type' => 'Room',
            'description' => 'A comfortable room.',
            'capacity' => 2,
            'price_per_night' => 7500,
            'availability_status' => 'Available',
        ]);
        $reservation = Reservation::create([
            'user_id' => $customer->user_id,
            'accommodation_id' => $accommodation->accommodation_id,
            'check_in_date' => '2026-11-08',
            'check_out_date' => '2026-11-11',
            'guest_count' => 2,
            'total_price' => 22500,
            'reservation_status' => 'Pending',
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->delete(route('admin.reservations.destroy', $reservation))
            ->assertRedirect(route('admin.reservations.index', ['status' => 'Pending']));

        $this->assertDatabaseMissing('reservations', [
            'reservation_id' => $reservation->reservation_id,
        ]);
        $this->assertDatabaseHas('logs', [
            'action' => 'Deleted reservation #1',
        ]);
    }

    public function test_admin_can_edit_a_reservation(): void
    {
        $customer = User::factory()->create();
        $accommodation = Accommodation::create([
            'accommodation_name' => 'Broom Broom',
            'accommodation_type' => 'Room',
            'description' => 'A comfortable room.',
            'capacity' => 4,
            'price_per_night' => 7500,
            'availability_status' => 'Available',
        ]);
        $reservation = Reservation::create([
            'user_id' => $customer->user_id,
            'accommodation_id' => $accommodation->accommodation_id,
            'check_in_date' => '2026-11-08',
            'check_out_date' => '2026-11-11',
            'guest_count' => 2,
            'total_price' => 22500,
            'reservation_status' => 'Pending',
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->patch(route('admin.reservations.update', $reservation), [
                'customer_name' => 'Maria Santos',
                'customer_email' => 'maria@example.com',
                'accommodation_id' => $accommodation->accommodation_id,
                'check_in_date' => '2026-11-10',
                'check_out_date' => '2026-11-13',
                'guest_count' => 3,
                'reservation_status' => 'Approved',
            ])
            ->assertRedirect(route('admin.reservations.index', ['status' => 'Pending']));

        $this->assertDatabaseHas('reservations', [
            'reservation_id' => $reservation->reservation_id,
            'guest_count' => 3,
            'total_price' => 22500,
            'reservation_status' => 'Approved',
        ]);
        $this->assertDatabaseHas('users', [
            'full_name' => 'Maria Santos',
            'email' => 'maria@example.com',
        ]);
        $this->assertDatabaseHas('logs', [
            'action' => 'Updated reservation #1',
        ]);
    }
}
