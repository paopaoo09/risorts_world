<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_signed_in_customer_can_sign_out_from_the_navigation(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('class="nav-logout" aria-label="Sign out" title="Sign out"', false)
            ->assertSee('<svg viewBox="0 0 24 24" aria-hidden="true">', false)
            ->assertSee(route('logout'), false);

        $this->post(route('logout'))->assertRedirect();

        $this->assertGuest();
    }

    public function test_guest_sees_login_instead_of_sign_out(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Login')
            ->assertDontSee('Sign out');
    }

    public function test_google_sign_in_and_sign_up_buttons_have_a_visible_label(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('auth-btn-secondary', false)
            ->assertSee('Sign in with Google');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('auth-btn-secondary', false)
            ->assertSee('Sign up with Google');
    }
}
