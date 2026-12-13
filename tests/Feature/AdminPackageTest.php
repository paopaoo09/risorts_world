<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\Amenity;
use App\Models\Package;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPackageTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_and_search_packages(): void
    {
        Package::create([
            'package_name' => 'Weekend Escape',
            'description' => 'A relaxing weekend stay.',
            'price' => 14500,
            'inclusion_details' => "2 nights, Garden Cottage\n2 nights, Garden Cottage",
        ]);

        Package::create([
            'package_name' => 'Family Retreat',
            'description' => 'A stay for the whole family.',
            'price' => 22000,
            'inclusion_details' => '3 nights, Family Villa',
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.packages.index', ['search' => 'Weekend']))
            ->assertOk()
            ->assertSee('Weekend Escape')
            ->assertDontSee('Family Retreat');
    }

    public function test_admin_can_add_a_package(): void
    {
        $accommodation = Accommodation::create([
            'accommodation_name' => 'Garden Cottage',
            'accommodation_type' => 'Cottage',
            'description' => 'A quiet cottage.',
            'capacity' => 4,
            'price_per_night' => 6000,
            'availability_status' => 'Available',
        ]);
        $amenity = Amenity::create([
            'amenity_name' => 'Swimming Pool Access',
            'description' => 'Full-day access.',
            'price_per_use' => 25500,
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.packages.store'), [
                'package_name' => 'Weekend Escape',
                'price' => 14500,
                'accommodation_id' => $accommodation->accommodation_id,
                'amenity_ids' => [$amenity->amenity_id],
            ])
            ->assertRedirect(route('admin.packages.index'));

        $this->assertDatabaseHas('packages', [
            'package_name' => 'Weekend Escape',
            'price' => 14500,
            'inclusion_details' => "Garden Cottage\nSwimming Pool Access",
        ]);
        $this->assertDatabaseHas('logs', [
            'action' => 'Added package: Weekend Escape',
        ]);
    }

    public function test_admin_can_delete_a_package(): void
    {
        $package = Package::create([
            'package_name' => 'Weekend Escape',
            'description' => 'A relaxing weekend stay.',
            'price' => 14500,
            'inclusion_details' => 'Garden Cottage',
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->delete(route('admin.packages.destroy', $package))
            ->assertRedirect(route('admin.packages.index'));

        $this->assertDatabaseMissing('packages', [
            'package_id' => $package->package_id,
        ]);
        $this->assertDatabaseHas('logs', [
            'action' => 'Deleted package: Weekend Escape',
        ]);
    }

    public function test_admin_can_edit_a_package(): void
    {
        $accommodation = Accommodation::create([
            'accommodation_name' => 'Garden Cottage',
            'accommodation_type' => 'Cottage',
            'description' => 'A quiet cottage.',
            'capacity' => 4,
            'price_per_night' => 6000,
            'availability_status' => 'Available',
        ]);
        $amenity = Amenity::create([
            'amenity_name' => 'Swimming Pool Access',
            'description' => 'Full-day access.',
            'price_per_use' => 25500,
        ]);
        $package = Package::create([
            'package_name' => 'Weekend Escape',
            'description' => 'A relaxing weekend stay.',
            'price' => 14500,
            'inclusion_details' => 'Garden Cottage',
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->patch(route('admin.packages.update', $package), [
                'package_name' => 'Weekend Escape Plus',
                'price' => 16000,
                'accommodation_id' => $accommodation->accommodation_id,
                'amenity_ids' => [$amenity->amenity_id],
            ])
            ->assertRedirect(route('admin.packages.index'));

        $this->assertDatabaseHas('packages', [
            'package_id' => $package->package_id,
            'package_name' => 'Weekend Escape Plus',
            'price' => 16000,
            'inclusion_details' => "Garden Cottage\nSwimming Pool Access",
        ]);
        $this->assertDatabaseHas('logs', [
            'action' => 'Updated package: Weekend Escape Plus',
        ]);
    }
}
