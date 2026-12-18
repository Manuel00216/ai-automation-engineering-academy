<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

// Synthetic values used only by these tests.
$newAccount = [
    'name' => 'Learner A',
    'email' => 'learner.a@example.test',
    'password' => 'synthetic-pass-1',
    'password_confirmation' => 'synthetic-pass-1',
];

it('registers one account and signs the learner in (AC-A6)', function () use ($newAccount) {
    $this->post('/register', $newAccount)->assertRedirect('/home');

    expect(User::count())->toBe(1);
    $this->assertAuthenticated();
});

it('creates no second account for a registered email (AC-A6)', function () use ($newAccount) {
    User::factory()->create(['email' => $newAccount['email']]);

    $this->post('/register', [...$newAccount, 'email' => 'Learner.A@Example.test'])
        ->assertSessionHasErrors('email');

    expect(User::count())->toBe(1);
});

it('refuses a short password and a long name', function () use ($newAccount) {
    $this->post('/register', [
        ...$newAccount,
        'name' => str_repeat('a', 81),
        'password' => 'short',
        'password_confirmation' => 'short',
    ])->assertSessionHasErrors(['name', 'password']);

    expect(User::count())->toBe(0);
});

it('never lets registration create an administrator', function () use ($newAccount) {
    $this->post('/register', [...$newAccount, 'is_admin' => '1']);

    expect(User::sole()->is_admin)->toBeFalse();
});

it('answers a wrong password and an unknown email the same way (AC-A6)', function () {
    $user = User::factory()->create();

    $message = 'These credentials do not match our records.';

    foreach ([$user->email, 'nobody@example.test'] as $email) {
        $this->followingRedirects()->from('/login')
            ->post('/login', ['email' => $email, 'password' => 'not-it-at-all'])
            ->assertSee($message)
            ->assertSee('aria-invalid', false);

        $this->assertGuest();
    }
});

it('stops the sixth sign-in try in a minute', function () {
    $user = User::factory()->create();

    foreach (range(1, 5) as $try) {
        $this->post('/login', ['email' => $user->email, 'password' => 'not-it-at-all']);
    }

    $this->post('/login', ['email' => $user->email, 'password' => 'not-it-at-all'])->assertStatus(429);
});

it('ends the session on sign out (AC-A7)', function () {
    $this->actingAs(User::factory()->create())->post('/logout')->assertRedirect('/');

    $this->assertGuest();
    $this->get('/home')->assertRedirect('/login');
});

it('changes only the current password when the old one is given (AC-A8)', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    DB::table('sessions')->insert([
        ['id' => 'another-device', 'user_id' => $user->id, 'payload' => '', 'last_activity' => time()],
        ['id' => 'someone-else', 'user_id' => $other->id, 'payload' => '', 'last_activity' => time()],
    ]);

    $this->actingAs($user)->put('/user/password', [
        'current_password' => 'password',
        'password' => 'synthetic-pass-2',
        'password_confirmation' => 'synthetic-pass-2',
    ])->assertSessionHasNoErrors();

    expect(Hash::check('synthetic-pass-2', $user->fresh()->password))->toBeTrue()
        ->and(Hash::check('password', $other->fresh()->password))->toBeTrue()
        ->and(DB::table('sessions')->pluck('id')->all())->toBe(['someone-else']);
});

it('changes nothing when the current password is wrong (AC-A8)', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->put('/user/password', [
        'current_password' => 'not-it-at-all',
        'password' => 'synthetic-pass-2',
        'password_confirmation' => 'synthetic-pass-2',
    ])->assertSessionHasErrorsIn('updatePassword', 'current_password');

    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
});

it('offers no reset, verification, two-factor or email change (ADR-019, ADR-027)', function () {
    $this->actingAs(User::factory()->create());

    $this->get('/forgot-password')->assertNotFound();
    $this->get('/email/verify')->assertNotFound();
    $this->get('/two-factor-challenge')->assertNotFound();
    $this->get('/user/confirm-password')->assertNotFound();
    $this->put('/user/profile-information', ['email' => 'new@example.test'])->assertNotFound();
});

it('sets a new password from the console (AC-A6, ADR-019)', function () {
    $user = User::factory()->create();

    $this->artisan('user:reset-password', ['email' => $user->email])
        ->expectsQuestion('New password (8 characters or more)', 'synthetic-pass-3')
        ->assertSuccessful();

    expect(Hash::check('synthetic-pass-3', $user->fresh()->password))->toBeTrue();
});
