<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Curriculum content (docs/DATA-MODEL.md). Rows belong to one version and are
 * frozen once it is published (ADR-011). Deleting a draft version removes its
 * content; learner tables stop the removal of anything a learner has used.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('key', 40)->unique();
            $table->string('title');
            $table->timestamps();
        });

        Schema::create('curriculum_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained()->restrictOnDelete();
            $table->string('number', 20);
            $table->string('state', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['program_id', 'number']);
        });

        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curriculum_version_id')->constrained()->cascadeOnDelete();
            $table->string('key', 40);
            $table->string('title');
            $table->unsignedSmallInteger('position');
            $table->timestamps();

            $table->unique(['curriculum_version_id', 'key']);
        });

        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('key', 40);
            $table->string('title');
            $table->unsignedSmallInteger('position');
            $table->timestamps();

            $table->unique(['course_id', 'key']);
        });

        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained()->cascadeOnDelete();
            $table->string('key', 40);
            $table->unsignedSmallInteger('position');
            $table->string('title');
            $table->text('outcome');
            $table->foreignId('recommended_lesson_id')->nullable()->constrained('lessons')->nullOnDelete();
            $table->unsignedSmallInteger('minutes_min');
            $table->unsignedSmallInteger('minutes_max');
            $table->json('sections');
            $table->text('review_prompt');
            $table->timestamps();

            $table->unique(['module_id', 'key']);
        });

        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->string('key', 40);
            $table->boolean('required')->default(true);
            $table->string('kind', 20)->default('standard');
            $table->json('checklist');
            $table->timestamps();

            $table->unique(['lesson_id', 'key']);
        });

        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->string('role', 20);
            $table->string('title');
            // Empty when the resource is the lesson itself.
            $table->string('url', 2048)->nullable();
            $table->string('access_label', 80);
            $table->unsignedSmallInteger('position');
            $table->timestamps();

            $table->unique(['lesson_id', 'position']);
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curriculum_version_id')->constrained()->cascadeOnDelete();
            $table->string('key', 40);
            $table->string('title');
            $table->string('scope');
            $table->text('brief');
            $table->json('allowed_statuses');
            $table->json('allowed_reasons');
            $table->timestamps();

            $table->unique(['curriculum_version_id', 'key']);
        });

        Schema::create('project_criteria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('key', 40);
            $table->string('name');
            $table->string('check_type', 20);
            $table->unsignedSmallInteger('position');
            $table->timestamps();

            $table->unique(['project_id', 'key']);
        });

        Schema::create('project_cases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('case_key', 40);
            $table->string('expected_status', 40);
            $table->string('expected_reason', 40)->nullable();
            $table->unsignedSmallInteger('position');
            $table->timestamps();

            $table->unique(['project_id', 'case_key']);
        });

        Schema::create('project_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->string('filename');
            $table->longText('content');
            $table->timestamps();

            $table->unique(['project_id', 'filename']);
        });

        Schema::create('self_check_prompts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curriculum_version_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('position');
            $table->text('prompt');
            $table->text('explanation');
            $table->timestamps();

            $table->unique(['lesson_id', 'position']);
        });
    }

    public function down(): void
    {
        foreach ([
            'self_check_prompts', 'project_files', 'project_cases', 'project_criteria', 'projects',
            'resources', 'activities', 'lessons', 'modules', 'courses', 'curriculum_versions', 'programs',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
