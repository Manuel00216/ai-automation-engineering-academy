# Product requirements and acceptance

**Status:** proposed specification for Phase 1 review. This file defines behavior that engineering and content authors can test. The public repository does not yet contain an LMS.

## Users and outcomes

| User | Needs to do | Evidence of success |
| --- | --- | --- |
| Guest | Understand the program, prerequisites, cost policy, and project expectations | Can browse catalog and resource access labels without an account |
| Learner | Enroll, follow a flexible path, practice, submit evidence, assess skills, resume | Can finish and resume a complete module/project with retained history |
| Content administrator | Draft, preview, publish, and correct content safely | Published version changes do not silently alter existing scores |
| Reviewer, if offered | Evaluate evidence against a rubric | Result records reviewer, criterion scores, feedback, and revision history |

## P0 functional requirements

| ID | Requirement | Acceptance example |
| --- | --- | --- |
| FR-01 | Public program catalog | Guest can view courses, modules, prerequisites, project list, and resource access class; private learner records are inaccessible. |
| FR-02 | Enrollment and curriculum pin | New enrollment selects a published version and start date; future content publication does not overwrite its activity history. |
| FR-03 | Lesson player | Learner sees objective, explanation, resource/fallback, guided and independent tasks, tests, expected output, and evidence prompt. |
| FR-04 | Completion and resume | Required activity completion is recorded once and resume points to the next unfinished required task. Replaying a request does not create duplicate progress. |
| FR-05 | Project evidence | Learner can submit a revision tied to project/version, attach permitted evidence or links, and view its check state and rubric. |
| FR-06 | Assessment attempt | Server checks answers, stores attempt history, and never sends answer keys to unauthorized clients. |
| FR-07 | Separate progress | Dashboard distinguishes required learning completion, accepted projects, demonstrated skill mastery, and schedule position. |
| FR-08 | Ownership and admin control | A learner cannot read or change another learner's records; only authorized admins publish content. |
| FR-09 | Responsive access | Essential learning flows work with keyboard and on narrow and desktop viewports. |

## Later priorities

P1 adds private portfolio, flexible calendar, XP/achievements/streaks and mastery-based ranks. P2 adds installable PWA, selected offline reading, and opt-in reminders/push. P3 may add optional AI feedback and recommendations. These priorities do not change the P0 acceptance gate.

## Quality requirements

- Mandatory lessons work without paid trials, a payment card, paid AI credits, or real customer data.
- Store UTC timestamps and display dates in the learner's timezone. Planned and actual completion dates remain distinct.
- Use clear pending, success, failure, and offline states. A failed optional integration must not block lesson reading or local LMS progress.
- Protect passwords, secrets, private journal entries, assessment keys, uploaded evidence, and workflow credentials.
- A fresh install and a backup/restore test are required before public release.

## Open product decisions

The [assessment policy](docs/ASSESSMENT_POLICY.md) proposes precise check states and score rules, but reviewer capacity and graduation criteria need approval. The [data model](DATABASE.md) and content version correction policy also remain Phase 1 decisions.
