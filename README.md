# AI Automation Engineering Academy

An open, project-based learning program planned for aspiring AI automation engineers: 90 study sessions, 16 modules, ten required projects, and five optional projects across n8n, Make, and Zapier. The target is portfolio-ready junior competency, without a guarantee of employment or expert mastery.

**Current state:** Phase 0 planning, with [M01/P01 pilot drafts](content/pilot/M01.md). The LMS and full course are not built. See [project status](docs/STATUS.md) for verified progress and the next task.

## Project documents

All project plans and progress live in `docs/`:

| Need | Document |
| --- | --- |
| Current progress and next task | [Status](docs/STATUS.md) |
| Product scope, UX, phases, tasks | [Plan](docs/PLAN.md) |
| Screens, flows, responsive states (first slice) | [UX](docs/UX.md) |
| Server actions and permissions (first slice) | [Backend](docs/BACKEND.md) |
| Database and content files (first slice) | [Data model](docs/DATA-MODEL.md) |
| Modules, projects, assessment contract | [Curriculum](docs/CURRICULUM.md) |
| Stack, boundaries, data model | [Architecture](docs/ARCHITECTURE.md) |
| Engineering rules and test gates | [Quality](docs/QUALITY.md) |
| Learning sources, free routes, attribution | [Resources](docs/RESOURCES.md) |
| Accepted choices, open questions, risks | [Decisions](docs/DECISIONS.md) |

AI agents and developers should also read [AGENTS.md](AGENTS.md).

## Open in VS Code

```bash
git clone https://github.com/Manuel00216/ai-automation-engineering-academy.git
code ai-automation-engineering-academy
```

There is no application install command yet. Phase 2 will add a Laravel setup guide after dependencies are pinned.

## Public repository boundaries

Use synthetic or authorized sandbox data. Do not commit credentials, private learner/customer records, unsanitized workflow exports, or copied third-party courses. Original code is under [MIT](LICENSE); original curriculum content is under [CC BY 4.0](CONTENT_LICENSE.md). See [resource attribution](docs/RESOURCES.md), [contribution guide](CONTRIBUTING.md), and [security policy](SECURITY.md).
