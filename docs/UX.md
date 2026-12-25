# First-slice UX flows and responsive states

**State: accepted by the maintainer; only register, sign in, the module page, choosing study days, Home, Learn, the session page, Resources, Profile, and the shell are built (see [STATUS.md](STATUS.md)).** The maintainer accepted the screens and flows on 18 December 2026 with three additions (ADR-027), after seeing a summary and the shell; the other screens were not walked through one by one. Drafted 18 December 2026 for the M01 pilot and the P01 first segment only (Phase 1). These are text wireframes and written flows, not visual design, and no learner has used any screen. A visual design for the start, register, and sign-in pages was added on 24 December 2026 (ADR-034); the other screens have none. The flows follow [PLAN.md](PLAN.md), ADR-004 and ADR-009 to ADR-028 in [DECISIONS.md](DECISIONS.md), and the 60 [acceptance examples](QUALITY.md#first-slice-acceptance-examples-phase-1-draft). The maintainer decided six questions (UQ-1 to UQ-6) on 18 December 2026; a flow that depends on one cites it. Dates in wireframes are examples.

## Design reference: a guided path, our own version

The maintainer named Duolingo as the reference for the interface and wants our own version. The blueprint (section 6.1) lists it with freeCodeCamp, roadmap.sh, and GitHub as inspiration for a distinct interface, palette, and artwork. [RESOURCES.md](RESOURCES.md) requires original interface and artwork. We take interaction ideas only.

| Reference idea | What we adopt | What we leave out |
| --- | --- | --- |
| A guided path with one obvious next step | A vertical path of session nodes and one "Continue" card on Home | Name, mascot, colors, fonts, sounds, artwork, copy, and layout details |
| Short, frequent practice | Mobile for reading, review, and the self-check. A session is 2 to 3 hours, so a node opens a session page, not a quick quiz | Hearts or lives, coins or gems, leaderboards or leagues, paid streak recovery, countdowns, pressure messages |
| Private goals and celebration | Later (P1 priority). The first slice shows neutral confirmations only | XP, streaks, and achievements in the first slice |
| freeCodeCamp: practical challenges | The P01 task with machine-checked cases | Hidden test suites (ADR-009) |
| roadmap.sh: linear roadmap | The text list that underlies the path | Nothing |
| GitHub: evidence and history | Submission revisions and visible check states | Public profiles and sharing |

Visual direction to explore later: a path that looks like a workflow, with session nodes joined by connectors and a "Build" checkpoint for P01. This is a motif suggestion, not a design.

## Vocabulary contract

These words are fixed so every screen says the same thing. Words carry state; color and icons never carry it alone (AC-X3).

| Concept | Shown as | Never shown |
| --- | --- | --- |
| Session state | Completed, Next, Not started | "Locked", "Failed" |
| Evidence state | Draft, Submitted, Self-checked, Automatically validated (reported results), Needs revision | Human-reviewed (no screen offers it in the first slice, AC-P10) |
| Learning measure | "3 of 7 required sessions completed (43%)" | Averages of unrelated measures |
| Project measure | "0 of 1 first-segment items validated. This version holds only the first segment of P01" | "Accepted project" (AC-M5, ADR-013) |
| Skill measure | "Not yet measured" (ADR-014) | A score, level, or rank |
| Schedule measure | Ahead, On track, Behind by N sessions, with planned and actual dates | Red alerts, "you are falling behind!", countdowns |
| M01 self-check | "Self-checked, attempt N" | Pass, fail, or score (AC-K2) |
| Engagement | Nothing in the first slice | XP, streak, leaderboard, lives |

## Shell and navigation

Learner navigation in the first slice is Home, Learn, Projects, Resources, and Profile. [PLAN.md](PLAN.md) also lists Skills and Portfolio; they appear when they have content, so no item opens an empty page. Skill mastery shows on Home as "Not yet measured". Admin tools sit behind a separate Admin link in the account menu, visible only to administrators. The account menu also holds Sign out, and a visitor sees a header with the program name, Sign in, and Register (ADR-027).

```text
Desktop (wide)
+--------------------------------------------------------------------+
| [Skip to content]                              Display name  [Menu] |
+-----------+----------------------------------------+---------------+
| Home      |  Page title (one h1)                    | Progress      |
| Learn     |  Content at a readable line length      | (optional     |
| Projects  |                                        |  side panel)  |
| Resources |                                        |               |
| Profile   |                                        |               |
+-----------+----------------------------------------+---------------+

Narrow (about 360 px)
+------------------------------+
| M01 - 3 of 7 completed  [Menu]|  summary line
+------------------------------+
| Page title                    |
| Content, one column           |
+------------------------------+
| Home Learn Projects Resources Profile |  bottom navigation, five items
+------------------------------+
```

## Screen inventory

Requests are listed in [BACKEND.md](BACKEND.md#routes). A record that belongs to someone else returns the same Not found page as one that does not exist (AC-A3).

| ID | Screen | Who | Illustrative path | Built in phase | Examples |
| --- | --- | --- | --- | --- | --- |
| SC-G1 | Program catalog: the start page keeps its design (ADR-034) and links to SC-G2 (ADR-035) | Anyone | `/` | 3 | AC-A1 |
| SC-G2 | M01 module page | Anyone | `/modules/m01` | 3 | AC-A1 |
| SC-G3 | Register | Guest | `/register` | 2 | AC-A2, AC-A6 |
| SC-G4 | Sign in | Guest | `/login` | 2 | AC-A2, AC-A6 |
| SC-L1 | Enroll | Learner | `/enroll` | 3 | AC-E1, AC-E2 |
| SC-L2 | Home | Learner | `/home` | 3 (project and skill measures in 4) | AC-M1, AC-M2, AC-M5, AC-M6, AC-M7 |
| SC-L3 | Learn: module path | Learner | `/learn` | 3 | AC-L4, AC-L5, AC-X3 |
| SC-L4 | Session | Learner | `/learn/m01-s03` | 3 | AC-A5, AC-L1, AC-L2, AC-L3, AC-L5, AC-L6, AC-L7 |
| SC-L5 | Projects | Learner | `/projects` | 4 | AC-P1 |
| SC-L6 | P01 task and results form | Learner | `/projects/p01` | 4 | AC-P1 to AC-P15 |
| SC-L7 | Revision and check result | Learner | `/projects/p01/revisions/2` | 4 | AC-P3, AC-P4, AC-P5, AC-P13, AC-P15 |
| SC-L8 | M01 self-check and attempts | Learner | `/learn/m01-s07/self-check` | 4 | AC-K1, AC-K2, AC-K3, AC-K5 |
| SC-L9 | Resources | Learner | `/resources` | 3 | AC-L1 |
| SC-L10 | Profile | Learner | `/profile` | 2 (study plan in 3) | AC-A2, AC-A7, AC-A8, AC-M8, AC-M9 |
| SC-A1 | Curriculum versions | Admin | `/admin/versions` | 6 (Phase 3 uses a console command) | AC-E3, AC-E4 |
| SC-A2 | Import report | Admin | `/admin/versions/1.0/import` | 6 (console in 3) | AC-E6, AC-E7, AC-E8 |
| SC-A3 | Resource link repair | Admin | `/admin/resources` | 6 | AC-E5 |
| SC-A4 | Audit log | Admin | `/admin/audit` | 6 | AC-E3, AC-E5 |
| SC-E1 | Not found | Anyone | any | 2 | AC-A3 |
| SC-E2 | No access | Signed in | `/admin/...` | 2 | AC-A4 |

## Flows

Each flow names the screens it uses and the examples it covers. "If it goes wrong" lists failure and edge states. Every state shown comes from the server; a client cannot set one (AC-M4, AC-P9).

### FL-1 Discover and start (guest)

1. A guest opens SC-G1, the start page, and follows its link to the M01 page at `/modules/m01` (ADR-035). Nothing asks them to sign in to read.
2. SC-G2 lists the seven sessions with outcome, time, recommended prerequisite, and source access label, plus the P01 first-segment summary and its five rubric criteria. The main action is "Start M01". The guest sees summaries only (UQ-4).
3. "Start M01" opens SC-G3 or SC-G4 and remembers SC-L1 as the place to return to.

If it goes wrong: a guest who opens a private page directly is sent to SC-G4 and returned afterwards; the response says nothing about any learner (AC-A2). A session page returns no lesson text to a guest, and sends a signed-in learner who is not enrolled to SC-L1 (AC-A5). Examples: AC-A1, AC-A2, AC-A5.

### FL-2 Register, sign in, enroll

1. SC-G3 asks for display name, email, and password (UQ-3). No real name, phone, or birth date.
2. SC-L1 shows "M01 Automation foundations, curriculum v1.0", a start date (today or later), and study days (UQ-2). A past start date or no study day is refused. The page shows the planned date of each session for the chosen days before anything is saved (ADR-035). "Enroll" creates one enrollment pinned to the published version.
3. The learner lands on SC-L2 with Continue pointing to M01-S01.

If it goes wrong: a second submit (double click, second tab, two devices) finds the existing enrollment and shows Home, not an error (AC-E2). A learner who is already enrolled and opens SC-L1 goes to Home. If no version is published, SC-L1 says "No curriculum is published yet" and offers nothing to submit. A wrong password is refused without saying whether the email is registered, and registering an already registered email creates no second account (AC-A6). Examples: AC-A6, AC-E1, AC-E2.

### FL-3 Resume and continue

1. SC-L2 shows one Continue card: the first required session not yet completed.
2. SC-L3 shows the same data as a path, which is one ordered list with state words; there is no separate text list (ADR-035). Completed sessions stay readable.
3. On another device the same account shows the same state (AC-L4).
4. A learner may open a later session. It opens with the notice "S04 is recommended before this session" and can be completed; Continue still points to S04 (ADR-016, AC-L5).

Examples: AC-L4, AC-L5, AC-X3.

### FL-4 Complete a session

1. SC-L4 shows the session contract in order: outcome, recommended prerequisite and estimated time, source with access label and fallback, explanation, discover, guided practice, independent build, evaluate, evidence, review prompt (AC-L1 is the minimum set).
2. The complete panel at the end lists the session's evidence items as a checklist the learner confirms and asks the review-prompt question (UQ-1). "Mark session complete" records one completion with a server timestamp. An unticked item or a blank answer records nothing.
3. The panel then reads "Completed on Mon 21 Dec. Self-checked." and shows the saved answer read-only. Home reads 1 of 7.

For S06 and S07 the panel will link (Phase 4) to SC-L6, where the P01 results are submitted; the checklist does not ask whether they have been. Completing the session does not require those results to be submitted or validated, or a self-check attempt (AC-L7).

If it goes wrong: a repeated request (double click, retry, second tab) shows "Already completed on Mon 21 Dec" with the first timestamp and changes nothing (AC-L3). A failed save shows an error, no success state, and keeps the typed text; a retry yields one record (AC-F3). The panel never waits for n8n or the P01 validator (UQ-1). Examples: AC-L1, AC-L2, AC-L3, AC-L7, AC-F1, AC-F3.

### FL-5 S05 when n8n will not run

1. S05's panel first asks "How did the session go?" with two choices: "I ran n8n on my computer" and "I could not run n8n".
2. The first choice asks for a short description of the run. The second asks for a short note on what failed; the paper workflow stays with the learner and is ticked on the checklist.
3. Completion is labeled "Self-checked, local run" or "Self-checked, paper fallback (setup failure)". The paper path is never shown as a run result.

This choice is built in Phase 3 (ADR-035).

Examples: AC-L6, AC-F1.

### FL-6 Submit the P01 first-segment results

1. SC-L6 shows the brief, links to `products.csv`, the starter workflow, and `expected.csv` (labeled as the full project's answers), and the five rubric criteria with their check type. Failure evidence reads "partly machine-checked".
2. The learner states how they got the results: "I ran the starter workflow in n8n" or "I worked them out on paper".
3. For C01, C03, and C04 the learner picks `validation_status` and `reason` from lists, then writes one limitation sentence. The lists are the allowed values, and the server checks them again (AC-P6). Selecting nothing counts as missing.
4. "Save draft" keeps a private draft that counts for nothing (AC-P2). "Submit results" stores a numbered revision and runs the validator.
5. SC-L7 shows the outcome per case and per criterion. When all three cases match, a limitation is written, and the method is n8n: Working segment is "Automatically validated (reported results)", with the sentence "This compares the results you reported with the expected results. It does not prove the workflow ran." The four self-attested criteria show Self-checked or Not yet self-checked (UQ-5) and never change whether the segment counts (AC-P14). Once a revision passes, the segment stays counted (ADR-024).

If it goes wrong:

| Situation | What the learner sees | Examples |
| --- | --- | --- |
| A case does not match | "Needs revision." The case, the field, the expected value, and the reported value, in plain words. Earlier revisions stay viewable | AC-P4, AC-X4 |
| A case is missing | "Not validated: case C04 is missing" | AC-P5 |
| The limitation is blank | "Not validated: the limitation is missing" | AC-P13 |
| A later revision does not match after one passed | The new revision reads Needs revision; the segment stays counted | AC-P15 |
| Paper method | "Self-checked only. A paper result is never automatically validated" | AC-P7 |
| Same content submitted twice | "Nothing changed since revision 2". No new revision | AC-P8 |
| The check fails after the submission is saved | "Submitted. We could not check it yet." The revision is kept as submitted, with a "Check again" action that creates no new revision | AC-F2 |
| Text contains HTML or script | Shown as plain text. A length limit and a warning against credentials and real customer data sit beside the field | AC-P11 |
| Newer curriculum version exists | The page names the learner's version. Checks use the pinned expected results | AC-P12 |

Examples: AC-P1 to AC-P15, AC-M5, AC-F2, AC-F3.

### FL-7 Open-book self-check (S07)

1. SC-L8 shows the five prompts and the statement "This is practice. It is not an exam and has no pass mark."
2. "Submit answers" needs a non-blank answer to all five prompts and stores attempt N once, even on a double click. The page then shows each learner answer beside the public explanation, with an optional mark per prompt: Covered, Partly, or Not yet (UQ-6). Marks can be changed later; answers cannot (AC-K5). The label is Self-checked.
3. "Try again" starts attempt N+1. Earlier attempts stay readable and are never averaged or overwritten (AC-K3).

Examples: AC-K1, AC-K2, AC-K3, AC-K5.

### FL-8 Read the four measures

SC-L2 shows four separately labeled measures and nothing else that looks like progress. Values are computed on the server on every view (AC-M4). Schedule uses the rule in UQ-2 and the app time zone, Asia/Manila by default (ADR-023); the planned and the actual date of each session stay visible on SC-L3 (AC-M2).

"Change study plan" beside the schedule measure opens SC-L10, which has the same start date and study day controls, the same refusals, and the same dates preview as enrollment. Saving gives the sessions not yet completed new planned dates and returns Home, where the schedule reads On track. Completed sessions keep their dates (ADR-025, ADR-026).

```text
Continue
+-----------------------------------------------------+
| M01-S04  Deterministic rules before AI              |
| About 2 to 3 hours. Planned today (Mon 28 Dec)      |
| [Continue]                                           |
+-----------------------------------------------------+

Your progress (four separate measures)
Learning        3 of 7 required sessions completed (43%)
Project         0 of 1 first-segment items validated
                (This version holds only the first segment of P01.)
Skill mastery   Not yet measured
Schedule        On track. Next planned: S04, Mon 28 Dec
```

Examples: AC-M1, AC-M2, AC-M3, AC-M4, AC-M5, AC-M6, AC-M7, AC-M8, AC-M9.

### FL-9 Errors, denial, and degraded states

| Situation | Behavior | Examples |
| --- | --- | --- |
| Guest opens a private page | Sign-in page, then back to the page | AC-A2 |
| Another learner's record, or one that does not exist | SC-E1, identical text: "We could not find that page." No hint that a record exists | AC-A3 |
| A non-admin opens an admin page or action | SC-E2: "You do not have access to this area." Nothing changes | AC-A4 |
| A learner who is not enrolled opens a session | Sent to enrollment; no lesson text is returned | AC-A5 |
| A save fails (network, server, or expired sign-in) | A visible error with the text kept; no success state; a retry yields one record | AC-F3 |
| n8n absent or unreachable | No change. The site never connects to n8n; n8n is a tool on the learner's own computer | AC-F1 |
| The check fails after a submission is saved | Stays submitted, a retry message, no partial validated label | AC-F2 |

### FL-10 Administrator: import, publish, correct

Before Phase 6 an administrator runs the import as a console command (Phase 3). Phase 6 adds the screens below.

1. Import. SC-A2 reports created, unchanged, and refused items. A lesson with no stable ID fails and names it; an activity with no primary resource or no fallback fails and names the activity (AC-E6, AC-E8). Running it twice, or on unchanged files, changes nothing, and a failed import saves nothing (AC-E6, AC-E7).
2. Publish. SC-A1 lists versions and their state. "Publish v1.1" shows a confirmation: "Learners already on v1.0 stay on v1.0. New learners start on v1.1." A published version cannot be edited by the importer, a form, or a model update; the change must be a new version (AC-E4). An audit entry records who published what (AC-E3).
3. Repair a link. SC-A3 changes a resource URL and requires a reason. Learners see the new link; no expected outcome or score changes; the audit entry keeps the reason and the old and new values (AC-E5).
4. Audit. SC-A4 is a read-only list of publish and repair entries.

The administrator screens show counts of enrollments per version, never an individual learner's progress. Examples: AC-A4, AC-E3 to AC-E8, AC-P12.

## Screen specifications

### SC-L10 Profile

Shows the display name, email, pinned curriculum version, and study plan, with four actions: change the display name, change the password (the current one is required), change the study plan, and sign out. The email is read-only (ADR-027, AC-A7, AC-A8). There is no delete button; the maintainer removes accounts with a command (ADR-028, AC-A9).

### SC-L4 additions (ADR-035)

- **Product rows:** session 4 shows the seven rows of the practice file as a table, with a link to download the CSV. A blank value reads "blank".
- **Extra help:** optional videos and articles, listed apart from the sources, each with its maker, type and length. A session can be completed without them.
- **Draft answer:** ticks and text are kept in the browser while typing, and removed after saving or signing out. On a shared computer, one learner never sees another's draft.
- **Continue where you stopped:** the page remembers the last part opened and offers to go back there.

The draft answer and the stopping place stay on one device. Completed sessions are saved in the database, so they follow the learner to every device.

### SC-L4 complete panel (all sessions except S05)

```text
Complete this session
Confirm what you did (the LMS does not check these):
[ ] One P01 process table
[ ] Two short examples
Review prompt: What would happen if the supplier sends the same row twice?
[ Your answer (required, plain text, up to 2000 characters)          ]
Do not enter credentials or real customer data.
[Mark session complete]            status: not saved yet
```

| State | Display |
| --- | --- |
| Not started | Checklist unticked, button enabled |
| Saving | Button disabled, "Saving..." (announced politely) |
| Saved | "Completed on Mon 21 Dec. Self-checked." Answer read-only |
| Error | "Not saved. Your text is still here. Try again." Button re-enabled |
| Already completed | The first completion date and the saved answer |

### SC-L6 results form

```text
P01 first segment (synthetic educational prototype)
How did you get these results?
 (o) I ran the starter workflow in n8n    ( ) I worked them out on paper
Case  validation_status          reason
C01   [ choose v ]               [ choose v ]
C03   [ choose v ]               [ choose v ]
C04   [ choose v ]               [ choose v ]
Limitation (one sentence)  [                                   ]
Do not enter credentials or real customer data.
[Save draft]  [Submit results]
```

At about 360 px each case becomes a card with its two lists stacked. An error summary at the top links to the field that needs attention.

### SC-L7 check result

```text
Revision 2. Submitted Mon 28 Dec 14:02. Needs revision.
Working segment: Needs revision (reported results; this does not prove the workflow ran)
  C01  Matches expected
  C03  Does not match. validation_status: you reported ready_for_next_check,
       expected needs_correction
  C04  Matches expected
Next step: run C03 again, correct the report, and submit again.
Revision 1 is still available.
```

## Responsive states

| Element | Narrow (about 360 px) | Desktop |
| --- | --- | --- |
| Navigation | Bottom bar, five items | Left sidebar |
| Progress | Summary line at the top, full panel on Home | Optional side panel and Home panel |
| Path | One column of full-width nodes; each target is at least 44 px high | Central path with the same nodes |
| Session text | One column; code blocks scroll inside their own box and can be reached by keyboard | Readable line length; side panel hidden on session pages |
| Results form | One card per case, stacked lists | One row per case |
| Check result | A list of cases with words | A table with the same words |
| Admin | Readable, read-only is acceptable | Designed for desktop |
| Page scrolling | No sideways scrolling on any learner screen (AC-X2) | Same |

## Accessibility design requirements

The checks in AC-X1 to AC-X4 run when the Phase 4 slice is usable. The full review is Phase 7 ([PLAN.md](PLAN.md)).

- A skip link, one `h1` per page, and landmark regions.
- Visible focus on every control; no keyboard trap; logical tab order (AC-X1).
- The path is one ordered list with state words, drawn as a path; no separate text list is built (AC-X3, ADR-035).
- Every field has a visible label. An error summary links to the failing fields and uses plain words that name the case and the field (AC-X4).
- Save, check, and error messages are announced politely and never rely on color.
- Touch targets of at least 44 by 44 CSS pixels are the design target. Contrast follows WCAG 2.2 AA as a target, not a claim.
- Reduced-motion settings are respected; nothing flashes; nothing times out.

## Content these screens need

The files in [content/m01](../content/m01/) hold what the screens show (ADR-035), and the import refuses a session without them.

| Needed | Where it is |
| --- | --- |
| Public explanations for the five S07 prompts (AC-K2) | `self-check.yaml` |
| Evidence checklist items per session | `checklist` in each session file |
| Access label and fallback per resource (AC-E8, AC-L1) | `resources` in each session file |
| Allowed values for `validation_status` and `reason` | `p01-segment.yaml` |
| Section names for the session page | The `##` headings in each session file |

## What the screens ask of the data model and backend

These requirements are answered in [BACKEND.md](BACKEND.md) and [DATA-MODEL.md](DATA-MODEL.md).

| Screen need | Carried to |
| --- | --- |
| Enrollment with pinned version, start date, and study days; planned date and actual completion date per session (AC-M2) | ERD |
| Every study plan is kept when the learner changes it; only sessions not yet completed get new dates (ADR-025) | ERD, backend action |
| One completion per enrollment and activity with first timestamp, confirmed checklist, review answer, and the S05 variant (local run or paper fallback) with its short note | ERD, backend action |
| Numbered submission revisions with method, case rows, limitation, per-criterion state, and a check result per case (expected, reported, match); identical content detected | ERD, backend action |
| Self-check attempts with answers and optional per-prompt marks, never summed | ERD |
| Validator outcome for a stored submission can be re-run ("Check again") without a new revision | Backend action |
| Same Not found for missing and foreign records; admin denial with no side effect | Authorization |
| Publish, import, and repair write audit entries with who, when, old, and new | ERD, backend action |
| Measures computed on the server for every view | Backend action |
| One app time zone for today, due sessions, and shown dates (ADR-023) | Backend action |
| A segment stays counted once any revision passes (ADR-024) | ERD, backend action |
| One self-check attempt per submit, with marks editable afterwards (AC-K3, AC-K5) | ERD, backend action |

## UX decisions (UQ-1 to UQ-6)

The maintainer accepted the recommended default for each question on 18 December 2026. They are recorded in [DECISIONS.md](DECISIONS.md) as ADR-017 to ADR-022. UQ-2 was later changed by ADR-025 and ADR-026.

| ID | Question | Decision | Alternative not chosen | Affects |
| --- | --- | --- | --- | --- |
| UQ-1 | What must a learner do to complete a session, and does completion depend on validation? | Confirm the session's evidence checklist and write a non-blank answer to the review prompt (the LMS does not judge it). The artifact stays with the learner, as M01 says. Completion never waits for the P01 validator. It is stored once with the answer and is read-only. | A plain "mark complete" button with optional notes (less friction, weaker record); or require typed artifacts (heavy on a phone) | FL-4, FL-5, AC-L2, AC-L3, ERD |
| UQ-2 | How are planned dates and the schedule measure set? | Study days are weekday checkboxes (default Mon, Wed, Fri) and a start date of today or later. The k-th study day is session k's planned date. "Due" means planned before today. Behind by N means N fewer completed than due; Ahead by N means N more completed than planned up to and including today; otherwise On track (ADR-026). The learner may change the start date and study days later, and earlier plans are kept (ADR-025). A late session shows Behind only while a due session is not completed (AC-M2). | A count of sessions per week; or no rescheduling until the P1 flexible calendar | FL-2, FL-8, AC-M2, AC-M8, AC-M9, ERD |
| UQ-3 | What do accounts need in the first slice? | Display name, email, password. No email verification and no password reset in the local pilot; a maintainer console command resets a password. Revisit with the hosted profile. | Mail-based verification and reset now (needs a mail service, which the local free route does not have) | FL-2, SC-G3, SC-G4 |
| UQ-4 | Can a guest read a full lesson? | No. A guest sees session summaries; the full text needs sign-in and enrollment, because progress records attach to a pinned version. | Public read-only lessons: better discovery, but needs a read-only mode and a rule for which version a guest sees | FL-1, AC-A1, AC-A2 |
| UQ-5 | How do the four self-attested P01 criteria work, and do they affect the validated item? | Each has a checkbox and an optional one-line note, shown as Self-checked. The first-segment item counts as validated when the machine-checked parts pass, whatever the self-checks say. | Require all five criteria addressed before the item counts: stricter, but it mixes self-attested and machine checks that ADR-010 keeps separate | FL-6, AC-P1, AC-M5, ADR-013, ERD |
| UQ-6 | Does the self-check let the learner mark their own answers? | After submitting, show each answer beside the public explanation with an optional mark per prompt (Covered, Partly, Not yet), stored with the attempt and never summed. Skill mastery stays "Not yet measured". | Show explanations only, no marks: simpler | FL-7, AC-K2, ADR-014, ERD |

## Traceability

Every acceptance example is covered by a screen or flow. "Behavior" means a rule with no screen of its own, enforced by the backend and visible through the screens named.

| Examples | Screens and flows |
| --- | --- |
| AC-A1, AC-A2, AC-A5, AC-A6 | SC-G1, SC-G2, SC-G3, SC-G4, FL-1, FL-2, FL-9 |
| AC-A3 | SC-E1, FL-9 |
| AC-A7, AC-A8 | SC-L10, account menu |
| AC-A9 | Behavior (maintainer command; no screen) |
| AC-A4 | SC-E2, FL-9, FL-10 |
| AC-E1, AC-E2 | SC-L1, FL-2 |
| AC-E3, AC-E5 | SC-A1, SC-A3, SC-A4, FL-10 |
| AC-E4, AC-E6, AC-E7, AC-E8 | SC-A2, FL-10 (behavior of the importer) |
| AC-L1, AC-L2, AC-L3, AC-L7 | SC-L4, FL-4 |
| AC-L4, AC-L5 | SC-L2, SC-L3, FL-3 |
| AC-L6 | SC-L4, FL-5 |
| AC-P1, AC-P2, AC-P3, AC-P4, AC-P5, AC-P7, AC-P8, AC-P11, AC-P12, AC-P13, AC-P14, AC-P15 | SC-L6, SC-L7, FL-6 |
| AC-P6, AC-P9 | FL-6 (server validation; the form offers only allowed values) |
| AC-P10 | Vocabulary contract, FL-6 |
| AC-K1, AC-K2, AC-K3, AC-K5 | SC-L8, FL-7 |
| AC-K4 | Behavior (content lint; no screen) |
| AC-M1, AC-M2, AC-M5, AC-M6 | SC-L2, SC-L3, FL-8 |
| AC-M3, AC-M4, AC-M7 | FL-8 (server computes every value) |
| AC-M8, AC-M9 | SC-L10, SC-L2, FL-8 |
| AC-F1, AC-F2, AC-F3 | FL-4, FL-6, FL-9 |
| AC-X1, AC-X2, AC-X3, AC-X4 | Accessibility design requirements, Responsive states, SC-L3, SC-L7 |

## Not designed here

Portfolio, XP, streaks, achievements, goals, reminders and notifications, PWA and offline reading, reviewers and the Human-reviewed label, Make and Zapier modules, AI tutor, the full course (M02 to M16), localization, dark mode, hosted deployment, and visual identity. Self-service account deletion and data export are also not designed here; decide both before any public learner pilot (ADR-028).
