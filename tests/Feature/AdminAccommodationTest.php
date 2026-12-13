<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccommodationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_add_an_accommodation(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.accommodations.store'), [
                'accommodation_name' => 'Seaview Villa',
                'accommodation_type' => 'Villa',
                'capacity' => 6,
                'price_per_night' => 12400,
                'availability_status' => 'Available',
                'description' => 'A spacious seaside villa.',
            ])
            ->assertRedirect(route('admin.accommodations.index'));

        $this->assertDatabaseHas('accommodations', [
            'accommodation_name' => 'Seaview Villa',
            'accommodation_type' => 'Villa',
            'capacity' => 6,
            'availability_status' => 'Available',
        ]);
        $this->assertDatabaseHas('logs', [
            'action' => 'Added accommodation: Seaview Villa',
        ]);
    }

    public function test_admin_can_delete_an_accommodation(): void
    {
        $accommodation = Accommodation::create([
            'accommodation_name' => 'Seaview Villa',
            'accommodation_type' => 'Villa',
            'description' => 'A spacious seaside villa.',
            'capacity' => 6,
            'price_per_night' => 12400,
            'availability_status' => 'Available',
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->delete(route('admin.accommodations.destroy', $accommodation))
            ->assertRedirect(route('admin.accommodations.index'));

        $this->assertDatabaseMissing('accommodations', [
            'accommodation_id' => $accommodation->accommodation_id,
        ]);
        $this->assertDatabaseHas('logs', [
            'action' => 'Deleted accommodation: Seaview Villa',
        ]);
    }

    public function test_admin_can_edit_an_accommodation(): void
    {
        $accommodation = Accommodation::create([
            'accommodation_name' => 'Seaview Villa',
            'accommodation_type' => 'Villa',
            'description' => 'A spacious seaside villa.',
            'capacity' => 6,
            'price_per_night' => 12400,
            'availability_status' => 'Available',
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->patch(route('admin.accommodations.update', $accommodation), [
                'accommodation_name' => 'Sunset Villa',
                'accommodation_type' => 'Villa',
                'capacity' => 8,
                'price_per_night' => 15000,
                'availability_status' => 'Pending',
                'description' => 'Updated description.',
            ])
            ->assertRedirect(route('admin.accommodations.index'));

        $this->assertDatabaseHas('accommodations', [
            'accommodation_id' => $accommodation->accommodation_id,
            'accommodation_name' => 'Sunset Villa',
            'capacity' => 8,
            'availability_status' => 'Pending',
        ]);
        $this->assertDatabaseHas('logs', [
            'action' => 'Updated accommodation: Sunset Villa',
        ]);
    }
}
