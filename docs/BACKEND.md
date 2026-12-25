# First-slice server actions and permissions

**State: accepted by the maintainer on 18 December 2026 (ADR-029); only the account actions, the three user commands (`make-admin`, `reset-password`, `delete`), the two content commands (`content:import`, `content:publish`), the study plan actions (`Enroll`, `ChangeStudyPlan`), and `CompleteActivity` are implemented (see [STATUS.md](STATUS.md)).** Drafted 18 December 2026 for the M01 pilot and the P01 first segment only (Phase 1). It follows [UX.md](UX.md), the [acceptance examples](QUALITY.md#first-slice-acceptance-examples-phase-1-draft), and the decisions in [DECISIONS.md](DECISIONS.md). Tables are in [DATA-MODEL.md](DATA-MODEL.md).

## Ground rules

1. The server decides every state and measure. A request never carries an owner, a label, or a total; the server takes the learner from the signed-in session (AC-M4, AC-P9).
2. One action is one class and one database transaction. Screens call actions; they hold no rules of their own.
3. Anything that must happen once is protected by a unique key in the database, not only by an earlier check.
4. Nothing calls n8n or another outside service (ADR-003, AC-F1).

## Who can do what

| Area | Guest | Learner | Admin |
| --- | --- | --- | --- |
| Catalog and module summaries | Yes | Yes | Yes |
| Register and sign in | Yes | Signed in already | Signed in already |
| Enrollment, lessons, completion, project, self-check, resources, profile | Sent to sign in | Own records only | Own records only |
| Import, publish, repair a link, audit log | Sent to sign in | Refused, "No access" | Yes |

A record that belongs to someone else answers exactly like one that does not exist: "Not found", never "No access" (AC-A3). Lessons also need an enrollment; a learner without one is sent to enrollment (AC-A5). No admin screen shows an individual learner's progress.

## Routes

| Screen | Request | Needs |
| --- | --- | --- |
| SC-G1, SC-G2 | `GET /`, `GET /modules/{module}` | Nothing |
| SC-G3, SC-G4 | `GET /register`, `GET /login` | Guest |
| Sign out | `POST /logout` | Signed in |
| SC-L1 | `GET /enroll` | Signed in, not enrolled |
| SC-L2, SC-L3 | `GET /home`, `GET /learn` | Enrolled |
| SC-L4 | `GET /learn/{lesson}` | Enrolled; the lesson is in the learner's pinned version |
| SC-L5, SC-L6 | `GET /projects`, `GET /projects/{project}` | Enrolled |
| SC-L7 | `GET /projects/{project}/revisions/{number}` | Owner |
| SC-L8 | `GET /learn/{lesson}/self-check` | Enrolled |
| SC-L9, SC-L10 | `GET /resources`, `GET /profile` | Signed in (resources also need an enrollment) |
| SC-A1 to SC-A4 | `GET /admin/...` | Admin (Phase 6) |

Laravel Fortify handles registration, sign-in, sign-out, and password change, with its other features turned off (ADR-030). Other forms are Livewire actions that call the classes below. A signed-in learner who is not enrolled and opens Home or Learn is sent to `/enroll`.

## Actions

### Account

| Action | Accepts | Rules and writes | Refusals and repeats | Examples |
| --- | --- | --- | --- | --- |
| RegisterLearner | display name (1 to 80), email, password (8 or more) | Creates one user and signs in | An email already in use creates nothing | AC-A6 |
| SignIn | email, password | Starts a new session | Same message for an unknown email and a wrong password; 5 tries a minute per email and address | AC-A6 |
| SignOut | nothing | Ends the session and renews the token | Repeating it does nothing | AC-A7 |
| UpdateDisplayName | display name | Changes own name | Blank or too long is refused | AC-A8 |
| ChangePassword | current password, new password | Changes own password and ends other sessions | A wrong current password changes nothing | AC-A8 |

The email cannot be changed in the first slice (ADR-027).

### Enrollment and study plan

| Action | Accepts | Rules and writes | Refusals and repeats | Examples |
| --- | --- | --- | --- | --- |
| Enroll | start date, study weekdays | Pins the latest published version; creates plan 1 with a planned date for every session | A past date, a date more than one year ahead, or no weekday is refused; a second request finds the existing enrollment | AC-E1, AC-E2 |
| ChangeStudyPlan | start date, study weekdays | Creates the next plan, with dates only for sessions not yet completed | Same refusals; the same values as the current plan create nothing | AC-M8, AC-M9 |

### Lessons

| Action | Accepts | Rules and writes | Refusals and repeats | Examples |
| --- | --- | --- | --- | --- |
| CompleteActivity | confirmed checklist items, review answer (up to 2000); for S05 also the run choice and a note (up to 500) | Writes one completion with a server timestamp | An unticked item or blank answer writes nothing; a repeat returns the first completion | AC-L2, AC-L3, AC-L6, AC-L7 |

A later session may be completed first; the page shows the recommendation (ADR-016, AC-L5).

### P01 first segment

| Action | Accepts | Rules and writes | Refusals and repeats | Examples |
| --- | --- | --- | --- | --- |
| SaveDraft | method, case rows, limitation | Keeps one private draft; counts for nothing | Replaces the earlier draft | AC-P2 |
| SubmitResults | method, case rows, limitation (up to 500) | Stores the next revision, then runs CheckSubmission | An unknown case, status, or reason stores nothing; the same content as the latest revision stores nothing | AC-P6, AC-P8 |
| CheckSubmission | a stored revision | Writes the case checks and the state together | If it fails, the revision stays "submitted" and can be checked again | AC-P3, AC-P4, AC-F2 |
| SetCriterionSelfCheck | criterion, ticked or not, note (up to 200) | Stores the learner's own mark | Never changes a revision or the project measure | AC-P14 |

### M01 self-check

| Action | Accepts | Rules and writes | Refusals and repeats | Examples |
| --- | --- | --- | --- | --- |
| SubmitSelfCheck | five answers (up to 2000 each), a one-time form token | Stores the next attempt, then shows the public explanations | A blank answer stores nothing; the same token stores one attempt | AC-K2, AC-K3 |
| MarkSelfCheck | own attempt, prompt, Covered, Partly, or Not yet | Stores or changes the mark; computes no total | Someone else's attempt is "Not found" | AC-K5 |

### Content (admin)

Commands until Phase 6, then the same actions behind admin screens.

| Action | Accepts | Rules and writes | Refusals and repeats | Examples |
| --- | --- | --- | --- | --- |
| ImportContent | a content folder that names its version number | Creates or refreshes that draft version, all or nothing | Unchanged files change nothing; a published version is never changed, so changed files need a new number | AC-E4, AC-E6, AC-E7, AC-E8 |
| PublishVersion | a draft version | Marks it published and writes an audit entry; learners already enrolled stay on theirs | Publishing twice does nothing | AC-E3 |
| RepairResourceLink | resource, new address, reason | Changes only the address and writes an audit entry with the old and new values | A blank reason is refused | AC-E5 |

## Checking a submission

CheckSubmission reads the expected results from the learner's pinned version (AC-P12), in this order:

1. Method is paper: state is **self-checked**. The comparison is shown, and nothing is ever validated (AC-P7).
2. A required case is missing: **needs revision**, naming the case (AC-P5).
3. The limitation is blank: **needs revision**, saying so (AC-P13).
4. Any case differs: **needs revision**, naming the case, field, expected value, and reported value (AC-P4).
5. Otherwise: **automatically validated (reported results)**. The page says this does not prove the workflow ran.

Once any revision is validated the segment stays counted (ADR-024, AC-P15).

## Progress measures

Computed on every view and never stored (AC-M4).

| Measure | Rule |
| --- | --- |
| Learning | Required activities completed, out of those in the pinned version |
| Project | Project items with at least one validated revision, labeled with the version's scope (ADR-013) |
| Skill mastery | "Not yet measured" (ADR-014) |
| Schedule | Over the current plan's sessions: let D be the number planned before today, P the number planned today or earlier, and C the number completed. Behind by D minus C if C is less than D; ahead by C minus P if C is more than P; otherwise on track (ADR-026) |

"Today" comes from one app time zone, Asia/Manila by default (ADR-023). Timestamps are stored in UTC.

## Failure paths

| Situation | Behavior |
| --- | --- |
| Invalid input | Nothing is written; typed text stays; an error summary names the field (AC-X4) |
| Save fails on the server or network | No success message; typed text stays; a retry gives one record (AC-F3) |
| Sign-in expires while typing | The same. Livewire's default is to ask for a page reload, which would lose the text, so the app must handle an expired session itself and test it |
| Two requests arrive together | The unique key lets one win; the other returns the existing record |
| The check fails after a submission is saved | "Submitted. We could not check it yet", with "Check again" (AC-F2) |

## Maintainer commands

Run on the computer that hosts the app. Phase 6 adds screens for the content commands.

| Command | What it does |
| --- | --- |
| `content:import {folder}` | Imports content as a draft version; all or nothing (AC-E6 to AC-E8) |
| `content:publish {version}` | Publishes a version and writes an audit entry (AC-E3) |
| `user:make-admin {email}` | The only way to create an admin |
| `user:reset-password {email}` | Sets a new password (ADR-019) |
| `user:delete {email}` | After a confirmation, deletes the account and every record under it (ADR-028, AC-A9) |

## Security baseline

- CSRF protection on every write; passwords stored only as hashes.
- Learner text is stored as plain text and always escaped when shown (AC-P11).
- Lesson Markdown is rendered with raw HTML removed.
- `is_admin`, states, and owners are never mass-assignable.
- Forms that take free text warn against credentials and real customer data.
- Logs hold record IDs, not learner text or passwords.
