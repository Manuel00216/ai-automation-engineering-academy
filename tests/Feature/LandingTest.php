<?php

use App\Models\User;

it('shows a visitor the course and that it is not open yet', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Learn AI automation')
        ->assertSee('Lessons are not open yet.')
        ->assertSee(route('register'))
        ->assertSee(route('login'));
});

it('links to the module page once a version is published', function () {
    $this->get('/')->assertOk()->assertDontSee(route('module', 'm01'));

    publishModuleOne();

    $this->get('/')->assertOk()->assertSee('See the sessions of Module 1')->assertSee(route('module', 'm01'));
});

it('says Module 1 is open only once it is published', function (string $path) {
    $this->get($path)->assertOk()
        ->assertSee('Lessons are not open yet.')
        ->assertDontSee('Module 1 is open.');

    publishModuleOne();

    $this->get($path)->assertOk()
        ->assertSee('Module 1 is open.')
        ->assertDontSee('Lessons are not open yet.');
})->with(['/', '/login', '/register']);

it('changes the lower part of the start page once Module 1 is published', function () {
    $this->get('/')->assertSee('Lessons open later.')->assertSee('Module 1 is being built first.');

    publishModuleOne();

    $this->get('/')
        ->assertSee('Module 1 is ready. The other modules are still being written.')
        ->assertDontSee('Lessons open later.')
        ->assertDontSee('Module 1 is being built first.');
});

it('offers a signed-in learner Home instead of registration', function () {
    $this->actingAs(User::factory()->create())->get('/')
        ->assertOk()
        ->assertSee('Go to Home')
        ->assertDontSee(route('register'))
        ->assertDontSee(route('login'));
});

it('has one main heading on each public page', function (string $path) {
    $html = $this->get($path)->assertOk()->getContent();

    expect(substr_count($html, '<h1'))->toBe(1);
})->with(['/', '/login', '/register']);

it('loads no script, style or image from another website', function (string $path) {
    $html = $this->get($path)->assertOk()->getContent();

    preg_match_all('/<(?:script|img|link)\b[^>]*?\b(?:src|href)="(?:https?:)?\/\/([^\/"]+)/', $html, $found);

    // Compare host names only, so a port in APP_URL does not matter.
    $hosts = array_unique(preg_replace('/:\d+$/', '', $found[1]));

    expect(array_diff($hosts, [parse_url(config('app.url'), PHP_URL_HOST), 'localhost']))->toBe([]);
})->with(['/', '/login', '/register']);

it('gives every password field a named show button', function () {
    expect(substr_count($this->get('/login')->getContent(), 'aria-label="Show password"'))->toBe(1)
        ->and(substr_count($this->get('/register')->getContent(), 'aria-label="Show password"'))->toBe(2);
});

it('says how to fix a used email and a short password', function () {
    User::factory()->create(['email' => 'learner.a@example.test']);

    $this->post('/register', [
        'name' => 'Learner B',
        'email' => 'learner.a@example.test',
        'password' => 'short',
        'password_confirmation' => 'short',
    ])->assertSessionHasErrors([
        'email' => 'This email is already used. Try signing in.',
        'password' => 'Use 8 characters or more.',
    ]);
});
