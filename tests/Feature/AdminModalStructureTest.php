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

            $document = new DOMDocument;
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

    public function test_add_user_validation_errors_are_rendered_inside_the_reopened_modal(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.users.index'))
            ->post(route('admin.users.store'), [
                'form_mode' => 'add',
                'full_name' => '',
                'username' => 'new-user',
                'role' => User::ROLE_EMPLOYEE,
                'email' => 'new-user@example.com',
                'password' => 'temporary-password',
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHasErrors('full_name');

        $response = $this->get(route('admin.users.index'))->assertOk();
        $document = new DOMDocument();
        $previousSetting = libxml_use_internal_errors(true);
        $document->loadHTML($response->getContent());
        libxml_clear_errors();
        libxml_use_internal_errors($previousSetting);

        $xpath = new DOMXPath($document);

        $this->assertGreaterThan(
            0,
            $xpath->query("//*[@id='addUserModal']//*[@role='alert']")->length,
        );
    }
}
