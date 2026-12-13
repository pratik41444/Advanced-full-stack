<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskRiaTest extends TestCase
{
    use RefreshDatabase;

    public function test_ajax_search_returns_matching_owned_tasks(): void
    {
        $user = User::factory()->create();
        $user->tasks()->create(['title' => 'Buy laptop', 'status' => 'pending']);
        $user->tasks()->create(['title' => 'Write report', 'status' => 'pending']);

        $response = $this->actingAs($user)
            ->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->get('/tasks?search=laptop');

        $response->assertOk()
            ->assertJsonCount(1, 'tasks')
            ->assertJsonPath('tasks.0.title', 'Buy laptop');
    }

    public function test_delete_confirmation_partial_requires_permission(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $task = $owner->tasks()->create(['title' => 'Private task', 'status' => 'pending']);

        $this->actingAs($other)
            ->get(route('delete', $task))
            ->assertForbidden();

        $this->actingAs($owner)
            ->get(route('delete', $task))
            ->assertOk()
            ->assertSee('Are you sure you want to delete this task?');
    }

    public function test_ajax_destroy_deletes_task_and_returns_no_content(): void
    {
        $user = User::factory()->create();
        $task = $user->tasks()->create(['title' => 'Temporary task', 'status' => 'pending']);

        $response = $this->actingAs($user)
            ->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->delete(route('tasks.destroy', $task));

        $response->assertNoContent();
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }
}
