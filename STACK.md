# Technology stack

**Status:** selected architecture, not an installed application. Pin supported versions and record them here when Phase 2 begins. No package manifests exist yet.

| Area | Planned choice | Purpose / boundary |
| --- | --- | --- |
| Language and framework | PHP and Laravel | Modular monolith, domain rules, authorization, queues, scheduled work |
| UI | Blade, Livewire, Tailwind CSS | Server-rendered, responsive learner and admin interfaces |
| Application database | MySQL Community Edition with Eloquent and migrations | Authoritative learner accounts, curriculum versions, progress, evidence, assessments |
| Authentication | Laravel starter kit with sessions, policies, middleware | Learner and administrator access; exact starter kit selected in Phase 2 |
| Charts | Chart.js | Progress views; never the source of grade calculations |
| Automation practice | Self-hosted n8n, then Make, then Zapier | Educational projects; LMS does not depend on these services being online |
| n8n persistence | n8n's own SQLite for local training | Separate from the Laravel MySQL database |
| AI practice | Mock fixtures first, optional local Ollama and eligible Gemini API | Validate output and route uncertainty; no mandatory paid API |
| Build and tests | Composer, npm/Vite, Git/GitHub, Pest | Versions and commands will be documented after scaffold creation |
| Client delivery | Responsive web app first; optional PWA later | Install, offline reading, and push require separate acceptance tests |

## Environment profiles to define

- **Local development:** Windows-compatible setup with private services and synthetic data. Document minimum PHP, Node, MySQL, n8n, Docker, and optional AI hardware requirements during Phase 1/2.
- **Reachable deployment:** a separately documented host with HTTPS, backups, scheduled jobs, and tested account-based cross-device access. A local machine that is off cannot synchronize or send reminders.

Before assigning a mandatory Make, Zapier, or cloud AI exercise, verify the exact connector and free-plan limits in `docs/FREE_PATH.md`.
