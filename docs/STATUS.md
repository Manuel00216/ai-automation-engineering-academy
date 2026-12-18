# Project status and change history

Last updated: 18 December 2026. This is the only progress record. A document marked “drafted” is not a completed learner or software outcome.

## Current state

**Phase 0 active; exit gate open.** The M01/P01 pilot has been drafted but not learner-tested. Phase 1 design and Phase 2 Laravel implementation have not started. No runnable LMS, full course, scored assessment bank, or final ERD exists.

| Work | State | Evidence or blocker |
| --- | --- | --- |
| Public repo, MIT/CC BY split, centralized documentation | Done | Root README/policies and the seven canonical `docs/` documents |
| Blueprint review and risk analysis | Done | Active findings in [DECISIONS.md](DECISIONS.md) |
| M01/P01 pilot content | Drafted; review pending | [Seven lessons](../content/pilot/M01.md), [project brief](../content/pilot/P01.md), synthetic fixtures and expected outcomes |
| Beginner time trial | Scheduled after Phase 4 slice | Requires a usable interactive learning flow and observed completion times |
| Assessment acceptance, score, and public answer-key rules | Open | Decision needed before scored items are authored |
| P08/P09 exact no-cost recipes | Open for Phase 5 batch | Provider limits are recorded in [RESOURCES.md](RESOURCES.md); connectors and usage budgets unproven |
| Curriculum correction/version contract and final ERD | Open | Needed before migrations and published content |
| Local/reachable deployment profiles | Open | Minimum hardware, HTTPS, backups, and cross-device behavior to define |
| Laravel application and tests | Not started | Phase 2 after Phase 1 gate |

## Next task

Review P0-01's draft content and verify the local n8n segment. Then resolve P0-02 through P0-04 in [PLAN.md](PLAN.md) before Phase 1 design. A learner trial follows the usable slice in Phase 4.

## Change history

| Date | Change | Result |
| --- | --- | --- |
| 2026-12-18 | Created the public planning repository and approved MIT/CC BY 4.0 split | Phase 0 baseline visible |
| 2026-12-18 | Audited the blueprint and documented scope, stack, projects, risks, phases, and tests | Plan reviewable; gates still open |
| 2026-12-18 | Consolidated duplicate Markdown files into seven canonical project documents | One status, plan, curriculum, architecture, quality, resource, and decision source |
| 2026-12-18 | Approved sequential vertical-slice procedure and drafted M01/P01 Phase 0 pilot | Plan revised; content and fixture review pending |

Update this file with the deliverable, evidence link or test result, remaining blocker, and next gate whenever verified work changes state. Record accepted choices in [DECISIONS.md](DECISIONS.md), not here.
