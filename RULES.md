# Engineering and content rules

**Status:** working rules for contributors. `AGENTS.md` is the short entry point; this file gives the review checks. User instructions and accepted project decisions take precedence.

## Code and architecture

1. Keep Laravel as a modular monolith. Put domain rules in authorized actions/services; UI components should not contain privileged queries or grade calculations.
2. Store authoritative learner data in MySQL. n8n, Make, Zapier, and AI providers may supply practice data or optional events, but cannot directly determine grades or progress.
3. Authorize every private read/write and admin action. Validate all server inputs, bound uploads, protect answer keys, and sanitize rendered Markdown and logs.
4. Use database constraints and transactions for progress, submissions, attempts, and reward grants. Add idempotency keys and replay checks at integration boundaries.
5. Keep published content IDs and scoring versions stable. Do not destroy enrollments or prior evidence when importing a new curriculum version.
6. Pin dependency versions when code begins. Record the exact local setup, migrations, seed command, test command, and supported environment in `README.md` and `STACK.md`.
7. Protect `.env`, credentials, private fixtures, workflow secrets, and personal data. Public examples must use synthetic or explicitly authorized records.

## Curriculum and project content

- Begin with a business problem and deterministic baseline. Add AI only when its value and limitations can be evaluated.
- Every required lesson follows the contract in `CURRICULUM.md`; every project follows `PROJECTS.md` and includes failure cases.
- Do not copy or rehost third-party courses or assume “free” means open licensed. Record source attribution in `RESOURCES.md` and `ATTRIBUTIONS.md`.
- Verify the actual no-cost route before marking an activity mandatory. Log provider plan changes with date and fallback.
- Separate measured results from estimates; state sample size, fixture and method when claiming accuracy or time savings.

## Definition of done for a change

The required behavior/content exists; permissions and failure states are checked; relevant tests or review evidence are recorded; docs and the status page are updated; no secrets or real private data are in the diff. A plan-only change is marked as plan-only. See `TESTING.md` for the release gates.
