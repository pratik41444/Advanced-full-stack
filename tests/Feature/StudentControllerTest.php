<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

test('students can be created, viewed, updated, and deleted', function () {
    $payload = [
        'name' => 'Jamie Rivera',
        'email' => 'jamie@example.test',
        'phone' => '5551234567',
        'address' => '12 Garden Road',
        'date_of_birth' => '2002-04-15',
    ];

    $this->get(route('students.create'))->assertSee('Add a student');

    $this->post(route('students.store'), $payload)
        ->assertRedirect(route('students.show', Student::query()->where('email', $payload['email'])->firstOrFail()))
        ->assertSessionHas('success', 'Student added successfully.');

    $student = Student::query()->where('email', $payload['email'])->firstOrFail();
    $this->assertModelExists($student);
    $this->assertDatabaseHas('students', $payload);

    $this->get(route('students.show', $student))
        ->assertSee('Jamie Rivera')
        ->assertSee('12 Garden Road');
    $this->get(route('students.edit', $student))->assertSee('Edit student');

    $this->put(route('students.update', $student), [
        'name' => 'Jamie Rivera-Singh',
        'email' => $payload['email'],
        'phone' => '5559876543',
        'address' => '18 Garden Road',
        'date_of_birth' => '2002-04-15',
    ])
        ->assertRedirect(route('students.show', $student))
        ->assertSessionHas('success', 'Student details updated.');

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'Jamie Rivera-Singh',
        'email' => $payload['email'],
    ]);

    $this->delete(route('students.destroy', $student))
        ->assertRedirect(route('students.index'))
        ->assertSessionHas('success', 'Student removed.');

    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});

test('student details show computed age and handle missing birth dates', function () {
    $this->travelTo(new DateTimeImmutable('2026-12-01T00:00:00+00:00'));
    $student = Student::factory()->create(['date_of_birth' => '2000-11-30']);
    $studentWithoutBirthDate = Student::factory()->create(['date_of_birth' => null]);

    expect($student->age)->toBe(26)
        ->and($studentWithoutBirthDate->age)->toBeNull();

    $this->get(route('students.show', $student))
        ->assertSee('Age')
        ->assertSee('26');
    $this->get(route('students.show', $studentWithoutBirthDate))
        ->assertSee('Not available');

    $this->travelBack();
});

test('student model binding returns not found for unknown records', function () {
    $this->get(route('students.show', ['student' => 9999]))
        ->assertNotFound();
});

test('student records are shared with every authenticated user', function () {
    $student = Student::factory()->create(['name' => 'Shared Institute Student']);
    $this->actingAs(User::factory()->create());

    $this->get(route('students.index'))
        ->assertOk()
        ->assertDontSee($student->name);
    $this->getJson(route('students.data'))
        ->assertOk()
        ->assertJsonFragment(['name' => $student->name]);
    $this->get(route('students.show', $student))->assertOk();
});

test('student index only returns the page while student data is fetched separately', function () {
    Student::factory()->create(['name' => 'Loaded Later Student']);

    $this->get(route('students.index'))
        ->assertOk()
        ->assertDontSee('Loaded Later Student')
        ->assertSee('id="student-table-body"', false);

    $this->getJson(route('students.data'))
        ->assertOk()
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1)
        ->assertJsonPath('students.0.name', 'Loaded Later Student');
});

test('student data search is paginated and clamps pages past the last page', function () {
    Student::factory()->count(11)->create(['name' => 'Taylor Learner']);

    $this->getJson(route('students.data', ['search' => 'Taylor', 'page' => 2]))
        ->assertOk()
        ->assertJsonPath('current_page', 2)
        ->assertJsonPath('last_page', 2)
        ->assertJsonCount(1, 'students')
        ->assertJsonPath('students.0.name', 'Taylor Learner');

    $this->getJson(route('students.data', ['search' => 'Taylor', 'page' => 20]))
        ->assertOk()
        ->assertJsonPath('current_page', 2)
        ->assertJsonCount(1, 'students');
});

test('student data search filters results across paginated requests', function () {
    Student::factory()->count(11)->create(['name' => 'Taylor Learner']);
    Student::factory()->create(['name' => 'Morgan Learner']);

    $this->getJson(route('students.data', ['search' => 'Taylor']))
        ->assertOk()
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 2)
        ->assertJsonCount(10, 'students')
        ->assertJsonMissing(['name' => 'Morgan Learner']);

    $this->getJson(route('students.data', ['search' => 'Taylor', 'page' => 2]))
        ->assertOk()
        ->assertJsonPath('current_page', 2)
        ->assertJsonPath('last_page', 2)
        ->assertJsonCount(1, 'students')
        ->assertJsonPath('students.0.name', 'Taylor Learner');
});

test('student forms reject missing required data and duplicate email addresses', function () {
    Student::factory()->create(['email' => 'taken@example.test']);

    $this->from(route('students.create'))
        ->post(route('students.store'), [])
        ->assertRedirect(route('students.create'))
        ->assertSessionHasErrors(['name', 'email', 'phone']);

    $this->from(route('students.create'))
        ->post(route('students.store'), [
            'name' => 'Another Learner',
            'email' => 'taken@example.test',
            'phone' => '5551234567',
        ])
        ->assertRedirect(route('students.create'))
        ->assertSessionHasErrors('email');

    $this->assertDatabaseCount('students', 1);
});
