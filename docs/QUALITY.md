# Development and release quality

**State:** working standards and planned tests. A first set of account and access tests runs with `php artisan test` (see the [README](../README.md#run-it-locally)); there is no CI yet. [STATUS.md](STATUS.md) records verified results.

## Engineering rules

1. Keep domain rules in authorized Laravel actions/services, not privileged UI components or external workflows. MySQL is authoritative for enrollment, grades, and progress.
2. Authorize every private read/write and admin action. Validate server input, bound uploads, sanitize Markdown/logs, and protect credentials. Public knowledge checks are open-book.
3. Use constraints and transactions for completion, submissions, attempts, and XP; replay and concurrent actions must not double-award.
4. Keep stable content IDs and learner history across curriculum versions. Do not silently change published scoring.
5. Pin versions at implementation, document install/migration/seed/test commands, and use synthetic or authorized fixtures.
6. Never commit `.env`, real learner/customer data, credentials, or unsanitized workflow exports.
7. Each required lesson follows the contract in [CURRICULUM.md](CURRICULUM.md); verify an exact free route before publishing.

## Verification matrix

| Area | Minimum checks | Gate |
| --- | --- | --- |
| Beginner content | Original M01/P01 draft with free route and normal/failure fixture; then observed learner time on a usable slice | Phase 0 draft; Phase 4 learner trial |
| Identity | Guest limits, ownership, admin publish, cross-user denial | Phase 2 onward |
| Versioning | Enroll/pin, publish correction, retain attempts/rubrics/progress | Phases 3/6 |
| Grading/progress | Required vs optional, formative open-book score, fixture validation, duplicate/concurrent completion, revisions | Phases 4/5 |
| AI/projects | Invalid, duplicate, timeout, uncertain, unsupported, escalation, approval | Phases 4/7 |
| Integrations | Missing service/model, rate limit, invalid JSON, retry cap, replay, sanitized log | Phase 7 |
| UX/accessibility | Keyboard/focus, narrow and desktop content, chart text alternative, clear errors | Phase 4 minimum checks; Phase 7 full review |
| PWA/notifications if shipped | Cache update/logout, no private data/key cache, offline write notice, opt-in/quiet hours/dedupe | P2 gate |
| Operations | Fresh install, restart persistence, MySQL/n8n/content backup and restore | Release |

## Evidence required to close a gate

Record date, environment/version, command or manual procedure, fixture, expected and actual result, reviewer, and linked issue for failures. A green test run does not replace beginner content trials or manual accessibility review. No untested feature is “verified.”

## P0 minimum acceptance

A learner completes and resumes a mandatory module and project with clear evidence status. Auth, ownership, duplicate protection, curriculum pinning, and formative score calculations pass tests. A graduation score requires the later full set of validated rubrics and its own release gate. Core LMS behavior works when n8n, Make, Zapier, Ollama, Gemini, or push is unavailable. Sensitive outgoing messages and financial drafts require human approval.

## First-slice acceptance examples (Phase 1 draft)

**Status: reviewed by the maintainer on 18 December 2026; the account examples and the data-level parts of AC-A3, AC-A9, and AC-E4 are tested (see [STATUS.md](STATUS.md)).** Drafted 18 December 2026 for the M01 pilot and the P01 first segment only. Each example becomes an automated test or a manual check at the phase shown; STATUS.md lists which are tested. They use synthetic data from the [public fixtures](../content/pilot/fixtures/products.csv) and four personas: Guest, Learner A, Learner B, and Admin. They do not define a graduation score. Where an example depends on a first-slice decision, it names it (OQ-1 to OQ-5, or an ADR in [DECISIONS.md](DECISIONS.md)). The review changed 21 examples and added 9, for 55 in total. After the review, ADR-025 and ADR-026 added AC-M8 and AC-M9 and changed AC-M6, for 57 in total; those three have not been through a review. ADR-027 and ADR-028 then added AC-A7 to AC-A9, for 60 in total; these have not been through a review either.

**Decision (OQ-4, ADR-015).** Each M01 session is one required activity, so the pinned slice version has seven. If a later decision splits a session into several activities, the arithmetic changes but the rules do not.

**Conventions.** IDs are stable: never renumber, and retire an example with a note. *Level*: Unit is one rule with no web request; Feature is a request or Livewire action against a test database; Browser is a real browser; Manual is a person following the steps. *Phase* is the [PLAN](PLAN.md) phase whose gate first runs it. Every outcome is computed on the server. A request that claims a state the server rules do not support is refused and changes nothing. Evidence labels follow ADR-010: *submitted*, *self-checked*, *automatically validated*, *needs revision*, and *human-reviewed*. They are separate labels on a submission, not one chain.

### Access and ownership

| ID | Given / When / Then | Level | Phase | Source |
| --- | --- | --- | --- | --- |
| AC-A1 | **Given** a Guest, **when** they open the public catalog, **then** they see the program, the M01 title, its seven sessions, and resource access labels, and no learner data. | Feature | 3 | PLAN behavior 1 |
| AC-A2 | **Given** a Guest, **when** they open a progress, submission, or self-check page, **then** they are sent to sign in and nothing about any learner is returned. | Feature | 3, 4 | PLAN behaviors 1, 7 |
| AC-A3 | **Given** Learner A has progress, a submission, and a self-check attempt, **when** Learner B requests each by its ID, **then** access is denied and the response does not reveal whether the record exists. | Feature | 3, 4 | PLAN behavior 7 |
| AC-A4 | **Given** Learner A, **when** they call an admin action (import, publish, edit content), **then** it is denied and no content or version changes. | Feature | 2 | PLAN behavior 7 |
| AC-A5 | **Given** a Guest, or a signed-in learner who is not enrolled, **when** they open a session page, **then** no lesson text is returned; the Guest is sent to sign in and the learner to enrollment. | Feature | 3 | ADR-020 |
| AC-A6 | **Given** a Guest, **when** they register with a display name, email, and password, **then** one account is created and they are signed in. An email that is already registered creates no second account, a wrong password is refused without saying whether the email is registered, and a maintainer console command can set a new password. | Feature | 2 | ADR-019 |
| AC-A7 | **Given** Learner A is signed in, **when** A signs out, **then** the session ends and opening a private page asks for sign-in again. | Feature | 2 | ADR-027 |
| AC-A8 | **Given** A on Profile, **when** A changes the display name, or changes the password giving the current one, **then** only A's account changes. A wrong current password changes nothing, and the email cannot be changed. | Feature | 2 | ADR-027 |
| AC-A9 | **Given** A has an enrollment, completions, submissions, and self-check attempts, **when** the maintainer runs the account removal command for A and confirms, **then** A's account and every record under it are gone and A cannot sign in, while other learners and all content are unchanged. | Feature | 4 | ADR-028 |

### Enrollment, versions, and content import

| ID | Given / When / Then | Level | Phase | Source |
| --- | --- | --- | --- | --- |
| AC-E1 | **Given** curriculum v1.0 is published, **when** Learner A enrolls with a start date (today or later) and study weekdays, **then** the enrollment stores v1.0, the date, and the weekdays, and Learn offers M01-S01 as the next activity. A past start date, or no weekday, is refused. | Feature | 3 | PLAN behavior 2, ADR-018 |
| AC-E2 | **Given** Learner A is enrolled, **when** enrollment is sent again (double click, second device, or two simultaneous requests), **then** exactly one enrollment exists and A sees it. | Feature | 3 | QUALITY rule 3 |
| AC-E3 | **Given** A is on v1.0 and has completed S01 and S02, **when** Admin publishes v1.1 with a corrected lesson, **then** A keeps v1.0 content, expected outcomes, and rubric with progress and attempts unchanged, a new Learner B enrolls on v1.1, and an audit entry records who published what. | Feature | 6 | ADR-011 |
| AC-E4 | **Given** v1.0 is published, **when** the import command, an admin form, or a model update tries to change its lessons, questions, fixtures, rubrics, weights, or required activities, **then** it is refused and the change must be a new version. | Feature | 3 | ADR-011 |
| AC-E5 | **Given** a published lesson with a dead resource link, **when** Admin repairs the link, **then** learners see the new link, an audit entry records who, when, why, and the old and new values, and no expected outcome or score changes. | Feature | 6 | ADR-011 |
| AC-E6 | **Given** the M01 content files, **when** the import runs twice, **then** the stable IDs and records are identical with no duplicates. A lesson without a stable ID fails the import, and a failed import saves nothing. | Feature | 3 | PLAN Phase 3 |
| AC-E7 | **Given** learner history exists on v1.0, **when** the import runs again on unchanged files, **then** no enrollment, progress, attempt, or submission changes. | Feature | 3 | ADR-011 |
| AC-E8 | **Given** the importer reads M01, **when** a required activity has no primary resource or no fallback, **then** the import fails and names the activity. | Unit | 3 | CURRICULUM lesson definition of ready |

### Lessons, completion, and resume

| ID | Given / When / Then | Level | Phase | Source |
| --- | --- | --- | --- | --- |
| AC-L1 | **Given** M01-S03, **when** Learner A opens it, **then** the page shows objective, prerequisite, estimated time, original explanation, free source with its access label and fallback, guided practice, independent build, evaluate, evidence prompt, and review prompt. | Manual | 3 | PLAN behavior 3 |
| AC-L2 | **Given** A has completed nothing, **when** A ticks every evidence item for S01, writes a non-blank review answer, and marks it complete, **then** one completion is recorded with that answer and a server timestamp, and learning progress reads 1 of 7. An unticked item or a blank answer records nothing. The answer is stored as plain text and length-limited. | Feature | 3 | PLAN behavior 4, ADR-017 |
| AC-L3 | **Given** A already completed S01, **when** completion is sent again (double click, retry, second tab or device, or two simultaneous requests), **then** one completion exists with the first timestamp and the first saved answer, and progress still reads 1 of 7. | Feature | 3 | PLAN behavior 4 |
| AC-L4 | **Given** A completed S01 to S03 and closed the browser, **when** A signs in on another device, **then** Learn says to continue with M01-S04 and S01 to S03 are marked complete and still readable. | Feature | 3 | PLAN behavior 4 |
| AC-L5 | **Given** A has completed S01 to S03 only, **when** A opens S05, **then** it opens with a notice that S04 is a recommended prerequisite, A may complete it, and the continue pointer still shows S04 (OQ-5). | Feature | 3 | PLAN behavior 4 |
| AC-L6 | **Given** S05 and A cannot run n8n, **when** A chooses that they could not run n8n, writes a short note on what failed, ticks that the paper workflow is done, and answers the review prompt, **then** S05 is completed, labeled self-checked as a setup failure or paper fallback, and never shown as a run result. The paper workflow stays with the learner. | Feature | 3 | M01-S05, ADR-017, ADR-035 |
| AC-L7 | **Given** A has not submitted P01 results, or they have not passed, and has made no self-check attempt, **when** A completes S06 or S07, **then** the completion is recorded. | Feature | 4 | ADR-017 |

### Evidence and the P01 first segment

Decided for the first slice (OQ-1, ADR-012): the learner types a results table with one row per case (`case_id`, `validation_status`, `reason`) and a short limitation statement. The first slice has no file upload. Expected outcomes are public (ADR-009) and come from the learner's pinned version:

| Case | validation_status | reason |
| --- | --- | --- |
| C01 | ready_for_next_check | none |
| C03 | needs_correction | missing_sku |
| C04 | needs_correction | invalid_price |

| ID | Given / When / Then | Level | Phase | Source |
| --- | --- | --- | --- | --- |
| AC-P1 | **Given** Learner A opens the P01 task, **then** they see the brief, links to `products.csv`, the starter workflow, and `expected.csv` labeled as the full project's answers, and the five rubric criteria labeled machine-checked, self-attested, or, for Failure evidence, partly machine-checked. | Feature | 4 | P01 rubric |
| AC-P2 | **Given** a draft results table, **when** A saves without submitting, **then** it is a draft, visible only to A, and counts for nothing. | Feature | 4 | ADR-010 |
| AC-P3 | **Given** A states the results came from n8n, **when** A submits the three rows above and a non-empty limitation, **then** the validator marks the Working segment criterion *automatically validated*, lists the three case checks, and the label says it compares reported results and does not prove the workflow ran. Revision 1 is kept. | Unit, Feature | 4 | ADR-010, P01 rubric |
| AC-P4 | **Given** A submits C03 as `ready_for_next_check`, **then** the validator fails C03 and names the case, field, expected value, and reported value, the submission is *needs revision*, and no validated label appears. **When** A corrects and resubmits, **then** revision 2 is stored and revision 1 stays viewable. | Feature | 4 | PLAN behavior 5 |
| AC-P5 | **Given** A submits only C01 and C03, **then** the submission is not validated and the message says C04 is missing. | Unit | 4 | P01 rubric |
| AC-P6 | **Given** a row with an unknown `case_id`, or a status or reason outside the allowed lists (for example `approved` or `published`), **then** it is rejected with a message, because the segment never produces those outcomes. | Unit | 4 | M01-S06 |
| AC-P7 | **Given** A declares a paper fallback with no n8n run, **then** the submission is labeled self-checked only and is never automatically validated, even if the values match. | Feature | 4 | P01 free route |
| AC-P8 | **Given** the same submit request is sent twice, **then** one revision exists; **given** changed content, **then** the next revision is created. | Feature | 4 | QUALITY rule 3 |
| AC-P9 | **Given** a crafted request that sets the state to automatically validated, or edits another learner's revision, **then** it is refused and the state is unchanged. State comes only from the server validator. | Feature | 4 | ADR-010, PLAN behavior 7 |
| AC-P10 | **Given** the first slice, **then** no screen offers or shows *human-reviewed*. The label exists only when a reviewer role with an assignment exists. | Feature | 4 | ADR-010 |
| AC-P11 | **Given** free-text fields containing HTML or script, **then** they are stored as text, displayed sanitized, and length-limited, and the form warns against credentials and real customer data. | Feature | 4 | QUALITY rule 2 |
| AC-P12 | **Given** A's pinned version v1.0 and a later v1.1 with different expected outcomes, **when** A resubmits, **then** validation uses the v1.0 outcomes. | Feature | 6 | ADR-011 |
| AC-P13 | **Given** A states the results came from n8n and all three rows match, **when** the limitation is blank, **then** the submission is not validated and the message says the limitation is missing. | Unit | 4 | P01 rubric |
| AC-P14 | **Given** the self-attested criteria, **when** A ticks or unticks one, **then** it shows as self-checked or not yet self-checked, and whether the segment counts as validated does not change. | Feature | 4 | ADR-021 |
| AC-P15 | **Given** revision 1 passed, **when** A submits a later revision that does not match, **then** the new revision is kept and marked *needs revision*, revision 1 keeps its validated label, and the project measure still counts the segment. | Feature | 4 | ADR-024 |

### M01 open-book self-check

| ID | Given / When / Then | Level | Phase | Source |
| --- | --- | --- | --- | --- |
| AC-K1 | **Given** S07, **when** A opens the self-check, **then** the five open-book prompts appear with a statement that it is formative, not a secure exam. | Manual | 4 | M01-S07, ADR-009 |
| AC-K2 | **Given** the five prompts, **when** A submits a non-blank answer to each, **then** an attempt with its number, timestamp, and answers is stored, the public explanations are shown, the label is self-checked, and there is no pass or fail threshold (OQ-3). A blank answer stores no attempt. Answers are stored as plain text and length-limited. | Feature | 4 | ADR-009 |
| AC-K3 | **Given** A retries, **then** attempt 2 is stored and attempt 1 is unchanged. Nothing is overwritten or averaged. A double click or repeated request creates only one attempt. | Feature | 4 | PLAN behavior 5 |
| AC-K4 | **Given** content files under `content/`, **when** the lint runs, **then** it fails if a question declares a hidden scoring key. | Unit | 3 | ADR-009 |
| AC-K5 | **Given** a stored attempt, **when** A marks a prompt Covered, Partly, or Not yet, or changes a mark, **then** the mark is saved with that attempt, the answers do not change, no total is computed, and skill mastery stays "not yet measured". | Feature | 4 | ADR-022 |

### Progress measures

| ID | Given / When / Then | Level | Phase | Source |
| --- | --- | --- | --- | --- |
| AC-M1 | **Given** A completed S01 to S03, **then** Home shows separately labeled measures: learning 3 of 7 (43%), project (OQ-2), skill mastery as "not yet measured" (OQ-3), and schedule as ahead, on track, or behind. No XP or streak appears. | Feature | 4 | PLAN behavior 6, ADR-004 |
| AC-M2 | **Given** S01 is the only due session and A has not completed it, **then** schedule shows behind by 1 session. **When** A completes S01 late, **then** schedule shows on track, both the planned and actual dates are kept, and nothing is locked or removed (UQ-2, ADR-018). | Feature | 3 | PLAN behavior 6 |
| AC-M3 | **Given** an activity flagged optional, **then** learning progress is the same whether or not it is completed. | Unit | 3 | ADR-004 |
| AC-M4 | **Given** a tampered client or Livewire payload that sets a progress or measure value, **then** it is ignored and the server recomputes the value. | Feature | 3, 4 | ARCHITECTURE core path |
| AC-M5 | **Given** the P01 segment is automatically validated, **then** no screen says "P01 accepted" or counts an accepted mandatory project. It says "P01 first segment: automatically validated (reported results)" (OQ-2). | Feature | 4 | ADR-010 |
| AC-M6 | **Given** S01 and S02 are planned before today and neither is completed, **then** schedule reads behind by 2. **Given** S01 is planned today, **then** it reads on track whether or not A has completed it. **Given** no session is planned today or earlier and A has completed S01, **then** it reads ahead by 1. | Unit | 3 | ADR-018, ADR-026 |
| AC-M7 | **Given** the app time zone is Asia/Manila, **when** A completes a session at 07:00 on a Tuesday in Manila (23:00 Monday UTC), **then** the completion is dated Tuesday, and the same time zone decides which sessions are due. | Unit | 3 | ADR-023 |
| AC-M8 | **Given** A completed S01 to S03 and is behind by 2, **when** A chooses a new start date (today or later) and study weekdays, **then** S04 onward get new planned dates, one per chosen study day in order, S01 to S03 keep their planned and actual dates, the earlier plan is kept, and schedule reads on track. | Feature | 3 | ADR-025, ADR-026 |
| AC-M9 | **Given** A is enrolled, **when** A sends a plan change with a past start date or no study day, **then** it is refused and the plan is unchanged. A valid change sent twice creates one new plan. A change never alters completions, submissions, self-check attempts, or the other three measures, and Learner B cannot change A's plan. | Feature | 3 | ADR-025, QUALITY rule 3 |

### Failure and degraded behavior

| ID | Given / When / Then | Level | Phase | Source |
| --- | --- | --- | --- | --- |
| AC-F1 | **Given** n8n is not installed or reachable, **then** every M01 and P01 page, completion, submission, and self-check still works, and no part of the site calls n8n. | Feature | 3, 4 | ADR-003 |
| AC-F2 | **Given** a submission has been saved, **when** the check then fails (a validator error or a failed write of its result), **then** it stays *submitted* and not validated, the learner sees a retry message, and no partial validated label appears. "Check again" checks the same revision without creating a new one. | Feature | 4 | PLAN Phase 4 |
| AC-F3 | **Given** a save fails on the network or server, or because the sign-in expired, **then** the learner sees an error and no success state, the typed text stays on screen, and a retry yields one record. | Browser | 3, 4 | QUALITY rule 3 |

### Accessibility and layout minimum

The full review is Phase 7 (essential release QA). These checks run once when the Phase 4 slice is usable. Screens and layouts are specified in [UX.md](UX.md).

| ID | Given / When / Then | Level | Phase | Source |
| --- | --- | --- | --- | --- |
| AC-X1 | **Given** keyboard only, **when** a person goes from the public catalog through registering, enrolling, completing S01, doing the self-check, and submitting P01 results, **then** every step is reachable, focus is visible, and there is no keyboard trap. | Manual | 4 | PLAN behavior 8 |
| AC-X2 | **Given** a narrow viewport of about 360 px and a desktop viewport, **then** every learner screen is usable without sideways scrolling of the page; code blocks may scroll inside their own box. | Manual | 4 | PLAN behavior 8 |
| AC-X3 | **Given** the learning path, **then** it is one ordered list that shows the state of each session in words, not by color alone, and needs no second text list (ADR-035). | Manual | 4 | PLAN experience direction |
| AC-X4 | **Given** a form or check fails on any screen, **then** the message uses plain words, names the field (for results, the case and field), links to it, and is announced to screen readers. | Manual | 4 | PLAN behavior 8 |

### Traceability

PLAN P0 behaviors:

| P0 behavior | Examples |
| --- | --- |
| 1. Guest catalog, private records closed | AC-A1, AC-A2, AC-A5, AC-A7 |
| 2. Enrollment pins a published version | AC-E1, AC-E3 |
| 3. Lesson shows the contract | AC-L1, AC-E8 |
| 4. Completion recorded once, resume | AC-L2, AC-L3, AC-L4, AC-L7, AC-E2 |
| 5. Submission revisions, check state, formative attempts | AC-P3, AC-P4, AC-P8, AC-P15, AC-K2, AC-K3, AC-K5 |
| 6. Four separate measures | AC-M1, AC-M2, AC-M3, AC-M5, AC-M6, AC-M7, AC-M8, AC-M9 |
| 7. Only admins publish, no cross-user access | AC-A3, AC-A4, AC-A8, AC-A9, AC-E3, AC-P9 |
| 8. Keyboard, narrow and desktop layouts | AC-X1, AC-X2, AC-X3, AC-X4 |

M01 sessions. The learner keeps their own work; to complete a session the LMS records a ticked checklist and a review answer (ADR-017), plus a short note for S05. The P01 first segment is one project task, and the S06 and S07 evidence prompts feed it.

| Session | Evidence in the LMS | Check type | Examples |
| --- | --- | --- | --- |
| S01 to S04 | Checklist and review answer; tables, maps, brief, and decision table stay with the learner | Self-attested | AC-L1, AC-L2, AC-L3 |
| S05 | Checklist, review answer, and a short note on the run or on what failed; a paper workflow stays with the learner | Self-attested | AC-L5, AC-L6 |
| S06 | Results for C01 and C03, then C04, with a limitation | Machine-checked on reported results; diagram self-attested | AC-L7, AC-P3, AC-P4, AC-P5, AC-P6, AC-P7, AC-P13 |
| S07 | Test table C01, C03, C04, next-step diagram, demo, reflection, and the self-check | Machine-checked on reported results; the rest self-attested | AC-L7, AC-P3, AC-K1, AC-K2, AC-K3, AC-K5 |

P01 rubric:

| Criterion | Check type | Examples |
| --- | --- | --- |
| Business fit | Self-attested | AC-P1, AC-P14 |
| Data understanding | Self-attested | AC-P1, AC-P14 |
| Working segment | Machine-checked on reported results | AC-P3, AC-P4, AC-P5, AC-P6, AC-P15 |
| Failure evidence | Case rows machine-checked; limitation self-attested | AC-P3, AC-P4, AC-P13 |
| Handover | Self-attested | AC-P1, AC-P7, AC-P14 |

P01 requirements R1 and R2 are covered for SKU and price by the segment examples. R3 to R6 (duplicate prevention, MySQL storage, listing draft, approval queue) belong to M02, so add their examples when M02 enters Phase 5.

Out of scope here: XP, streaks, notifications, PWA, portfolio, reviewers, Make, Zapier, AI, hosted deployment, and the full accessibility audit.

### First-slice decisions (OQ-1 to OQ-5)

The maintainer accepted the recommended default for each question on 18 December 2026. They shape the first-slice ERD and are recorded in [DECISIONS.md](DECISIONS.md).

| ID | Question | Decision | Alternative not chosen | ADR |
| --- | --- | --- | --- | --- |
| OQ-1 | What does the validator check, and how far can it be trusted? | Compare a typed results table to the pinned expected outcomes. Label it "reported results", which does not prove the workflow ran. No file upload in the first slice. | Accept a sanitized workflow export and check it statically: stronger evidence, but needs upload handling and a parser for n8n expressions. Running n8n inside Laravel conflicts with ADR-003. | ADR-012 |
| OQ-2 | What does the project measure count while the pinned version holds only a first segment? | Validated required project items in the pinned version, labeled with that scope. It never reads "accepted project" until P01 V1 is complete in M02. | Show "0 of 10 projects accepted" until M02: plain, but no feedback during the slice. | ADR-013 |
| OQ-3 | Does the M01 self-check produce a score, and what feeds skill mastery in the slice? | S07's five prompts are open-ended, so only the learner can mark them. Store self-checked attempts with public explanations and no score. Show mastery as "not yet measured". | Add objective items to M01 before the Phase 3 import to allow a scored practice quiz, labeled formative. | ADR-014 |
| OQ-4 | How granular is a required activity? | One required activity per session, with evidence prompts as parts of it. | Separate guided, independent, and evidence activities: finer progress, more rows and rules. | ADR-015 |
| OQ-5 | Are prerequisites enforced? | Soft: a notice, no lock. It matches revisitable lessons and the rule never to lock essential resources. | Hard lock for the setup step before S06. | ADR-016 |

The maintainer reviewed the acceptance examples on 18 December 2026, which completes them as a Phase 1 deliverable. The first-slice UX flows and responsive states are in [UX.md](UX.md), which accounts for every example above. Server actions and permissions are in [BACKEND.md](BACKEND.md) and the database design in [DATA-MODEL.md](DATA-MODEL.md), both accepted by the maintainer (ADR-029).
