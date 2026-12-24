# First-slice database and content design

**State: accepted by the maintainer on 18 December 2026 (ADR-029); every table below has a migration, models, and tests (Phase 2).** Drafted 18 December 2026 (Phase 1). It serves the actions in [BACKEND.md](BACKEND.md). Package versions are pinned by the lock files (ADR-030, ADR-031).

## Conventions

- MySQL with InnoDB and `utf8mb4`. Each table has an auto-increment `id` unless noted.
- Timestamps are UTC. Calendar dates (start date, planned date) are `DATE` values in the app time zone (ADR-023).
- Content has stable text keys such as `M01-S01`, unique inside its version.
- Every relationship has a foreign key.
- Content tables, drafts, and self-marks also carry Laravel's `created_at` and `updated_at`. The model for `resources` is `LearningResource`, because `Resource` is a reserved word in PHP.

## Overview

```mermaid
erDiagram
    programs ||--o{ curriculum_versions : has
    curriculum_versions ||--o{ courses : has
    courses ||--o{ modules : has
    modules ||--o{ lessons : has
    lessons ||--o{ activities : has
    lessons ||--o{ resources : has
    curriculum_versions ||--o{ projects : has
    curriculum_versions ||--o{ self_check_prompts : has
    users ||--o{ enrollments : has
    curriculum_versions ||--o{ enrollments : pins
    enrollments ||--o{ study_plans : has
    study_plans ||--o{ planned_sessions : has
    enrollments ||--o{ activity_completions : has
    enrollments ||--o{ submissions : has
    submissions ||--o{ submission_checks : has
    enrollments ||--o{ self_check_attempts : has
    self_check_attempts ||--o{ self_check_marks : has
```

## Content tables

Frozen once their version is published (ADR-011). Only a resource link repair may change a published row.

| Table | Main columns | Unique |
| --- | --- | --- |
| `programs` | key, title | key |
| `curriculum_versions` | program_id, number, state (draft, published), published_at, published_by | program_id + number |
| `courses` | curriculum_version_id, key, title, position | curriculum_version_id + key |
| `modules` | course_id, key, title, position | course_id + key |
| `lessons` | module_id, key, position, title, outcome, recommended_lesson_id, minutes_min, minutes_max, sections (ordered names and Markdown), review_prompt | module_id + key |
| `activities` | lesson_id, key, required, kind (standard, setup choice), checklist (keys and labels) | lesson_id + key |
| `resources` | lesson_id, role (primary, fallback, optional), title, url (empty for the lesson itself), access label, position | lesson_id + position |
| `projects` | curriculum_version_id, key, title, scope, brief, allowed statuses, allowed reasons | curriculum_version_id + key |
| `project_criteria` | project_id, key, name, check type (machine, self, partly machine), position | project_id + key |
| `project_cases` | project_id, case_key, expected_status, expected_reason, position | project_id + case_key |
| `project_files` | project_id, label, filename, content | project_id + filename |
| `self_check_prompts` | curriculum_version_id, lesson_id, position, prompt, explanation | lesson_id + position |

A "course" groups modules. A later version can use it to offer tool tracks without changing existing data.

## Learner tables

| Table | Main columns | Unique |
| --- | --- | --- |
| `users` | name, email, password hash, is_admin, remember token | email |
| `enrollments` | user_id, program_id, curriculum_version_id, enrolled_at | user_id + program_id |
| `study_plans` | enrollment_id, number, start_date, weekdays, created_at | enrollment_id + number |
| `planned_sessions` | study_plan_id, lesson_id, planned_date | study_plan_id + lesson_id |
| `activity_completions` | enrollment_id, activity_id, completed_at, review_answer, confirmed checklist, run choice, run note | enrollment_id + activity_id |
| `submission_drafts` | enrollment_id, project_id, method, rows, limitation | enrollment_id + project_id |
| `submissions` | enrollment_id, project_id, revision, method, rows, limitation, content_hash, state, submitted_at, checked_at | enrollment_id + project_id + revision |
| `submission_checks` | submission_id, case_key, expected and reported status and reason, matches | submission_id + case_key |
| `criterion_self_checks` | enrollment_id, project_criterion_id, checked, note | enrollment_id + project_criterion_id |
| `self_check_attempts` | enrollment_id, lesson_id, number, answers, form_token, submitted_at | enrollment_id + lesson_id + number; enrollment_id + form_token |
| `self_check_marks` | self_check_attempt_id, self_check_prompt_id, mark | attempt + prompt |
| `audit_logs` | actor_id (may be empty), action, subject type and id, reason, old values, new values, created_at | none |

Laravel's own session and cache tables are added in Phase 2. The check runs during the request, so the first slice needs no job queue.

## Rules the schema carries

- **Once only:** the unique keys above stop double enrollment, double completion, and duplicate revisions under concurrent requests. A revision or attempt number is assigned while the enrollment row is locked.
- **Plans:** the current plan is the highest number. A new plan leaves out completed sessions, so their planned dates stay as they were (ADR-025). A session's planned date is its row in the newest plan that contains it.
- **Deleting a learner (ADR-028):** removing a `users` row removes, through cascading keys, everything from enrollments downward. Their sign-in sessions are removed too. Audit entries stay, with the actor left empty, and never hold a learner's name or email.
- **Content in use:** learner tables restrict deletion of the content they point to.
- **Frozen versions:** MySQL cannot express this with keys, so the app refuses changes to published content in one place that the importer, admin actions, and models all pass through, with tests (AC-E4).

## Content files

The importer reads structured files instead of parsing prose. M01 is in [content/m01](../content/m01/).

```text
content/m01/
  module.yaml         program, version number, course, module, order of sessions
  s01.md ... s07.md   header: key, title, outcome, recommended session, minutes,
                      resources with access labels, checklist, review prompt,
                      and for session 5 the kind "setup_choice"
                      body: one "##" heading per section of the lesson
  p01-segment.yaml    brief, criteria, cases and expected results, allowed values, files
  self-check.yaml     five prompts and their public explanations
```

The import fails, and saves nothing, if a session has no stable key, or a required activity has no primary resource or no fallback (AC-E6, AC-E8). A content check refuses a hidden scoring key (AC-K4).

A resource is `primary`, `fallback`, or `optional`. Optional links are extra help: a session can be completed without them (ADR-035). A field the importer does not know is refused, so a typo cannot be dropped silently. Links in lesson text must be full addresses.

`content:import` creates or rebuilds a draft. The same files change nothing. A published version is never changed: changed files need a new version number, and a link repaired after publishing is not treated as a change. `content:publish` asks first and writes an audit entry.

## Not in this design

Reviewers, XP and streaks, portfolio, notifications, file uploads, more than one program, moving a learner to a newer version, and data export.
