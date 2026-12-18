# Development and release quality

**State:** working standards and planned tests. No application test suite exists yet; exact commands and CI are Phase 2 work. [STATUS.md](STATUS.md) records verified results.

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
| UX/accessibility | Keyboard/focus, narrow and desktop content, chart text alternative, clear errors | Phase 8 |
| PWA/notifications if shipped | Cache update/logout, no private data/key cache, offline write notice, opt-in/quiet hours/dedupe | P2 gate |
| Operations | Fresh install, restart persistence, MySQL/n8n/content backup and restore | Release |

## Evidence required to close a gate

Record date, environment/version, command or manual procedure, fixture, expected and actual result, reviewer, and linked issue for failures. A green test run does not replace beginner content trials or manual accessibility review. No untested feature is “verified.”

## P0 minimum acceptance

A learner completes and resumes a mandatory module and project with clear evidence status. Auth, ownership, duplicate protection, curriculum pinning, and formative score calculations pass tests. A graduation score requires the later full set of validated rubrics and its own release gate. Core LMS behavior works when n8n, Make, Zapier, Ollama, Gemini, or push is unavailable. Sensitive outgoing messages and financial drafts require human approval.
