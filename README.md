# AI Automation Engineering Academy

An open learning project for aspiring AI automation engineers. The planned program has 90 study sessions across n8n, Make, and Zapier, with ten required projects and five optional projects. It teaches problem discovery, workflow design, building, testing, reliability, and portfolio evidence. The target is portfolio-ready junior competency; completing the program does not guarantee employment or expert proficiency.

**Status:** Phase 0 planning baseline. The LMS and full lessons are not implemented yet.

**Current progress:** [Project status](docs/STATUS.md) shows what exists, what is open, and the next gate. Contributors and AI agents should read [AGENTS.md](AGENTS.md) before changing the repository.

## Start here

- [Phase 0 baseline and exit gate](docs/PHASE_0.md)
- [Architecture and curriculum review](docs/REVIEW.md)
- [Product scope and release priorities](docs/PRODUCT.md)
- [Curriculum map](docs/CURRICULUM_MAP.md)
- [Project inventory](docs/PROJECTS.md)
- [Free access matrix](docs/FREE_PATH.md)
- [Architecture decisions](docs/DECISIONS.md)
- [Technology stack](STACK.md)
- [Application architecture](docs/ARCHITECTURE.md)
- [Development roadmap](docs/ROADMAP.md)
- [Risk register](docs/RISKS.md)

## Open locally in VS Code

Clone this repository and open the resulting folder in VS Code. There is no application to install or run yet; Phase 2 will add setup commands once versions and dependencies are pinned.

```bash
git clone https://github.com/Manuel00216/ai-automation-engineering-academy.git
code ai-automation-engineering-academy
```

## Planned product

The proposed LMS uses Laravel, Livewire, Blade, Tailwind CSS, and MySQL. Its first release will support accounts, lessons, practical evidence, assessments, progress, and a responsive interface. Gamification, PWA features, notifications, and external AI integrations follow only after the core learning loop works. n8n is a learning tool and optional integration, not the source of truth for learner progress.

The course will use synthetic or authorized sandbox data. Mandatory exercises must have a no-cost path without a payment card, paid trial, or AI subscription. External service limits will be checked before lessons are published.

## Repository boundaries

This repository contains planning documents only during Phase 0. It does not contain the source Word document, real customer records, credentials, proprietary course materials, or claims of measured business results. Original code is licensed under MIT and original learning content under CC BY 4.0; see [licensing](CONTENT_LICENSE.md). Third-party content remains under its own terms.

## Contributing and security

See [CONTRIBUTING.md](CONTRIBUTING.md) and [SECURITY.md](SECURITY.md). Before adding any workflow export or sample data, remove credentials and replace personal or business data with synthetic fixtures.

