<?php

use App\Exceptions\PublishedContentIsFrozen;
use App\Models\CurriculumVersion;
use App\Models\LearningResource;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Program;
use App\Models\Project;
use App\Models\ProjectCase;
use Database\Seeders\SampleCurriculumSeeder;

beforeEach(fn () => $this->seed(SampleCurriculumSeeder::class));

it('refuses every change to published content (AC-E4)', function (Closure $change) {
    expect($change)->toThrow(PublishedContentIsFrozen::class);
})->with([
    'edit a lesson' => [fn () => Lesson::first()->update(['title' => 'Changed'])],
    'edit an expected result' => [fn () => ProjectCase::first()->update(['expected_status' => 'needs_correction'])],
    'change what is required' => [fn () => Lesson::first()->activities()->sole()->update(['required' => false])],
    'add a lesson' => [fn () => Module::sole()->lessons()->create([
        'key' => 'M01-S09', 'position' => 9, 'title' => 'New', 'outcome' => 'New',
        'minutes_min' => 1, 'minutes_max' => 2, 'sections' => [], 'review_prompt' => 'New',
    ])],
    'add a project case' => [fn () => Project::sole()->cases()->create(['case_key' => 'C02', 'expected_status' => 'x', 'position' => 9])],
    'delete a lesson' => [fn () => Lesson::first()->delete()],
    'delete the version' => [fn () => CurriculumVersion::sole()->delete()],
    'renumber the version' => [fn () => CurriculumVersion::sole()->update(['number' => '9.9'])],
    'unpublish the version' => [fn () => CurriculumVersion::sole()->forceFill(['state' => 'draft'])->save()],
]);

it('refuses to move a lesson out of a published version', function () {
    $draftModule = Program::sole()->versions()->create(['number' => '0.1'])
        ->courses()->create(['key' => 'C1', 'title' => 'Draft', 'position' => 1])
        ->modules()->create(['key' => 'M01', 'title' => 'Draft', 'position' => 1]);

    expect(fn () => Lesson::first()->module()->associate($draftModule)->save())
        ->toThrow(PublishedContentIsFrozen::class);
});

it('allows a resource address to be repaired, and nothing else about it (AC-E5, first part)', function () {
    $resource = LearningResource::first();

    $resource->update(['url' => 'https://example.test/new-address']);

    expect($resource->fresh()->url)->toBe('https://example.test/new-address')
        ->and(fn () => $resource->update(['url' => 'https://example.test/other', 'title' => 'Changed']))
        ->toThrow(PublishedContentIsFrozen::class);
});

it('allows a draft version to be edited', function () {
    $draft = Program::sole()->versions()->create(['number' => '0.1']);
    $course = $draft->courses()->create(['key' => 'C1', 'title' => 'Draft', 'position' => 1]);

    $course->update(['title' => 'Changed']);
    $draft->update(['number' => '0.2']);

    expect($course->fresh()->title)->toBe('Changed')
        ->and($draft->fresh()->number)->toBe('0.2');
});
