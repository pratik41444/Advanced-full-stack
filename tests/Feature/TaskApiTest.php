<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('tasks can be created, listed, retrieved, partially updated, and deleted', function () {
    $payload = [
        'title' => 'Prepare API tutorial',
        'description' => 'Complete the Task API',
        'status' => 'pending',
        'due_date' => '2026-12-01',
    ];

    $createResponse = $this->postJson('/api/tasks', $payload)
        ->assertCreated()
        ->assertJsonStructure([
            'data' => ['id', 'title', 'description', 'status', 'due_date', 'created_at', 'updated_at'],
        ])
        ->assertJsonPath('data.title', $payload['title']);

    $taskId = $createResponse->json('data.id');

    $this->getJson('/api/tasks')
        ->assertOk()
        ->assertJsonCount(1, 'data');

    $this->getJson("/api/tasks/{$taskId}")
        ->assertOk()
        ->assertJsonPath('data.due_date', $payload['due_date']);

    $this->patchJson("/api/tasks/{$taskId}", ['status' => 'completed'])
        ->assertOk()
        ->assertJsonPath('data.title', $payload['title'])
        ->assertJsonPath('data.status', 'completed');

    $this->deleteJson("/api/tasks/{$taskId}")
        ->assertNoContent();

    $this->assertDatabaseMissing('tasks', ['id' => $taskId]);
});

test('missing tasks return not found and empty task input is rejected', function () {
    $this->getJson('/api/tasks/9999')->assertNotFound();

    $this->postJson('/api/tasks', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['title', 'status']);
});
