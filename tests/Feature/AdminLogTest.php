<?php

namespace Tests\Feature;

use App\Models\Log;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_filter_logs_by_user(): void
    {
        $selectedUser = User::factory()->create(['full_name' => 'Selected User']);
        $otherUser = User::factory()->create(['full_name' => 'Other User']);

        Log::create([
            'user_id' => $selectedUser->user_id,
            'action' => 'Approved reservation #1',
        ]);
        Log::create([
            'user_id' => $otherUser->user_id,
            'action' => 'Deleted package #2',
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.logs.index', ['user_id' => $selectedUser->user_id]))
            ->assertOk()
            ->assertSee('Approved reservation #1')
            ->assertDontSee('Deleted package #2');
    }

    public function test_admin_can_filter_logs_by_date_range(): void
    {
        $user = User::factory()->create();

        $recent = Log::create([
            'user_id' => $user->user_id,
            'action' => 'Recent action',
        ]);
        $recent->timestamps = false;
        $recent->forceFill(['created_at' => now()->subDay()])->save();

        $old = Log::create([
            'user_id' => $user->user_id,
            'action' => 'Old action',
        ]);
        $old->timestamps = false;
        $old->forceFill(['created_at' => now()->subDays(40)])->save();

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.logs.index', [
                'from' => now()->subDays(7)->toDateString(),
                'to' => now()->toDateString(),
            ]))
            ->assertOk()
            ->assertSee('Recent action')
            ->assertDontSee('Old action');
    }

    public function test_admin_can_edit_a_log(): void
    {
        $user = User::factory()->create();
        $log = Log::create([
            'user_id' => $user->user_id,
            'action' => 'Original action',
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->patch(route('admin.logs.update', $log), [
                'action' => 'Updated action',
                'created_at' => '2026-12-13T09:30',
            ])
            ->assertRedirect(route('admin.logs.index'));

        $this->assertDatabaseHas('logs', [
            'log_id' => $log->log_id,
            'action' => 'Updated action',
        ]);
        $this->assertDatabaseHas('logs', [
            'action' => 'Updated activity log #1',
        ]);
    }
}
