# Verification and release test plan

**Status:** planned checks. No application tests have run because no LMS code exists. Test commands and CI will be added in Phase 2.

| Area | Minimum scenarios | Gate |
| --- | --- | --- |
| Content and free access | Complete one required module and project using only documented free/local tools; links/resources available; fixture results reproducible | Phase 0 pilot and Phase 1 content approval |
| Identity and authorization | Guest limits; learner owns progress/evidence; admin publish restricted; cross-user read/write denied | Phase 2 and each release |
| Curriculum/versioning | Enroll against published version; import correction/new version; retain old attempts, rubrics and progress | Phases 3, 6 |
| Progress/grading | Required vs optional math; 16 assessments; score weights; duplicate completion/replay; concurrent requests | Phases 4–5 |
| Projects/AI | Normal, invalid, duplicate, timeout, uncertain, unsupported and escalation cases; human approval for outward/sensitive actions | Phases 4, 7 |
| Integrations | Missing n8n/model, rate limit, invalid JSON, retry cap, idempotent inbound event, sanitized log | Phase 7 |
| Responsive/accessibility | Keyboard and focus, readable lesson/project content, mobile and desktop, chart text alternative, errors | Phase 8 |
| PWA/notifications if shipped | Install/browser mode, cache update/logout, no private grade/key cache, offline write notice, opt-in/quiet hours/dedupe | P2 release gate |
| Operations | Fresh install, restart persistence, MySQL/n8n/content backup and restore | Phase 8 |

## Evidence record for each release gate

Record date, environment/version, test command or manual procedure, fixture, expected result, actual result, reviewer, and linked issue for failures. A green test run does not replace a real beginner content trial or manual accessibility review. No untested feature should be marked “verified” in `docs/STATUS.md`.

## P0 minimum acceptance

One complete module and required project must work end to end on free tools, including a failed case, with clear self-check/automated/reviewed status. Core LMS behavior must still work when n8n, Ollama, Gemini, Make, Zapier, or push permission is unavailable. Authorization, duplicate protection, and curriculum pinning need automated tests.
