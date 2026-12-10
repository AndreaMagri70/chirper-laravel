<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('registration displays an email confirmation field', function () {
    $this->get('/register')->assertOk()->assertSee('name="email_confirmation"', false);
});

test('registration rejects mismatched or missing email confirmation', function (?string $confirmation) {
    $this->post('/register', [
        'name' => 'Mario Rossi',
        'email' => 'mario@example.com',
        'email_confirmation' => $confirmation,
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertSessionHasErrors('email');

    $this->assertDatabaseCount('users', 0);
    $this->assertGuest();
})->with(['different@example.com', null]);

test('registration creates an account when email and password confirmations match', function () {
    $this->post('/register', [
        'name' => 'Mario Rossi',
        'email' => 'mario@example.com',
        'email_confirmation' => 'mario@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertSessionHasNoErrors()->assertRedirect('/');

    $user = User::where('email', 'mario@example.com')->sole();

    expect(Hash::check('password123', $user->password))->toBeTrue();
    $this->assertAuthenticatedAs($user);
});
