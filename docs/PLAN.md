# Product and implementation plan

**State:** Phase 1 and Phase 2 gates closed (ADR-029, ADR-033); the foundation has accounts, a layout, and the database tables, and Phase 3 has started (see the [Module 1 build order](#phase-3-build-order-module-1)). No usable LMS exists yet. This document is the canonical product scope, experience specification, phase roadmap, and task queue. The 90 learner study sessions are separate from the development schedule. “P0” means essential release priority; “Phase 0” means predevelopment.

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
| P1 high | Portfolio, flexible calendar (changing the start date and study days is already in the first slice, ADR-025), XP ledger, goals, streaks, achievements, mastery ranks | Engagement does not substitute for competency; missed dates do not erase work. |
| P2 enhancement | Installable PWA, connected-device sync, opt-in reminders/push, selected offline reading | No private grades, keys, or credentials cached; offline writes clearly unavailable. |
| P3 future | Optional AI tutor, recommendations, advanced analytics | Core learning works when integrations fail. |

### P0 behavior to test

1. Guest sees a public catalog; private records remain inaccessible.
2. Enrollment pins a published curriculum version and learner start date.
3. Lesson shows objective, prerequisites, original explanation, free source/fallback, guided and independent work, tests, and evidence prompt.
4. Server records completion once and resumes the next unfinished required activity.
5. Project submissions retain revisions and a visible check state; open-book knowledge checks retain formative attempts and explanations.
6. Dashboard separates required learning completion, validated project progress, demonstrated skill mastery, and schedule position. XP and streaks are engagement only.
7. Only authorized admins publish; learners cannot read/write another learner's data.
8. Essential flows work with keyboard and narrow/desktop layouts.

## Experience direction

Navigation: Home, Learn, Projects, Skills, Resources, Portfolio, Profile; admin tools separate. Desktop uses a sidebar, central visual path, and optional progress panel. Mobile uses a vertical path, touch-sized cards, and bottom navigation. The path is one ordered list with state words, so no separate text list is built (ADR-035). Provide a readable lesson area, visible focus, clear error/offline states, and progress labels that do not rely on color alone. Learners may revisit completed/reference lessons. Rescheduling must preserve original planned and actual dates. No public leaderboard, limited lives, paid streak recovery, or pressure messaging. Use original engineering-themed visuals, not copied branding or assets. First-slice screens, flows, and responsive states are drafted in [UX.md](UX.md), which also records how a Duolingo-style guided path is used as a reference only.

## One-phase-at-a-time procedure

Only one development phase is active at a time. For each phase: prepare the listed artifacts, implement its bounded scope, run its specific checks, record evidence in [STATUS.md](STATUS.md), and close its gate before starting the next phase. A plan or draft is not a passed gate. Re-estimate after the first usable learning slice; the blueprint's 35–51 working-day total is historical and not a release commitment.

| Phase | Bounded work | Exit gate |
| --- | --- | --- |
| 0. Pilot specification and decisions | Author M01's seven lessons and P01 V1 with synthetic fixtures and a free route. Decide evidence states, public answer-key boundary, first scoring rule, and content version rule. Record local development assumptions. | Content is reviewable and internally checked; decisions needed for the first schema are recorded. A live beginner trial follows the usable slice in Phase 4. |
| 1. First-slice design | Detail frontend flows and responsive states for guest/learner/admin; backend actions, authorization and failure paths; a first-slice ERD and content schema. Map each M01/P01 outcome to acceptance checks. | UX flows, service boundaries, entity/constraint list, and acceptance examples reviewed. No unresolved decision blocks migrations. |
| 2. Foundation | Pin supported Laravel/PHP/Livewire/MySQL versions; scaffold app, auth/policies, first-slice migrations, seed fixtures, responsive shell, and repeatable local setup. | Clean install and auth/ownership/migration tests pass. |
| 3. Learning loop | Import versioned M01 content; build public catalog, lesson view, activity completion (with the session 5 setup choice, ADR-035), resume, and a basic schedule the learner can change (ADR-025). | A learner can complete and resume M01; repeated completion and cross-user access tests pass. |
| 4. Project and assessment slice | Build the M01/P01 kickoff task, submission revisions, rubric/check states, M01 assessment attempts, and four distinct progress measures for the slice. Run the first learner pilot and revise content/time. | M01 and P01's first validation segment work end to end on free tools with normal/failure cases; pilot findings and test evidence recorded. P01 V1 storage follows with M02 in Phase 5. |
| 5. Curriculum expansion | Author and publish M02–M16 and P02–P10 in reviewed batches: n8n foundations/advanced, then Make, then Zapier/capstone. Add portfolio and skill evidence as their content becomes ready. | Each batch passes content, free-route, assessment, and end-to-end checks before the next batch. All required content exists for P0 release. |
| 6. Administration and versioning | Add draft/preview/publish, resource verification, audit, curriculum corrections, and learner-version migration behavior. | A content update preserves prior enrollment, attempts, submissions, and grades. |
| 7. Essential release QA | Security, accessibility, responsive layouts, free-tool path, backup/restore, clean install, and supported browser checks. | P0 release is verified with documented limits. |
| 8. Optional enhancements | After P0 release, consider P1 engagement, P2 PWA/push/offline reading, and P3 AI tutor/analytics as separate gated increments. | Each enhancement passes its own privacy, fallback, and regression checks. |

Testing starts in Phase 2 and continues at every gate; Phase 7 is final release verification. The 90-session course content is produced in batches instead of requiring every manuscript before app scaffolding. This is a reviewed implementation change from the blueprint, recorded in [DECISIONS.md](DECISIONS.md).

## Phase 3 build order: Module 1

Approved on 24 December 2026 (ADR-035). Six small steps, one pull request each; the next step starts after the maintainer has seen the one before it. [STATUS.md](STATUS.md) records which steps are built.

| Step | What gets built | Done when |
| --- | --- | --- |
| 1. Lessons | The lesson files in [content/m01](../content/m01/), with the product rows and the extra help, and the import and publish commands | A wrong file saves nothing. Importing the same files twice changes nothing. A published version refuses changes |
| 2. Study plan | Choosing study days, the date calculation with the dates shown before saving, and the plan in Profile | A learner enrolls once, even after two fast clicks. Unticked days get no session. A new plan moves only unfinished sessions |
| 3. Home and Learn | The next session, sessions completed, On track or Behind, and the path | The counts match the saved records. One learner never sees another’s progress |
| 4. Session page | The lesson, product rows, extra help, the finish box with a draft answer, the stopping place, and the session 5 choice | A session completes once. An empty answer is refused and the text is kept. Nothing typed is lost when the sign-in ends, the internet drops, or the browser closes. On a shared computer, one learner never sees another’s draft |
| 5. Public page and Resources | The page at `/modules/m01` and the list of links | Visitors can read the outline but not the full lessons. Every link says whether it is free and whether it needs an account |
| 6. Final check | A walk through all seven sessions, on a computer and at phone size | All tests pass, the module works with the keyboard only, and the documents are up to date |

Lessons still being written are read in a separate practice database, not the normal local one. Version 1.0 is published after step 4.

## Public launch

The website is to be published on the internet once it is finished, planned for after the Phase 7 gate (ADR-032). No host is chosen and nothing is deployed. Before anyone other than the maintainer uses a public copy:

- The password change form has a try limit.
- Password reset and email confirmation work through a mail service (revisits ADR-019).
- A privacy notice says what is stored about a learner, and a learner can have it deleted. Decide self-service deletion and data export (ADR-028).
- The database is backed up automatically, and a restore has been tried.
- The site uses HTTPS with debug mode off, and secrets are set on the host, not committed.
- Who may register is decided.
- Lesson links and resources are checked to be still free and working.
- Running costs are checked on the providers' own pricing pages.

The app's single time zone is also revisited for learners elsewhere (ADR-023).

## Phase 0 work package and handoff

| ID | Deliverable | Completion evidence |
| --- | --- | --- |
| P0-01 | M01-S01 through M01-S07 and the P01 V1 brief, including its first validation segment | Original lesson text, prerequisites, exercises, synthetic fixture, normal/failure expectations, rubric, time estimates |
| P0-02 | Assessment and evidence contract | Open-book self-checks, automated/reviewer labels, and proposed score boundary recorded |
| P0-03 | Curriculum version contract | Stable IDs, correction vs new-version rule, learner history behavior recorded |
| P0-04 | Local development profile | Supported tool versions for the pilot, local n8n route, and hardware measurement plan documented |

P0-01 through P0-04 have an internally reviewed draft, local n8n run evidence, first-slice assessment/version decisions, and a local tooling profile. The gate is closed with the limitations recorded in [STATUS.md](STATUS.md). Phase 1 must translate these contracts into first-slice screens, actions, authorization, entities, and acceptance examples before Phase 2 scaffolding. P08/P09 exact free-plan recipes are verified before their Phase 5 content batch. A real beginner trial is scheduled after Phase 4 produces an interactive slice; it is not a prerequisite for setting up Laravel.
