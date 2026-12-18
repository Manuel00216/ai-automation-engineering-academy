<?php

use App\Livewire\Profile\UpdateName;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;

it('sends a guest to sign in and back again (AC-A2)', function () {
    $user = User::factory()->create();

    $this->get('/profile')->assertRedirect('/login');

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/profile');
});

it('shows a visitor Sign in and Register, and no account menu', function () {
    $this->get('/')->assertOk()->assertSee('Sign in')->assertSee('Register')->assertDontSee('Sign out');
});

it('shows a learner only their own details on Profile', function () {
    $user = User::factory()->create(['name' => 'Learner A']);
    $other = User::factory()->create(['name' => 'Learner B']);

    $this->actingAs($user)->get('/profile')
        ->assertOk()
        ->assertSee($user->email)
        ->assertSee('Sign out')
        ->assertDontSee($other->email);
});

it('changes only the signed-in learner\'s display name (AC-A8)', function () {
    $user = User::factory()->create(['name' => 'Learner A']);
    $other = User::factory()->create(['name' => 'Learner B']);

    Livewire::actingAs($user)->test(UpdateName::class)
        ->set('name', 'New name')
        ->call('save')
        ->assertRedirect('/profile');

    expect($user->fresh()->name)->toBe('New name')
        ->and($other->fresh()->name)->toBe('Learner B');
});

it('refuses a blank display name (AC-A8)', function () {
    $user = User::factory()->create(['name' => 'Learner A']);

    Livewire::actingAs($user)->test(UpdateName::class)
        ->set('name', '')
        ->call('save')
        ->assertHasErrors('name');

    expect($user->fresh()->name)->toBe('Learner A');
});

it('denies the admin ability to a learner (AC-A4, the gate only: no admin screens yet)', function () {
    Route::middleware(['web', 'auth', 'can:admin'])->get('/admin-probe', fn () => 'ok');

    $this->actingAs(User::factory()->create())->get('/admin-probe')
        ->assertForbidden()
        ->assertSee('You do not have access to this area.');

    $this->actingAs(User::factory()->admin()->create())->get('/admin-probe')->assertOk();
});

it('makes an administrator only from the console', function () {
    $user = User::factory()->create();

    $this->artisan('user:make-admin', ['email' => $user->email])->assertSuccessful();

    expect($user->fresh()->is_admin)->toBeTrue();
});

it('says the same thing for any missing page', function () {
    $this->get('/no-such-page')->assertNotFound()->assertSee('We could not find that page.');
});
