<?php

use App\Models\CurriculumVersion;
use App\Models\Program;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

// The database itself refuses these, so two requests arriving together cannot
// get past an earlier check in PHP.

beforeEach(function () {
    $this->enrollment = enrollWithHistory(User::factory()->create());
});

it('keeps one row where something may happen only once', function (string $table) {
    $copy = (array) DB::table($table)->first();
    unset($copy['id']);

    expect(fn () => DB::table($table)->insert($copy))->toThrow(UniqueConstraintViolationException::class);
})->with([
    'enrollments', 'study_plans', 'planned_sessions', 'activity_completions', 'submission_drafts',
    'submissions', 'submission_checks', 'criterion_self_checks', 'self_check_attempts', 'self_check_marks',
]);

it('stores one attempt for a repeated form token (AC-K3)', function () {
    $copy = (array) DB::table('self_check_attempts')->first();
    unset($copy['id']);

    expect(fn () => DB::table('self_check_attempts')->insert([...$copy, 'number' => 2]))
        ->toThrow(UniqueConstraintViolationException::class);
});

it('refuses to remove content that a learner has used', function (string $table) {
    expect(fn () => DB::table($table)->delete())->toThrow(QueryException::class);
})->with(['lessons', 'activities', 'projects', 'project_criteria', 'self_check_prompts', 'curriculum_versions', 'programs']);

it('removes a draft version and all of its content when nobody has used it', function () {
    $draft = Program::sole()->versions()->create(['number' => '0.1']);
    $module = $draft->courses()->create(['key' => 'C1', 'title' => 'Draft', 'position' => 1])
        ->modules()->create(['key' => 'M01', 'title' => 'Draft', 'position' => 1]);

    $first = $module->lessons()->create([
        'key' => 'M01-S01', 'position' => 1, 'title' => 'Draft', 'outcome' => 'Draft',
        'minutes_min' => 1, 'minutes_max' => 2, 'sections' => [], 'review_prompt' => 'Draft',
    ]);
    // A lesson that recommends another must not stop the removal.
    $module->lessons()->create([
        'key' => 'M01-S02', 'position' => 2, 'title' => 'Draft', 'outcome' => 'Draft',
        'minutes_min' => 1, 'minutes_max' => 2, 'sections' => [], 'review_prompt' => 'Draft',
        'recommended_lesson_id' => $first->id,
    ]);

    $draft->delete();

    expect(CurriculumVersion::count())->toBe(1)
        ->and(DB::table('lessons')->count())->toBe(2)
        ->and(DB::table('courses')->count())->toBe(1);
});

it('keeps audit entries, without the person, when an account goes', function () {
    $admin = User::factory()->admin()->create();
    $id = DB::table('audit_logs')->insertGetId([
        'actor_id' => $admin->id, 'action' => 'version.published',
        'subject_type' => 'curriculum_version', 'subject_id' => 1,
    ]);

    $admin->delete();

    expect(DB::table('audit_logs')->find($id)->actor_id)->toBeNull();
});
