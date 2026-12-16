<?php

namespace Tests\Feature;

use App\Models\Amenity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAmenityTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_and_search_amenities(): void
    {
        Amenity::create([
            'amenity_name' => 'Swimming Pool Access',
            'description' => 'Full-day access to the main pool.',
            'price_per_use' => 25500,
        ]);

        Amenity::create([
            'amenity_name' => 'Spa Session',
            'description' => 'One-hour massage session.',
            'price_per_use' => 1800,
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.amenities.index', ['search' => 'Swimming']))
            ->assertOk()
            ->assertSee('Swimming Pool Access')
            ->assertDontSee('Spa Session');
    }

    public function test_admin_can_add_an_amenity(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.amenities.store'), [
                'amenity_name' => 'Kayak Rental',
                'description' => 'One-hour kayak rental.',
                'price_per_use' => 750,
            ])
            ->assertRedirect(route('admin.amenities.index'));

        $this->assertDatabaseHas('amenities', [
            'amenity_name' => 'Kayak Rental',
            'price_per_use' => 750,
        ]);
        $this->assertDatabaseHas('logs', [
            'action' => 'Added amenity: Kayak Rental',
        ]);
    }

    public function test_admin_can_delete_an_amenity(): void
    {
        $amenity = Amenity::create([
            'amenity_name' => 'Kayak Rental',
            'description' => 'One-hour kayak rental.',
            'price_per_use' => 750,
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->delete(route('admin.amenities.destroy', $amenity))
            ->assertRedirect(route('admin.amenities.index'));

        $this->assertDatabaseMissing('amenities', [
            'amenity_id' => $amenity->amenity_id,
        ]);
        $this->assertDatabaseHas('logs', [
            'action' => 'Deleted amenity: Kayak Rental',
        ]);
    }

    public function test_admin_can_edit_an_amenity(): void
    {
        $amenity = Amenity::create([
            'amenity_name' => 'Kayak Rental',
            'description' => 'One-hour kayak rental.',
            'price_per_use' => 750,
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->patch(route('admin.amenities.update', $amenity), [
                'amenity_name' => 'Kayak Rental Plus',
                'description' => 'Two-hour kayak rental.',
                'price_per_use' => 1200,
            ])
            ->assertRedirect(route('admin.amenities.index'));

        $this->assertDatabaseHas('amenities', [
            'amenity_id' => $amenity->amenity_id,
            'amenity_name' => 'Kayak Rental Plus',
            'price_per_use' => 1200,
        ]);
        $this->assertDatabaseHas('logs', [
            'action' => 'Updated amenity: Kayak Rental Plus',
        ]);
    }
}
