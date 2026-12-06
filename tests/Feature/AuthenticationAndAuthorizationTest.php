<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class AuthenticationAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_tasks(): void
    {
        $this->get('/tasks')->assertRedirect('/login');
    }

    public function test_user_only_sees_owned_tasks(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $owned = $owner->tasks()->create([
            'title' => 'Owned task',
            'status' => 'pending',
        ]);
        $other->tasks()->create([
            'title' => 'Other task',
            'status' => 'pending',
        ]);

        $this->actingAs($owner)
            ->get('/tasks')
            ->assertOk()
            ->assertSee('Owned task')
            ->assertDontSee('Other task');
    }

    public function test_user_cannot_update_another_users_task(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $task = $owner->tasks()->create([
            'title' => 'Private task',
            'status' => 'pending',
        ]);

        $this->actingAs($other)
            ->get(route('tasks.edit', $task))
            ->assertForbidden();

        $this->assertTrue(Gate::denies('manage-task', $task));

        $this->actingAs($other)
            ->put(route('tasks.update', $task), [
                'title' => 'Changed',
                'status' => 'completed',
            ])
            ->assertForbidden();
    }

    public function test_admin_can_view_and_manage_all_tasks(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create();
        $task = $owner->tasks()->create([
            'title' => 'Shared task',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->get(route('tasks.show', $task))
            ->assertOk()
            ->assertSee('Shared task');

        $this->actingAs($admin)
            ->get(route('tasks.edit', $task))
            ->assertOk();
    }

    public function test_registration_logs_in_and_assigns_user_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $user = User::where('email', 'test@example.com')->firstOrFail();

        $response->assertRedirect(route('tasks.index'));
        $this->assertAuthenticatedAs($user);
        $this->assertSame('user', $user->role);
    }
}
