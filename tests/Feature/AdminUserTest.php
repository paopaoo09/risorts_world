<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminUserTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_filter_users_by_role(): void
    {
        User::factory()->admin()->create(['full_name' => 'Admin Person']);
        User::factory()->employee()->create(['full_name' => 'Staff Person']);
        User::factory()->create(['full_name' => 'Customer Person']);

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.users.index', ['role' => 'Employee']))
            ->assertOk()
            ->assertSee('Staff Person')
            ->assertDontSee('Customer Person');
    }

    public function test_admin_can_deactivate_a_user(): void
    {
        $user = User::factory()->create();
        $rememberToken = $user->getRememberToken();
        $user->createToken('test-token');

        $this->actingAs(User::factory()->admin()->create())
            ->patch(route('admin.users.update-status', $user), [
                'is_active' => false,
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'user_id' => $user->user_id,
            'is_active' => false,
        ]);
        $this->assertDatabaseHas('logs', [
            'action' => "Deactivated user: {$user->full_name}",
        ]);
        $this->assertDatabaseCount('personal_access_tokens', 0);
        $this->assertNotSame($rememberToken, $user->fresh()->getRememberToken());
    }

    public function test_deactivating_a_user_revokes_database_sessions(): void
    {
        $user = User::factory()->create();
        $sessionId = 'inactive-user-session';

        DB::table('sessions')->insert([
            'id' => $sessionId,
            'user_id' => $user->user_id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'test',
            'payload' => 'test',
            'last_activity' => time(),
        ]);
        config(['session.driver' => 'database']);

        $this->actingAs(User::factory()->admin()->create())
            ->patch(route('admin.users.update-status', $user), [
                'is_active' => false,
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('sessions', ['id' => $sessionId]);
    }

    public function test_admin_can_add_a_user(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.users.store'), [
                'full_name' => 'Bianca Valley',
                'username' => 'bianca',
                'role' => User::ROLE_EMPLOYEE,
                'email' => 'bianca@example.com',
                'password' => 'temporary-password',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'full_name' => 'Bianca Valley',
            'username' => 'bianca',
            'role' => User::ROLE_EMPLOYEE,
            'email' => 'bianca@example.com',
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('logs', [
            'action' => 'Added user: Bianca Valley',
        ]);
    }

    public function test_admin_can_edit_a_user(): void
    {
        $user = User::factory()->employee()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->patch(route('admin.users.update', $user), [
                'full_name' => 'Updated Staff',
                'username' => 'updated_staff',
                'role' => User::ROLE_EMPLOYEE,
                'email' => 'updated@example.com',
                'password' => '',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'user_id' => $user->user_id,
            'full_name' => 'Updated Staff',
            'username' => 'updated_staff',
            'email' => 'updated@example.com',
        ]);
        $this->assertDatabaseHas('logs', [
            'action' => 'Updated user: Updated Staff',
        ]);
    }
}
