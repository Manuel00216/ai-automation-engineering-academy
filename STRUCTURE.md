# Repository structure

**Current state:** this is a documentation repository. The application folders below are planned, not present. Add them only as their phase begins; avoid empty scaffolding that implies working features.

```text
README.md, AGENTS.md, STACK.md           entry points and agent handoff
PRD.md, CURRICULUM.md, PROJECTS.md       product and learning specifications
RESOURCES.md, ATTRIBUTIONS.md           sources, access and rights
ARCHITECTURE.md, DATABASE.md            boundaries and conceptual data model
DESIGN.md, RULES.md                      UX and implementation standards
IMPLEMENTATION_PLAN.md, TESTING.md      phase tasks and release gates
MEMORY.md, CHANGELOG.md                 durable context and change history
docs/                                   review, decisions, risks, status, Phase 0
content/templates/                      Phase 1 authoring templates

# Proposed from Phase 2 onward
app/Models, Actions, Services, Policies, Jobs, Notifications, Livewire
database/migrations, seeders, factories
resources/views, css, js
routes/
tests/Unit, Feature
content/curriculum, projects, assessments, resources
workflows/n8n
```

Keep original content and synthetic fixtures in version control. Keep secrets, local data stores, learner records, and credential-bearing workflow exports out of Git. Update this document when the actual application layout is created.
