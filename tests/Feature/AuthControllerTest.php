<?php

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('guests can visit the login and registration pages', function () {
    $this->get(route('login'))->assertOk()->assertSee('Log in to your account');
    $this->get(route('register'))->assertOk()->assertSee('Create an account');
});

test('registration creates a user with a hashed password and default user role', function () {
    $this->post(route('register.store'), [
        'name' => 'Morgan Lee',
        'email' => 'morgan@example.test',
        'password' => 'SecurePassword123',
        'password_confirmation' => 'SecurePassword123',
        'role' => 'admin',
    ])->assertRedirect(route('dashboard'));

    $user = User::query()->where('email', 'morgan@example.test')->firstOrFail();

    expect($user->role)->toBe('user')
        ->and(Hash::check('SecurePassword123', $user->password))->toBeTrue()
        ->and($user->password)->not->toBe('SecurePassword123');
    $this->assertAuthenticatedAs($user);
});

test('registration rejects invalid, duplicate, missing, and mismatched values', function () {
    User::factory()->create(['email' => 'existing@example.test']);

    $this->from(route('register'))->post(route('register.store'), [
        'name' => 'Existing User',
        'email' => 'existing@example.test',
        'password' => 'SecurePassword123',
        'password_confirmation' => 'SecurePassword123',
    ])->assertRedirect(route('register'))->assertSessionHasErrors('email');

    $this->from(route('register'))->post(route('register.store'), [
        'name' => 'Invalid Email',
        'email' => 'not-an-email',
        'password' => 'SecurePassword123',
        'password_confirmation' => 'SecurePassword123',
    ])->assertRedirect(route('register'))->assertSessionHasErrors('email');

    $this->from(route('register'))->post(route('register.store'), [
        'name' => '',
        'email' => '',
        'password' => 'SecurePassword123',
        'password_confirmation' => 'wrong-confirmation',
    ])->assertRedirect(route('register'))->assertSessionHasErrors(['name', 'email', 'password']);

    $this->assertDatabaseCount('users', 1);
});

test('valid credentials authenticate and invalid credentials use a generic error', function () {
    $user = User::factory()->create([
        'email' => 'login@example.test',
        'password' => Hash::make('SecurePassword123'),
    ]);

    $this->from(route('login'))->post(route('login.store'), [
        'email' => 'missing@example.test',
        'password' => 'SecurePassword123',
    ])->assertRedirect(route('login'))->assertSessionHasErrors([
        'email' => 'These credentials do not match our records.',
    ]);

    $this->from(route('login'))->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'incorrect',
    ])->assertRedirect(route('login'))->assertSessionHasErrors([
        'email' => 'These credentials do not match our records.',
    ]);

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'SecurePassword123',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
});

test('successful login regenerates the session id', function () {
    $user = User::factory()->create([
        'email' => 'session@example.test',
        'password' => Hash::make('SecurePassword123'),
    ]);
    $session = $this->app['session']->driver();
    $session->start();
    $previousSessionId = $session->getId();

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'SecurePassword123',
    ])->assertRedirect(route('dashboard'));

    expect($this->app['session']->driver()->getId())->not->toBe($previousSessionId);
});

test('protected pages require authentication and logout invalidates the session', function () {
    $this->get(route('courses.index'))->assertRedirect(route('login'));
    $this->get(route('students.index'))->assertRedirect(route('login'));
    $this->get(route('dashboard'))->assertOk();

    $user = User::factory()->create();
    $this->actingAs($user)->withSession(['logout-check' => 'present']);
    $logoutResponse = $this->post(route('logout'));

    $this->assertGuest();
    $logoutResponse->assertRedirect(route('login'))->assertSessionMissing('logout-check');
    $this->get(route('courses.index'))->assertRedirect(route('login'));
});

test('admin seeder creates an administrator with a hashed password', function () {
    $this->seed(AdminSeeder::class);

    $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();

    expect($admin->role)->toBe('admin')
        ->and(Hash::check('Admin@123', $admin->password))->toBeTrue();
});
