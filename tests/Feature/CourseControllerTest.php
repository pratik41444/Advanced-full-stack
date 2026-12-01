<?php

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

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

    $this->post(route('courses.store'), $payload)
        ->assertRedirect(route('courses.show', Course::query()->where('name', $payload['name'])->firstOrFail()))
        ->assertSessionHas('success', 'Course added successfully.');

    $course = Course::query()->where('name', $payload['name'])->firstOrFail();
    $this->assertModelExists($course);
    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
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
    Course::factory()->create(['name' => 'Intermediate Drawing', 'difficulty' => 'Medium', 'is_active' => true]);
    Course::factory()->create(['name' => 'Advanced Drawing', 'difficulty' => 'Hard', 'is_active' => false]);
    Course::factory()->create(['name' => 'Advanced Painting', 'difficulty' => 'Hard', 'is_active' => true]);

    $this->get(route('courses.index', ['difficulty' => 'Hard', 'status' => 'inactive']))
        ->assertSee('Advanced Drawing')
        ->assertDontSee('Intermediate Drawing')
        ->assertDontSee('Advanced Painting');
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
