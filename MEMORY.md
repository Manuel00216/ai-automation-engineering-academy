# Project memory and decision handoff

**Purpose:** short, durable context for the next developer or AI agent. [STATUS.md](docs/STATUS.md) is the current progress record; [DECISIONS.md](docs/DECISIONS.md) is the decision log. This file summarizes why the baseline looks as it does and what must be reconsidered.

## Baseline carried from the blueprint

- Free, open, project-based program with 90 study sessions, three sequential courses, 16 modules, ten required and five optional projects, and five portfolio cases.
- Target: portfolio-ready junior competence, without promising expert mastery, employment, or client acquisition.
- Laravel/PHP/Livewire/MySQL modular monolith; responsive web app first, PWA and optional notifications later.
- n8n first, then Make and Zapier; optional local/cloud/mock AI; synthetic data and no mandatory paid plan.
- Competency evidence, reliable workflows, human approval for sensitive actions, and private learner progress take priority over XP/streaks.

## Decisions made in this repository

| Date | Decision | Record |
| --- | --- | --- |
| 2026-12-18 | Add Phase 0 as predevelopment; keep P0 as essential release priority | `docs/DECISIONS.md` ADR-001 |
| 2026-12-18 | User approved MIT for original code and CC BY 4.0 for original curriculum | `LICENSE`, `CONTENT_LICENSE.md`, ADR-006 |
| 2026-12-18 | Publish a sanitized planning baseline, not the source Word file or real business data | `README.md`, `docs/REVIEW.md` |

## Unresolved before app implementation

1. Who can accept a project, and how are self-check, automated checks, and human review represented?
2. How do the five assessment weights produce an 80% final result, including retries and missing work?
3. Which curriculum corrections are allowed in place and which require a new version?
4. What are the exact free-plan recipes and usage budgets for P08/P09?
5. What local hardware and reachable deployment profiles will be supported?
6. What does the M01/P01 beginner pilot show about actual time and difficulty?
7. Are graded answer keys private, or are assessments explicitly open-book self-checks in this public repository?

Do not infer an answer from a proposed paragraph. Record the accepted resolution in `docs/DECISIONS.md`, update dependent documents, and change `docs/STATUS.md` only with evidence.
