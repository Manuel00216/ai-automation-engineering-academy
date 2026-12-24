<?php

use App\Models\ActivityCompletion;
use App\Models\Enrollment;
use App\Models\SelfCheckAttempt;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

// The learner screens arrive in Phases 3 and 4. Until then these check the
// rules those screens will use, through throwaway routes.

beforeEach(function () {
    $this->owner = User::factory()->create();
    enrollWithHistory($this->owner);

    Route::middleware('web')->group(function () {
        Route::middleware('auth')->group(function () {
            Route::get('/probe/enrollment/{enrollment}', fn (Enrollment $enrollment) => 'ok')->can('view', 'enrollment');
            Route::get('/probe/completion/{completion}', fn (ActivityCompletion $completion) => 'ok')->can('view', 'completion');
            Route::get('/probe/submission/{submission}', fn (Submission $submission) => 'ok')->can('view', 'submission');
            Route::get('/probe/attempt/{attempt}', fn (SelfCheckAttempt $attempt) => 'ok')->can('view', 'attempt');
        });
    });
});

$records = [
    'enrollment' => ['enrollment', Enrollment::class],
    'completion' => ['completion', ActivityCompletion::class],
    'submission' => ['submission', Submission::class],
    'self-check attempt' => ['attempt', SelfCheckAttempt::class],
];

it('shows a record to its owner', function (string $path, string $model) {
    $this->actingAs($this->owner)->get("/probe/{$path}/".$model::sole()->id)->assertOk();
})->with($records);

it('answers another learner, and an admin, as if the record did not exist (AC-A3)', function (string $path, string $model) {
    $id = $model::sole()->id;

    foreach ([User::factory()->create(), User::factory()->admin()->create()] as $other) {
        $real = $this->actingAs($other)->get("/probe/{$path}/{$id}")->assertNotFound();
        $missing = $this->actingAs($other)->get("/probe/{$path}/999999")->assertNotFound();

        expect($real->getContent())->toContain('We could not find that page.')
            ->and($missing->getContent())->toContain('We could not find that page.');
    }
})->with($records);

it('lets only the owner mark a self-check attempt (AC-K5)', function () {
    $attempt = SelfCheckAttempt::sole();

    expect(Gate::forUser($this->owner)->allows('mark', $attempt))->toBeTrue()
        ->and(Gate::forUser(User::factory()->create())->inspect('mark', $attempt)->status())->toBe(404);
});

it('never takes an owner or a state from input', function () {
    $enrollment = new Enrollment(['user_id' => 1]);
    $submission = new Submission(['enrollment_id' => 1, 'state' => Submission::AUTOMATICALLY_VALIDATED]);

    expect($enrollment->user_id)->toBeNull()
        ->and($submission->enrollment_id)->toBeNull()
        ->and($submission->state)->toBe(Submission::SUBMITTED);
});
