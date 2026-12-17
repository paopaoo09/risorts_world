<?php

namespace Tests\Feature;

use App\Models\Amenity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerAmenitiesTest extends TestCase
{
    use RefreshDatabase;

    public function test_amenities_page_lists_database_amenities_and_links_to_rooms(): void
    {
        Amenity::create([
            'amenity_name' => 'Spa Massage',
            'description' => 'A relaxing massage by the sea.',
            'price_per_use' => 500,
        ]);
        Amenity::create([
            'amenity_name' => 'Kayak Rental',
            'description' => 'Paddle along the cove.',
            'price_per_use' => 700,
        ]);

        $response = $this->get(route('amenities.index'));

        $response->assertOk()
            ->assertSee('Spa Massage')
            ->assertSee('A relaxing massage by the sea.')
            ->assertSee('₱500 per use')
            ->assertSee('Kayak Rental')
            ->assertSee('₱700 per use')
            ->assertSee(route('rooms.index'), false);
    }

    public function test_amenities_page_shows_a_friendly_empty_state(): void
    {
        $this->get(route('amenities.index'))
            ->assertOk()
            ->assertSee('Amenities are being prepared')
            ->assertSee('Discover Your Rooms');
    }
}
