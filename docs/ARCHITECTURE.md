# Proposed application architecture

**State:** planning only. This document describes the target boundaries; no services or migrations are implemented. Detailed schema and deployment choices are Phase 1 deliverables.

## Core request path

```text
Browser / optional installed PWA
  -> Blade + Livewire UI
  -> Laravel routes, validation, policies
  -> domain actions/services
  -> Eloquent + MySQL
```

Keep a modular monolith. Course, Learning, Project, Assessment, Portfolio, Resource, and Administration are domain areas within one Laravel app. MySQL is authoritative for enrollments, progress, project evidence, assessment attempts, and content publication. Calculate completion and competency on the server. Keep schedules and XP separate from mastery.

## Content and versioning

Author original content in version-controlled files, then import it through stable IDs. Each enrollment and score pins a published curriculum version. Objectives, questions, fixtures, rubrics, weights, and required activities are immutable after publication; changes create a new version. Existing learners remain pinned. A later explicit migration must retain prior attempts, evidence, and grades. Resource-link repairs require an audit trail and cannot alter scoring. Phase 1 specifies the exact tables and migration path. The database must enforce ownership, foreign keys, uniqueness, and transactional completion/reward writes.

## Optional integrations

```text
Laravel queue / integration adapter
  -> n8n on a separate private service
  -> optional local Ollama or eligible cloud AI

Make and Zapier: course practice environments, not grade authorities
```

Outbound jobs need correlation IDs, idempotency keys, timeouts, bounded retries, and sanitized logs. Inbound callbacks need schema validation, authenticated origin/signature where supported, event IDs, and replay protection. A provider outage must not block core learning. Sensitive outgoing messages and financial drafts require a human approval step.

## Engagement and notifications

XP uses a server-side append-only reward ledger with a unique qualifying source event. Streaks use meaningful study activity in the learner's timezone and respect planned rest days; missed dates never erase completed work. Ranks require assessment and project evidence, not XP alone.

Laravel's scheduler selects reminder candidates; queued delivery rechecks current preferences and task completion, enforces quiet hours, and deduplicates user/event/channel/window. In-app messages are the default; push and weekly reports require opt-in. No routine learner progress is sent to administrators.

## Client and operations boundaries

Start with a responsive web app. Add a manifest/service worker only after core flows work. Cache versioned public assets and selected non-sensitive lesson material; keep authenticated submissions, grades, credentials, and answer keys network-only. Cross-device progress requires the same reachable Laravel backend. Document local Windows development separately from any HTTPS deployment, backup, scheduler, queue, and restoration procedure.

## Planned data areas

- Curriculum: programs, versions, courses, modules, lessons, activities, resources.
- Learner records: users, enrollments, progress, study sessions, journals, skills.
- Evidence and grading: projects, tasks, submissions, assessments, attempts, rubric results, portfolio items.
- Operations: notifications/preferences/deliveries, audit logs, integration events.
- Engagement: XP ledger, achievements, streaks, goals, schedules.

## Selected stack (not installed)

| Area | Proposed choice | Role |
| --- | --- | --- |
| Application | PHP, Laravel | Modular monolith, authorization, scheduler and queues |
| Interface | Blade, Livewire, Tailwind CSS | Responsive server-rendered UI |
| Application store | MySQL Community Edition, Eloquent migrations | Authoritative learner and content records |
| n8n store | Separate n8n SQLite for local training | Workflow internal state, not LMS records |
| Charts | Chart.js | Display only; never calculate grades in the client |
| AI practice | Mock fixtures first; optional Ollama/Gemini | Validate and route uncertainty; no paid API requirement |
| Tooling | Composer, npm/Vite, Git/GitHub, Pest | Pin versions and commands when Phase 2 begins |
| Delivery | Responsive web first; optional PWA later | HTTPS and reachable backend needed for connected devices |

No package manifests exist yet. Phase 2 pins supported PHP/Node/MySQL/Laravel versions before scaffolding. For the M01 pilot, the [official n8n npm guide](https://docs.n8n.io/deploy/host-n8n/install-options/install-with-npm.md) installs n8n 2.x. On 18 December 2026 that guide said Node 20.19–24.x, but the current npm release (n8n 2.50.15) declares `node >=24.0.0` and exits at startup on Node 22, so use Node 24 or newer for the pilot. Learners should compare the guide with `npm view n8n engines` before installation. Use `npx n8n` or the official Docker Compose route on a local computer, with the editor bound to localhost, synthetic rows, and no real credentials or public tunnel. The paper table is a setup fallback, not proof that the runnable workflow works. A memory/CPU minimum is not claimed until the Phase 4 beginner trial measures supported machines. A separate reachable deployment needs HTTPS, scheduled jobs, persistent stores, and tested backups before cross-device features are promised.

### Laravel candidates for Phase 2 (not accepted)

Recorded from a Packagist check on 18 December 2026 so Phase 2 starts from a checked list. Nothing is installed and no decision accepts these choices; Phase 2 re-checks and pins the versions.

| Area | Candidate | Checked on Packagist |
| --- | --- | --- |
| Framework | Laravel 13.x | `laravel/framework` v13.48.0, MIT, PHP ^8.3 |
| Interface | Livewire 4 with Blade and Tailwind; no Inertia, Vue, or React (ADR-002) | `livewire/livewire` v4.4.13, MIT |
| Sign-in | Laravel Breeze | v2.4.3, MIT, supports Laravel 12 and 13 |
| Tests | Pest 5 | v5.4.0, MIT, requires PHP ^8.4, so choosing it makes PHP 8.4 the minimum |
| Queue and scheduler | Database queue and the Laravel scheduler, with no Redis | Design reasoning, not a package check |
| Avoid | The official Livewire starter kit | v1.0.1 (February 2025) requires Laravel ^12 and `livewire/flux`, whose Packagist license is "proprietary"; that conflicts with the free route unless its terms are verified |

Not verified: Breeze's current stack options, whether Livewire 4 bundles Alpine, any Flux price or terms, and Pest 4's PHP range.

## Data model and integrity contract

```text
program -> curriculum_version -> course -> module -> lesson -> activity
curriculum_version -> project -> project_task
user -> enrollment -> activity_progress / project_submission / assessment_attempt
project_submission -> rubric_result -> optional portfolio_item
```

| Area | Proposed entities | Required integrity |
| --- | --- | --- |
| Content | programs, curriculum_versions, courses, modules, lessons, activities, resources | Stable IDs/order; version pin; publication state |
| Learning | users, enrollments, progress, study_sessions, journals, skills | Owner authorization; unique enrollment/activity progress |
| Evidence | projects, tasks, requirements, submissions, assessments, attempts, answers, rubrics, portfolio | Submission revisions retained; scoring tied to exact published version |
| Engagement | xp_transactions, achievements, streaks, goals, schedules | Unique source reward and transactional grants; rest-day history retained |
| Operations | preferences, notifications/deliveries, push_subscriptions, integration_events, audit_logs | Consent, dedupe, bounded retries, sanitized logs |

Use foreign keys, unique constraints, transactions, and owner/version/status indexes. Store UTC timestamps and display learner-local dates. Exact columns, migration constraints, and retention periods are Phase 1 decisions. Knowledge checks and explanations are public and open-book; no secret scored key belongs in Git. See [DECISIONS.md](DECISIONS.md).
