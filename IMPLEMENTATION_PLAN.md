# Implementation plan

**Status:** blueprint schedule with review adjustments. Phase 0 is predevelopment; P0 is the essential release priority. Estimates are provisional working days for development and original content, not learner study days.

| Phase | Estimate | Deliverables | Exit gate |
| --- | --- | --- | --- |
| 0. Planning baseline | Added before blueprint Phase 1 | Repo/governance, architecture review, risk/free-path checks, M01/P01 pilot, assessment and version decisions | [Phase 0 checklist](docs/PHASE_0.md) closed with evidence |
| 1. Requirements and content | 7–10 | Final PRD/UX, PWA acceptance, detailed ERD, 90 original lesson manuscripts, exact source map, 15 briefs/fixtures, assessment keys/rubrics, license review | Reviewed curriculum, priorities, schema; estimate revised from pilot |
| 2. Foundation | 2–3 | Laravel/Livewire/MySQL, auth/policies, migrations, seed tests, responsive shell | Clean local install and authentication tests |
| 3. Learning management | 4–6 | Versioned loader, catalog, lesson player, visual path, activities, resume, flexible calendar | Learner completes and resumes a module |
| 4. Projects and assessments | 4–6 | Briefs/tasks, V1–V4, submissions, quizzes, rubrics, revision | End-to-end project and assessment |
| 5. Progress and portfolio | 3–4 | Four progress measures, skills, journals, private portfolio, charts; P1 engagement if ready | Calculation, dedupe, proficiency checks |
| 6. Administration | 3–4 | Draft/preview/publish, versioning, resource links, audit | Content update preserves history |
| 7. Enhancements/integrations | 3–5 plus provisional 5–8 PWA allowance | Optional PWA, push, weekly reports, offline reading, n8n/AI adapters | Privacy and graceful fallback; core runs without providers |
| 8. QA/release | 4–5 | Security, accessibility, responsive, browser/PWA, links, backup/restore, clean install | Verified release with documented limits |

The blueprint's sequential total is 35–51 working days, but Phase 1's content volume and a real beginner pilot may change it substantially. Do not convert this estimate into a promised release date.

## Immediate task queue

| ID | Task | Depends on | Completion evidence |
| --- | --- | --- | --- |
| P0-01 | Finish original M01 session manuscripts and P01 V1 brief | `CURRICULUM.md`, `PROJECTS.md` | Seven lessons, fixtures, tests, rubric, time estimates |
| P0-02 | Observe beginner pilot and revise effort | P0-01 | Recorded durations and confusion points without private learner data in repo |
| P0-03 | Decide grading/check authority and score formula | `docs/ASSESSMENT_POLICY.md` | Dated decision, acceptance examples, test cases |
| P0-04 | Prove P08/P09 free routes | `docs/FREE_PATH.md` | Exact connectors, steps, credits/tasks and fallback verified |
| P0-05 | Define content correction/version policy | `DATABASE.md` | Dated decision and migration scenarios |
| P1-01 | Finalize PRD, UX and ERD | P0 gates | Reviewed `PRD.md`, `DESIGN.md`, `DATABASE.md` |
| P1-02 | Author remaining content and source map | P0-01, P1-01 | Complete manuscripts, 15 briefs/fixtures and assessments |
| P2-01 | Scaffold Laravel app and pin versions | P1 gate | Repeatable install, auth/policy and migration tests |

Track execution in [STATUS.md](docs/STATUS.md). Do not mark a task complete solely because its planning document exists.
