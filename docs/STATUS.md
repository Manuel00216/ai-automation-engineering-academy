# Project status

Last updated: 18 December 2026. Change this date when the status changes.

## Current state

**Phase 0: planning baseline published; exit gate open.** The repository contains planning and governance documents. It does not contain a runnable LMS or full course content. Phase 1 and Phase 2 have not started.

| Item | State | Evidence |
| --- | --- | --- |
| Public repository and license split | Done | Root README, `LICENSE`, `CONTENT_LICENSE.md` |
| Architecture/curriculum audit | Done | `docs/REVIEW.md`, `docs/RISKS.md` |
| Blueprint-named planning documents | Drafted | Root `PRD.md`, `CURRICULUM.md`, `PROJECTS.md`, `RESOURCES.md`, `ARCHITECTURE.md`, `DATABASE.md`, `DESIGN.md`, `RULES.md`, `IMPLEMENTATION_PLAN.md`, `TESTING.md`, `MEMORY.md`, `CHANGELOG.md`, `ATTRIBUTIONS.md` |
| Stack, boundaries, phase roadmap | Documented | `STACK.md`, `ARCHITECTURE.md`, `IMPLEMENTATION_PLAN.md` |
| M01/P01 complete beginner pilot | Open | Authoring templates exist; no lesson manuscripts or fixtures yet |
| Beginner time trial | Open | Pilot needs learners and observed completion times |
| Assessment acceptance and final score | Open | Self-check, automated, and human-reviewed states need rules |
| Public assessment key boundary | Open | Decide open-book self-check versus a private scored item bank before publishing questions |
| P08/P09 exact free recipes | Open | Limits recorded in `docs/FREE_PATH.md`; connectors and usage budgets not yet proven |
| Curriculum version contract and detailed ERD | Open | Decisions listed in `docs/DECISIONS.md` |
| Laravel application | Not started | No application scaffold or tests |

## Next work item

Write and test a complete M01/P01 pilot slice with seven beginner sessions, synthetic fixtures, expected outputs, failure cases, rubric, and time estimates. Use the observations to revise the full curriculum estimate. Then close the remaining Phase 0 decisions before Phase 1 content production.

## Updating this page

When an item changes, link to the relevant files, test results, or review evidence. Distinguish a drafted document from a verified learner or software outcome. Move completed work out of “Open”; record any new blocker in `docs/RISKS.md`.
