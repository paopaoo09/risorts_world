<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\Amenity;
use App\Models\Package;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class EmployeeDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_pages_are_available_but_users_and_logs_pages_are_not(): void
    {
        $employee = User::factory()->employee()->create();

        $this->actingAs($employee);
        $this->assertEmployeeSidebar($this->get(route('employee.dashboard'))->assertOk());
        $this->assertEmployeeSidebar($this->get(route('employee.accommodations.index'))
            ->assertOk()
            ->assertSee('addAccommodationModal')
            ->assertSee('editAccommodationModal')
            ->assertSee('deleteAccommodationModal')
            ->assertSee('accommodation-modal-header')
            ->assertSee('accommodation-delete-body'));
        $this->assertEmployeeSidebar($this->get(route('employee.amenities.index'))
            ->assertOk()
            ->assertSee('addAmenityModal')
            ->assertSee('editAmenityModal')
            ->assertSee('deleteAmenityModal')
            ->assertSee('amenity-modal-header')
            ->assertSee('amenity-delete-body'));
        $this->assertEmployeeSidebar($this->get(route('employee.packages.index'))
            ->assertOk()
            ->assertSee('addPackageModal')
            ->assertSee('editPackageModal')
            ->assertSee('deletePackageModal')
            ->assertSee('package-modal-header')
            ->assertSee('package-delete-body'));
        $this->assertEmployeeSidebar($this->get(route('employee.reservations.index'))->assertOk());
        $this->get(route('admin.users.index'))->assertForbidden();
        $this->get(route('admin.logs.index'))->assertForbidden();

        $this->assertFalse(Route::has('employee.users.index'));
        $this->assertFalse(Route::has('employee.logs.index'));
    }

    private function assertEmployeeSidebar(TestResponse $response): void
    {
        $response->assertSee('aria-label="Employee navigation"', false)
            ->assertSee('offcanvas-lg offcanvas-start', false)
            ->assertSee('id="employeeMenuToggle"', false)
            ->assertSee('id="employeeSidebarMenuToggle"', false)
            ->assertSee('Home')
            ->assertSee('Accommodations')
            ->assertSee('Amenities')
            ->assertSee('Packages')
            ->assertSee('Reservations')
            ->assertSee('Sign Out')
            ->assertDontSee(route('admin.users.index'), false)
            ->assertDontSee(route('admin.logs.index'), false);
    }

    public function test_employee_can_create_update_and_delete_accommodations_amenities_and_packages(): void
    {
        $this->actingAs(User::factory()->employee()->create());

        $this->post(route('employee.accommodations.store'), [
            'accommodation_name' => 'Garden Cottage',
            'accommodation_type' => 'Cottage',
            'capacity' => 4,
            'price_per_night' => 6000,
            'availability_status' => 'Available',
            'description' => 'A quiet cottage.',
        ])->assertRedirect(route('employee.accommodations.index'));

        $accommodation = Accommodation::firstOrFail();
        $this->patch(route('employee.accommodations.update', $accommodation), [
            'accommodation_name' => 'Garden Villa',
            'accommodation_type' => 'Villa',
            'capacity' => 6,
            'price_per_night' => 8000,
            'availability_status' => 'Pending',
            'description' => 'Updated stay.',
        ])->assertRedirect(route('employee.accommodations.index'));
        $this->assertDatabaseHas('accommodations', [
            'accommodation_id' => $accommodation->accommodation_id,
            'accommodation_name' => 'Garden Villa',
            'capacity' => 6,
        ]);
        $this->delete(route('employee.accommodations.destroy', $accommodation))
            ->assertRedirect(route('employee.accommodations.index'));
        $this->assertDatabaseMissing('accommodations', ['accommodation_id' => $accommodation->accommodation_id]);

        $this->post(route('employee.amenities.store'), [
            'amenity_name' => 'Kayak Rental',
            'description' => 'One-hour rental.',
            'price_per_use' => 750,
        ])->assertRedirect(route('employee.amenities.index'));
        $amenity = Amenity::firstOrFail();
        $this->patch(route('employee.amenities.update', $amenity), [
            'amenity_name' => 'Kayak Rental Plus',
            'description' => 'Two-hour rental.',
            'price_per_use' => 1200,
        ])->assertRedirect(route('employee.amenities.index'));
        $this->assertDatabaseHas('amenities', [
            'amenity_id' => $amenity->amenity_id,
            'amenity_name' => 'Kayak Rental Plus',
            'price_per_use' => 1200,
        ]);
        $this->delete(route('employee.amenities.destroy', $amenity))
            ->assertRedirect(route('employee.amenities.index'));
        $this->assertDatabaseMissing('amenities', ['amenity_id' => $amenity->amenity_id]);

        $accommodation = Accommodation::create([
            'accommodation_name' => 'Garden Cottage',
            'accommodation_type' => 'Cottage',
            'description' => 'A quiet cottage.',
            'capacity' => 4,
            'price_per_night' => 6000,
            'availability_status' => 'Available',
        ]);
        $amenity = Amenity::create([
            'amenity_name' => 'Pool Access',
            'description' => 'Pool entry.',
            'price_per_use' => 500,
        ]);
        $this->post(route('employee.packages.store'), [
            'package_name' => 'Weekend Escape',
            'price' => 14500,
            'accommodation_id' => $accommodation->accommodation_id,
            'amenity_ids' => [$amenity->amenity_id],
        ])->assertRedirect(route('employee.packages.index'));
        $package = Package::firstOrFail();
        $this->patch(route('employee.packages.update', $package), [
            'package_name' => 'Weekend Escape Plus',
            'price' => 16000,
            'accommodation_id' => $accommodation->accommodation_id,
            'amenity_ids' => [$amenity->amenity_id],
        ])->assertRedirect(route('employee.packages.index'));
        $this->assertDatabaseHas('packages', [
            'package_id' => $package->package_id,
            'package_name' => 'Weekend Escape Plus',
            'inclusion_details' => "Garden Cottage\nPool Access",
        ]);
        $this->delete(route('employee.packages.destroy', $package))
            ->assertRedirect(route('employee.packages.index'));
        $this->assertDatabaseMissing('packages', ['package_id' => $package->package_id]);
    }

    public function test_employee_can_record_and_review_reservations_in_the_database(): void
    {
        $employee = User::factory()->employee()->create();
        $accommodation = Accommodation::create([
            'accommodation_name' => 'Broom Broom',
            'accommodation_type' => 'Room',
            'description' => 'A comfortable room.',
            'capacity' => 4,
            'price_per_night' => 7500,
            'availability_status' => 'Available',
        ]);

        $this->actingAs($employee)
            ->from(route('employee.reservations.index'))
            ->post(route('employee.reservations.store'), [
                'customer_name' => 'Changed Employee Name',
                'customer_email' => $employee->email,
                'accommodation_id' => $accommodation->accommodation_id,
                'check_in_date' => '2026-11-08',
                'check_out_date' => '2026-11-11',
                'guest_count' => 2,
                'reservation_status' => 'Pending',
            ])
            ->assertSessionHasErrors('customer_email');
        $this->assertDatabaseHas('users', [
            'user_id' => $employee->user_id,
            'full_name' => $employee->full_name,
        ]);
        $this->assertDatabaseCount('reservations', 0);

        $this->actingAs($employee)
            ->post(route('employee.reservations.store'), [
                'customer_name' => 'Maria Santos',
                'customer_email' => 'maria@example.com',
                'accommodation_id' => $accommodation->accommodation_id,
                'check_in_date' => '2026-11-08',
                'check_out_date' => '2026-11-11',
                'guest_count' => 2,
                'reservation_status' => 'Pending',
            ])
            ->assertRedirect(route('employee.reservations.index', ['status' => 'Pending']));

        $reservation = Reservation::firstOrFail();
        $this->assertDatabaseHas('reservations', [
            'reservation_id' => $reservation->reservation_id,
            'guest_count' => 2,
            'total_price' => 22500,
            'reservation_status' => 'Pending',
        ]);
        $this->get(route('employee.reservations.index'))
            ->assertOk()
            ->assertSee('addReservationModal')
            ->assertSee('editReservationModal')
            ->assertSee('deleteReservationModal')
            ->assertSee('reservation-modal-header')
            ->assertSee('reservation-delete-body')
            ->assertSee('reservation-modal-save')
            ->assertSee(route('employee.reservations.update', $reservation), false)
            ->assertSee(route('employee.reservations.destroy', $reservation), false)
            ->assertSee("confirm('Accept this reservation?');", false)
            ->assertSee("confirm('Deny this reservation?');", false);

        $this->patch(route('employee.reservations.updateStatus', $reservation), [
            'status' => 'Approved',
        ])->assertRedirect(route('employee.reservations.index', ['status' => 'Pending']));
        $this->assertDatabaseHas('reservations', [
            'reservation_id' => $reservation->reservation_id,
            'reservation_status' => 'Approved',
        ]);

        $this->get(route('employee.reservations.index', ['status' => 'All']))
            ->assertOk()
            ->assertSee('Reviewed')
            ->assertDontSee("confirm('Accept this reservation?');", false);

        $this->patch(route('employee.reservations.updateStatus', $reservation), [
            'status' => 'Denied',
        ])->assertStatus(409);

        $this->patch(route('employee.reservations.update', $reservation), [
            'customer_name' => 'Maria Updated',
            'customer_email' => 'maria@example.com',
            'accommodation_id' => $accommodation->accommodation_id,
            'check_in_date' => '2026-11-10',
            'check_out_date' => '2026-11-13',
            'guest_count' => 3,
            'reservation_status' => 'Approved',
        ])->assertRedirect(route('employee.reservations.index', ['status' => 'Pending']));
        $this->assertDatabaseHas('reservations', [
            'reservation_id' => $reservation->reservation_id,
            'guest_count' => 3,
            'total_price' => 22500,
            'reservation_status' => 'Approved',
        ]);
        $this->assertDatabaseHas('users', [
            'user_id' => $reservation->user_id,
            'full_name' => 'Maria Updated',
        ]);

        $this->delete(route('employee.reservations.destroy', $reservation))
            ->assertRedirect(route('employee.reservations.index', ['status' => 'Pending']));
        $this->assertDatabaseMissing('reservations', [
            'reservation_id' => $reservation->reservation_id,
        ]);

        $this->assertDatabaseHas('logs', [
            'user_id' => $employee->user_id,
            'action' => "Approved reservation #{$reservation->reservation_id}",
        ]);
        $this->assertDatabaseHas('logs', [
            'user_id' => $employee->user_id,
            'action' => "Updated reservation #{$reservation->reservation_id}",
        ]);
        $this->assertDatabaseHas('logs', [
            'user_id' => $employee->user_id,
            'action' => "Deleted reservation #{$reservation->reservation_id}",
        ]);
    }

    public function test_employee_cannot_save_a_reservation_total_above_the_database_limit(): void
    {
        $employee = User::factory()->employee()->create();
        $accommodation = Accommodation::create([
            'accommodation_name' => 'High-value Room',
            'accommodation_type' => 'Room',
            'description' => 'A room for total-boundary testing.',
            'capacity' => 2,
            'price_per_night' => 60000000,
            'availability_status' => 'Available',
        ]);

        $this->actingAs($employee)
            ->post(route('employee.reservations.store'), [
                'customer_name' => 'Maria Santos',
                'customer_email' => 'maria@example.com',
                'accommodation_id' => $accommodation->accommodation_id,
                'check_in_date' => '2027-01-15',
                'check_out_date' => '2027-01-17',
                'guest_count' => 2,
                'reservation_status' => 'Pending',
                'form_mode' => 'add',
            ])
            ->assertSessionHasErrors('check_out_date');

        $this->assertDatabaseCount('reservations', 0);
    }
}
