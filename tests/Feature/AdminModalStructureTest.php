<?php

namespace Tests\Feature;

use App\Models\User;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminModalStructureTest extends TestCase
{
    use RefreshDatabase;

    public function test_add_and_edit_modals_are_separate_valid_forms(): void
    {
        $admin = User::factory()->admin()->create();

        $pages = [
            'admin.accommodations.index' => ['addAccommodationModal', 'editAccommodationModal'],
            'admin.amenities.index' => ['addAmenityModal', 'editAmenityModal'],
            'admin.packages.index' => ['addPackageModal', 'editPackageModal'],
            'admin.reservations.index' => ['addReservationModal', 'editReservationModal'],
            'admin.users.index' => ['addUserModal', 'editUserModal'],
        ];

        foreach ($pages as $route => [$addModalId, $editModalId]) {
            $response = $this->actingAs($admin)->get(route($route));
            $response->assertOk();

            $document = new DOMDocument();
            $previousSetting = libxml_use_internal_errors(true);
            $document->loadHTML($response->getContent());
            libxml_clear_errors();
            libxml_use_internal_errors($previousSetting);

            $xpath = new DOMXPath($document);

            $this->assertSame(
                1,
                $xpath->query("//*[@id='{$addModalId}']//form")->length,
                "{$route} add modal must contain exactly one form.",
            );
            $this->assertSame(
                1,
                $xpath->query("//*[@id='{$editModalId}']//form")->length,
                "{$route} edit modal must contain exactly one form.",
            );
            $this->assertSame(
                0,
                $xpath->query("//*[@id='{$addModalId}']//*[@id='{$editModalId}']")->length,
                "{$route} edit modal must not be nested inside the add modal.",
            );
        }
    }
}
