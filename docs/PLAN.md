# Product and implementation plan

**State:** Phase 0 planning; no LMS exists yet. This document is the canonical product scope, experience specification, phase roadmap, and task queue. The 90 learner study sessions are separate from the development schedule. “P0” means essential release priority; “Phase 0” means predevelopment.

## Learner promise and boundaries

Help a beginner gradually design, build, test, and explain AI-assisted business automations. The target is portfolio-ready junior competency, without promising expert mastery, accreditation, employment, or clients. Mandatory work uses synthetic or authorized sandbox data and has a no-cost route without a card, paid trial, or AI subscription.

| User | Required outcome |
| --- | --- |
| Guest | Browse the program, prerequisites, projects, and resource access labels. |
| Learner | Enroll, resume, complete activities, submit evidence, take assessments, and see distinct progress measures. |
| Content administrator | Draft, preview, publish, and correct versioned content without changing existing learner history. |
| Reviewer, if offered | Record criterion scores, feedback, and revision history against a published rubric. |

## Release priorities

| Priority | Scope | Acceptance gate |
| --- | --- | --- |
| P0 essential | Accounts, versioned catalog/lessons, project tasks, assessments, evidence, progress, responsive UI | A learner completes and resumes one module/project; ownership, grading states, and duplicate protection work. |
| P1 high | Portfolio, flexible calendar, XP ledger, goals, streaks, achievements, mastery ranks | Engagement does not substitute for competency; missed dates do not erase work. |
| P2 enhancement | Installable PWA, connected-device sync, opt-in reminders/push, selected offline reading | No private grades, keys, or credentials cached; offline writes clearly unavailable. |
| P3 future | Optional AI tutor, recommendations, advanced analytics | Core learning works when integrations fail. |

### P0 behavior to test

1. Guest sees a public catalog; private records remain inaccessible.
2. Enrollment pins a published curriculum version and learner start date.
3. Lesson shows objective, prerequisites, original explanation, free source/fallback, guided and independent work, tests, and evidence prompt.
4. Server records completion once and resumes the next unfinished required activity.
5. Project submissions retain revisions and a visible check state; quizzes retain attempts without exposing protected keys.
6. Dashboard separates required learning completion, accepted project progress, demonstrated skill mastery, and schedule position. XP and streaks are engagement only.
7. Only authorized admins publish; learners cannot read/write another learner's data.
8. Essential flows work with keyboard and narrow/desktop layouts.

## Experience direction

Navigation: Home, Learn, Projects, Skills, Resources, Portfolio, Profile; admin tools separate. Desktop uses a sidebar, central visual path, and optional progress panel. Mobile uses a vertical path, touch-sized cards, and bottom navigation. Provide a linear text alternative to the visual path, readable lesson area, visible focus, clear error/offline states, and progress labels that do not rely on color alone. Learners may revisit completed/reference lessons. Rescheduling must preserve original planned and actual dates. No public leaderboard, limited lives, paid streak recovery, or pressure messaging. Use original engineering-themed visuals, not copied branding or assets.

## Development phases and gates

Estimates below come from the blueprint and are provisional. Phase 1's original content workload must be re-estimated after a beginner pilot.

| Phase | Estimate | Main deliverable | Exit gate |
| --- | --- | --- | --- |
| 0. Planning | Added | Repo baseline, M01/P01 pilot, free-path, scoring and version decisions | Pilot evidence and decisions below complete |
| 1. Requirements/content | 7–10 working days | Final requirements/UX/ERD, original lesson manuscripts, exact sources, 15 briefs/fixtures, assessment rubrics/banks, license review | Curriculum, priorities, schema reviewed |
| 2. Foundation | 2–3 days | Laravel/Livewire/MySQL, auth/policies, migrations, seed tests, responsive shell | Clean local install and auth tests |
| 3. Learning management | 4–6 days | Versioned loader, catalog, lesson player, visual path, resume, flexible calendar | Learner completes/resumes module |
| 4. Projects/assessments | 4–6 days | Tasks, submissions, quizzes, rubrics, revision | End-to-end project/assessment |
| 5. Progress/portfolio | 3–4 days | Four progress measures, skills, journal, portfolio, charts; P1 engagement where ready | Correct calculations/deduplication |
| 6. Administration | 3–4 days | Draft/publish, resource links, versioning, audit | Update preserves history |
| 7. Enhancements | 3–5 days plus provisional 5–8 PWA allowance | Optional PWA, push, offline reading, n8n/AI adapters | Privacy and graceful fallback |
| 8. QA/release | 4–5 days | Security, accessibility, responsive/PWA, backup/restore, clean install | Verified release and limits documented |

The blueprint's overall 35–51 working-day estimate is not a committed release date.

## Phase 0 exit gate and immediate tasks

| ID | Work | Evidence required |
| --- | --- | --- |
| P0-01 | Complete M01's seven lessons and P01 V1 | Original text, synthetic fixtures, normal/failure cases, rubric, free route, time estimates |
| P0-02 | Pilot with true beginners | Observed completion times and confusion points; revise workload without publishing private learner data |
| P0-03 | Decide grading/check authority and final score | Recorded decision covering self-check, automation, human review, 80% calculation, retries |
| P0-04 | Prove P08/P09 no-cost recipes | Exact connectors, step counts, credits/tasks, local fallback, verification date |
| P0-05 | Decide curriculum correction/version policy | Recorded rule for answer keys, rubrics, enrollments, migrations |
| P0-06 | Define development and reachable deployment profiles | Minimum hardware, HTTPS/cross-device expectations, backup/restore |

After these gates, Phase 1 writes the full course. See [STATUS.md](STATUS.md) for what is actually complete, and [DECISIONS.md](DECISIONS.md) for unresolved choices.
