<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;

$question = 'Delete this account and every record under it? This cannot be undone.';

beforeEach(function () {
    $this->leaving = User::factory()->create();
    $this->staying = User::factory()->create();

    enrollWithHistory($this->leaving);
    enrollWithHistory($this->staying);

    DB::table('sessions')->insert(['id' => 'device', 'user_id' => $this->leaving->id, 'payload' => '', 'last_activity' => time()]);
});

it('removes the account and everything under it, and only that (AC-A9)', function () use ($question) {
    $before = learnerRowCounts();
    $lessons = DB::table('lessons')->count();

    $this->artisan('user:delete', ['email' => $this->leaving->email])
        ->expectsConfirmation($question, 'yes')
        ->assertSuccessful();

    // Each learner had the same records, so exactly half of every table is left.
    expect(learnerRowCounts())->toBe(array_map(fn (int $count) => intdiv($count, 2), $before))
        ->and(min($before))->toBeGreaterThan(0)
        ->and(User::pluck('id')->all())->toBe([$this->staying->id])
        ->and(DB::table('sessions')->count())->toBe(0)
        ->and(DB::table('lessons')->count())->toBe($lessons);

    $this->post('/login', ['email' => $this->leaving->email, 'password' => 'password']);
    $this->assertGuest();
});

it('deletes nothing without a yes', function () use ($question) {
    $before = learnerRowCounts();

    $this->artisan('user:delete', ['email' => $this->leaving->email])
        ->expectsConfirmation($question, 'no')
        ->assertSuccessful();

    expect(learnerRowCounts())->toBe($before)->and(User::count())->toBe(2);
});

it('says so when no account has the email', function () {
    $this->artisan('user:delete', ['email' => 'nobody@example.test'])->assertFailed();
});
