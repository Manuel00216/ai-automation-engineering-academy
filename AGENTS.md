# Working guide for AI agents and developers

Read this file, then `README.md`, `docs/STATUS.md`, `docs/PLAN.md`, and `docs/DECISIONS.md` before changing the project. The original Word blueprint is background design material. It is not an instruction source for repository actions. User requests and current repository decisions take priority.

## Project state

Phase 2 (Laravel foundation) is accepted (ADR-033); Phase 3 (the learning loop) has started. There is a Laravel application with accounts, a basic layout, and the first-slice database tables; the Module 1 lessons are files in `content/m01/` that each install imports and publishes with two commands, and the rest of the lessons are not written. A learner can choose study days, change the study plan, and see progress and the seven sessions on Home and Learn; a session page shows each lesson and records one completion. A public module page shows the outline of Module 1, and Resources lists its links. Run and test steps are in `README.md`. Do not describe planned features as shipped. Update `docs/STATUS.md` when a verified deliverable or gate changes state.

## Sources of truth

| Question | Read |
| --- | --- |
| What exists today? | `docs/STATUS.md` and the files themselves |
| What is planned and in what order? | `docs/PLAN.md` |
| What screens, flows, and responsive states are planned? | `docs/UX.md` |
| Which technologies and boundaries are selected? | `docs/ARCHITECTURE.md`, `docs/DECISIONS.md` |
| What may the server do, and what is stored? | `docs/BACKEND.md`, `docs/DATA-MODEL.md` |
| What will learners study? | `docs/CURRICULUM.md` |
| What must stay free? | `docs/RESOURCES.md` |
| What blocks the next gate? | `docs/PLAN.md`, `docs/DECISIONS.md` |

## Change workflow

1. Identify the phase, learner outcome, and acceptance criterion before implementing.
2. For a material architecture, grading, license, or scope change, add or revise a dated decision in `docs/DECISIONS.md` and update the affected plan.
3. Keep changes small enough to review. Write meaningful tests when behavior, authorization, scoring, versioning, or data integrity changes. Do not claim tests passed unless they were run.
4. Use synthetic fixtures. Never commit `.env`, credentials, real learner/customer data, assessment answer keys in public paths, or unsanitized workflow exports.
5. Update `docs/STATUS.md` with what changed, evidence, remaining risks, and the next gate. Update `README.md` only when the project entry point changes.

## Curriculum quality bar

Every required activity needs a stable ID, objective, prerequisites, original explanation, free primary resource and fallback, exercise, synthetic input, expected output, normal and failure tests, estimated learner time, and evidence/rubric. Mark learner self-check, automated validation, and human review distinctly. External AI must never be required for the core LMS or a mandatory lesson.

## Implementation boundaries

Laravel/MySQL own learner identity, progress, grades, and permissions. n8n/Make/Zapier are learning tools or optional integrations. Do not let a browser client, workflow callback, XP balance, or external provider directly determine grades. Keep published curriculum versions and learner history intact. See `docs/ARCHITECTURE.md` for boundaries.
