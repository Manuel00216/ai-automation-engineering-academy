<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Learner records (docs/DATA-MODEL.md). Everything hangs from an enrollment, so
 * removing a user removes all of it (ADR-028). Links to content restrict
 * deletion. The unique keys make "once only" true under concurrent requests.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('program_id')->constrained()->restrictOnDelete();
            $table->foreignId('curriculum_version_id')->constrained()->restrictOnDelete();
            $table->timestamp('enrolled_at');

            $table->unique(['user_id', 'program_id']);
        });

        Schema::create('study_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('number');
            $table->date('start_date');
            $table->json('weekdays');
            $table->timestamp('created_at')->nullable();

            $table->unique(['enrollment_id', 'number']);
        });

        Schema::create('planned_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_plan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lesson_id')->constrained()->restrictOnDelete();
            $table->date('planned_date');

            $table->unique(['study_plan_id', 'lesson_id']);
        });

        Schema::create('activity_completions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('activity_id')->constrained()->restrictOnDelete();
            $table->timestamp('completed_at');
            $table->text('review_answer');
            $table->json('confirmed_checklist');
            $table->string('run_choice', 20)->nullable();
            $table->string('run_note', 500)->nullable();

            $table->unique(['enrollment_id', 'activity_id']);
        });

        Schema::create('submission_drafts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_id')->constrained()->restrictOnDelete();
            $table->string('method', 20)->nullable();
            $table->json('rows');
            $table->string('limitation', 500)->nullable();
            $table->timestamps();

            $table->unique(['enrollment_id', 'project_id']);
        });

        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('revision');
            $table->string('method', 20);
            $table->json('rows');
            $table->string('limitation', 500)->nullable();
            $table->char('content_hash', 64);
            $table->string('state', 30)->default('submitted');
            $table->timestamp('submitted_at');
            $table->timestamp('checked_at')->nullable();

            $table->unique(['enrollment_id', 'project_id', 'revision']);
        });

        Schema::create('submission_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained()->cascadeOnDelete();
            $table->string('case_key', 40);
            $table->string('expected_status', 40);
            $table->string('expected_reason', 40)->nullable();
            // Empty when a required case was not reported at all.
            $table->string('reported_status', 40)->nullable();
            $table->string('reported_reason', 40)->nullable();
            $table->boolean('matches');

            $table->unique(['submission_id', 'case_key']);
        });

        Schema::create('criterion_self_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_criterion_id')->constrained('project_criteria')->restrictOnDelete();
            $table->boolean('checked')->default(false);
            $table->string('note', 200)->nullable();
            $table->timestamps();

            $table->unique(['enrollment_id', 'project_criterion_id']);
        });

        Schema::create('self_check_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lesson_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('number');
            $table->json('answers');
            $table->string('form_token', 64);
            $table->timestamp('submitted_at');

            $table->unique(['enrollment_id', 'lesson_id', 'number']);
            $table->unique(['enrollment_id', 'form_token']);
        });

        Schema::create('self_check_marks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('self_check_attempt_id')->constrained()->cascadeOnDelete();
            $table->foreignId('self_check_prompt_id')->constrained()->restrictOnDelete();
            $table->string('mark', 20);
            $table->timestamps();

            // The generated name is longer than MySQL allows.
            $table->unique(['self_check_attempt_id', 'self_check_prompt_id'], 'self_check_marks_attempt_prompt_unique');
        });
    }

    public function down(): void
    {
        foreach ([
            'self_check_marks', 'self_check_attempts', 'criterion_self_checks', 'submission_checks',
            'submissions', 'submission_drafts', 'activity_completions', 'planned_sessions',
            'study_plans', 'enrollments',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
