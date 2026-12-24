<?php

namespace Database\Seeders;

use App\Models\CurriculumVersion;
use App\Models\Program;
use Illuminate\Database\Seeder;

/**
 * A tiny, made-up published curriculum for tests and local development. It is
 * not the course: real lessons arrive through content:import in Phase 3. The
 * three cases are the public ones in content/pilot/fixtures/expected.csv.
 *
 * Run it by hand only: php artisan db:seed --class=SampleCurriculumSeeder
 */
class SampleCurriculumSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction() || Program::where('key', 'sample')->exists()) {
            return;
        }

        $version = Program::create(['key' => 'sample', 'title' => 'Sample program (test data)'])
            ->versions()->create(['number' => '0.0']);

        $module = $version->courses()->create(['key' => 'C1', 'title' => 'Sample course', 'position' => 1])
            ->modules()->create(['key' => 'M01', 'title' => 'Sample module', 'position' => 1]);

        $previous = null;

        foreach ([1, 2] as $number) {
            $lesson = $module->lessons()->create([
                'key' => "M01-S0{$number}",
                'position' => $number,
                'title' => "Sample session {$number}",
                'outcome' => 'A made-up outcome.',
                'recommended_lesson_id' => $previous?->id,
                'minutes_min' => 30,
                'minutes_max' => 60,
                'sections' => [['name' => 'Explanation', 'markdown' => 'Made-up text.']],
                'review_prompt' => 'What did you learn?',
            ]);

            $lesson->activities()->create([
                'key' => "M01-S0{$number}-A1",
                'checklist' => [['key' => 'evidence', 'label' => 'I kept my evidence.']],
            ]);

            foreach (['primary', 'fallback'] as $position => $role) {
                $lesson->resources()->create([
                    'role' => $role,
                    'title' => "Sample {$role} source",
                    'url' => null,
                    'access_label' => 'Free',
                    'position' => $position + 1,
                ]);
            }

            $previous = $lesson;
        }

        $project = $version->projects()->create([
            'key' => 'P01',
            'title' => 'Sample project segment',
            'scope' => 'First segment',
            'brief' => 'A made-up brief.',
            'allowed_statuses' => ['ready_for_next_check', 'needs_correction'],
            'allowed_reasons' => ['missing_sku', 'invalid_price'],
        ]);

        foreach ([
            ['C01', 'ready_for_next_check', null],
            ['C03', 'needs_correction', 'missing_sku'],
            ['C04', 'needs_correction', 'invalid_price'],
        ] as $position => [$case, $status, $reason]) {
            $project->cases()->create([
                'case_key' => $case,
                'expected_status' => $status,
                'expected_reason' => $reason,
                'position' => $position + 1,
            ]);
        }

        $project->criteria()->create(['key' => 'working', 'name' => 'Working segment', 'check_type' => 'machine', 'position' => 1]);
        $project->criteria()->create(['key' => 'brief', 'name' => 'Written brief', 'check_type' => 'self', 'position' => 2]);
        $project->files()->create(['label' => 'Practice rows', 'filename' => 'products.csv', 'content' => "case_id\nC01\n"]);

        $previous->selfCheckPrompts()->make([
            'position' => 1,
            'prompt' => 'A made-up question?',
            'explanation' => 'A made-up explanation.',
        ])->version()->associate($version)->save();

        $version->forceFill([
            'state' => CurriculumVersion::PUBLISHED,
            'published_at' => now(),
        ])->save();
    }
}
