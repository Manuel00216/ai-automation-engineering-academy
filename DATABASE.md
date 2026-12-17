# Data model and integrity plan

**Status:** conceptual model for Phase 1 ERD design. Exact columns, migrations, indexes, and retention periods are not finalized. MySQL is the proposed application store; n8n keeps its own internal store.

## Core relationships

```text
program -> curriculum_version -> course -> module -> lesson -> activity
curriculum_version -> project -> project_task
user -> enrollment -> activity_progress / project_submission / assessment_attempt
project_submission -> rubric_result -> optional portfolio_item
```

## Entity groups

| Group | Proposed tables | Critical rule |
| --- | --- | --- |
| Published content | programs, curriculum_versions, courses, modules, lessons, learning_activities | Stable public IDs and order; published versions immutable or corrected through explicit revision. |
| Sources | resources, lesson_resources | Access class, provider, URL, last verified date, fallback, license note. |
| Learner state | users, enrollments, lesson_progress, activity_progress, study_sessions, learning_journals | Ownership on every private query; unique progress per enrollment and activity. |
| Projects | projects, project_tasks, project_requirements, project_submissions, project_task_progress | Submission revision history; stable project/version reference. |
| Assessment | assessments, questions, question_options, assessment_attempts, assessment_answers, rubric_criteria, rubric_results | Versioned answer keys and scoring rules; no key exposure to learners. |
| Portfolio/skills | portfolio_items, skills, user_skills | Portfolio only contains learner-selected shareable entries; mastery cites evidence. |
| Engagement | xp_transactions, achievements, user_achievements, learning_streaks, daily_goals, learning_schedules | Server-side unique reward source; rest days and reschedules preserve completion history. |
| Operations | notification_preferences, notifications, push_subscriptions, notification_deliveries, integration_events, audit_logs | Opt-in, dedupe, expiry, sanitized logs, no routine admin progress reports. |

## Constraints to implement

1. `enrollments`: unique user + curriculum version where that is the chosen enrollment policy; explicit status for repeat enrollments.
2. `activity_progress`: unique enrollment + activity; a transaction records completion and any reward ledger entry.
3. `assessment_attempts`: each attempt points to the exact assessment and curriculum version; answers and scoring use that version's keys.
4. `project_submissions`: revision number unique within enrollment + project, with immutable submitted evidence and append-only review outcomes.
5. `xp_transactions`: unique source event + reward type to prevent replay across devices.
6. `integration_events` and `notification_deliveries`: unique external/delivery keys with bounded retry states.
7. Foreign keys, owner/version/status indexes, UTC timestamps, and authorized access paths are required for all learner data.

## Version correction question

Choose whether a typo/resource-link correction can update a published version in place while substantive objectives, fixtures, keys, and rubrics require a new version. Record a migration path for learners who opt in. This decision must precede migrations and content import code.

Public Git content cannot be the secret store for scored assessment keys. See `docs/ASSESSMENT_POLICY.md` and the open decision in `docs/DECISIONS.md`.
