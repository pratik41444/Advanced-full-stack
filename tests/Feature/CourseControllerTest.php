<?php

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

test('courses can be created, viewed, updated, and deleted', function () {
    $payload = [
        'name' => 'Foundations of Design',
        'description' => 'A practical introduction to design principles.',
        'duration' => 16,
        'fee' => '1450.50',
        'difficulty' => 'Medium',
        'is_active' => '0',
    ];

    $this->get(route('courses.create'))->assertSee('Create a course');

    $otherUser = User::factory()->create();

    $this->post(route('courses.store'), [...$payload, 'user_id' => $otherUser->id])
        ->assertRedirect(route('courses.show', Course::query()->where('name', $payload['name'])->firstOrFail()))
        ->assertSessionHas('success', 'Course added successfully.');

    $course = Course::query()->where('name', $payload['name'])->firstOrFail();
    $this->assertModelExists($course);
    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'user_id' => $this->user->id,
        'name' => $payload['name'],
        'fee' => '1450.50',
        'difficulty' => 'Medium',
        'is_active' => false,
    ]);

    $this->get(route('courses.show', $course))
        ->assertSee('Foundations of Design')
        ->assertSee('A practical introduction to design principles.');
    $this->get(route('courses.edit', $course))->assertSee('Edit course');

    $this->put(route('courses.update', $course), [
        'name' => 'Design Fundamentals',
        'description' => 'Updated course overview.',
        'duration' => 20,
        'fee' => '1650.00',
        'difficulty' => 'Hard',
        'is_active' => '1',
    ])
        ->assertRedirect(route('courses.show', $course))
        ->assertSessionHas('success', 'Course details updated.');

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Design Fundamentals',
        'duration' => 20,
        'fee' => '1650.00',
        'difficulty' => 'Hard',
        'is_active' => true,
    ]);

    $this->delete(route('courses.destroy', $course))
        ->assertRedirect(route('courses.index'))
        ->assertSessionHas('success', 'Course removed.');

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});

test('course filters combine difficulty and availability', function () {
    Course::factory()->for($this->user)->create(['name' => 'Intermediate Drawing', 'difficulty' => 'Medium', 'is_active' => true]);
    Course::factory()->for($this->user)->create(['name' => 'Advanced Drawing', 'difficulty' => 'Hard', 'is_active' => false]);
    Course::factory()->for($this->user)->create(['name' => 'Advanced Painting', 'difficulty' => 'Hard', 'is_active' => true]);

    $this->get(route('courses.index', ['difficulty' => 'Hard', 'status' => 'inactive']))
        ->assertSee('Advanced Drawing')
        ->assertDontSee('Intermediate Drawing')
        ->assertDontSee('Advanced Painting');
});

test('course search only returns matching courses owned by the current user', function () {
    Course::factory()->for($this->user)->create(['name' => 'Laravel Foundations']);
    Course::factory()->for($this->user)->create(['name' => 'Vue Foundations']);
    Course::factory()->create(['name' => 'Laravel Administration']);

    $this->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonFragment(['name' => 'Laravel Foundations']);
});

test('administrators can search courses owned by all users', function () {
    $this->user->forceFill(['role' => 'admin'])->save();
    Course::factory()->create(['name' => 'Laravel Administration']);

    $this->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonFragment(['name' => 'Laravel Administration']);
});

test('users can only view edit update and delete their own courses', function () {
    $otherUser = User::factory()->create();
    $course = Course::factory()->for($otherUser)->create();

    $this->get(route('courses.show', $course))->assertForbidden();
    $this->get(route('courses.edit', $course))->assertForbidden();
    $this->put(route('courses.update', $course), [
        'name' => 'Unauthorized update',
        'description' => $course->description,
        'duration' => $course->duration,
        'fee' => $course->fee,
        'difficulty' => $course->difficulty,
        'is_active' => '1',
    ])->assertForbidden();
    $this->delete(route('courses.destroy', $course))->assertForbidden();

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => $course->name,
        'user_id' => $otherUser->id,
    ]);
    $this->get(route('courses.index'))->assertDontSee($course->name);
});

test('administrators can view and manage any course', function () {
    $this->user->forceFill(['role' => 'admin'])->save();
    $otherUser = User::factory()->create();
    $course = Course::factory()->for($otherUser)->create();

    $this->get(route('courses.index'))->assertSee($course->name);
    $this->get(route('courses.show', $course))->assertOk();
    $this->put(route('courses.update', $course), [
        'name' => 'Admin updated course',
        'description' => $course->description,
        'duration' => $course->duration,
        'fee' => $course->fee,
        'difficulty' => $course->difficulty,
        'is_active' => '1',
    ])->assertRedirect(route('courses.show', $course));

    $this->delete(route('courses.destroy', $course))->assertRedirect(route('courses.index'));
    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});

test('course model binding returns not found for unknown records', function () {
    $this->get(route('courses.show', ['course' => 9999]))
        ->assertNotFound();
});

test('course forms reject invalid duration fee and difficulty values', function () {
    $this->from(route('courses.create'))
        ->post(route('courses.store'), [
            'name' => 'Broken Course',
            'description' => 'Invalid course data.',
            'duration' => 0,
            'fee' => '-5',
            'difficulty' => 'Expert',
            'is_active' => '1',
        ])
        ->assertRedirect(route('courses.create'))
        ->assertSessionHasErrors(['duration', 'fee', 'difficulty']);

    $this->assertDatabaseCount('courses', 0);
});
