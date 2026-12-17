<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\BrandedPasswordResetNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Laravel\Fortify\Features;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_password_link_screen_can_be_rendered(): void
    {
        if (! Features::enabled(Features::resetPasswords())) {
            $this->markTestSkipped('Password updates are not enabled.');
        }

        $response = $this->get('/forgot-password');

        $response->assertStatus(200);
    }

    public function test_reset_password_link_can_be_requested(): void
    {
        if (! Features::enabled(Features::resetPasswords())) {
            $this->markTestSkipped('Password updates are not enabled.');
        }

        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', [
            'email' => $user->email,
        ]);

        Notification::assertSentTo($user, BrandedPasswordResetNotification::class);
    }

    public function test_reset_password_screen_can_be_rendered(): void
    {
        if (! Features::enabled(Features::resetPasswords())) {
            $this->markTestSkipped('Password updates are not enabled.');
        }

        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', [
            'email' => $user->email,
        ]);

        Notification::assertSentTo($user, BrandedPasswordResetNotification::class, function (object $notification) {
            $response = $this->get('/reset-password/'.$notification->token);

            $response->assertStatus(200);

            return true;
        });
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        if (! Features::enabled(Features::resetPasswords())) {
            $this->markTestSkipped('Password updates are not enabled.');
        }

        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', [
            'email' => $user->email,
        ]);

        Notification::assertSentTo($user, BrandedPasswordResetNotification::class, function (object $notification) use ($user) {
            $mail = $notification->toMail($user);
            $html = view($mail->view['html'], $mail->viewData)->render();
            $text = view($mail->view['text'], $mail->viewData)->render();
            parse_str((string) parse_url($mail->viewData['url'], PHP_URL_QUERY), $query);

            $this->assertSame('Reset your Amaryllis Cove Resorts password', $mail->subject);
            $this->assertStringContainsString($notification->token, $mail->viewData['url']);
            $this->assertSame($user->email, $query['email'] ?? null);
            $this->assertStringContainsString('Reset Password', $html);
            $this->assertStringContainsString('expires in 60 minutes', $html);
            $this->assertStringContainsString($mail->viewData['url'], $text);

            $response = $this->post('/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'a-strong-new-password',
                'password_confirmation' => 'a-strong-new-password',
            ]);

            $response->assertSessionHasNoErrors();
            $this->assertTrue(Hash::check('a-strong-new-password', $user->fresh()->password));

            return true;
        });
    }
}
