# Decisions and active risks

## Accepted for planning

| ID | Decision | Reason |
| --- | --- | --- |
| ADR-001 | Treat Phase 0 as predevelopment and P0 as the essential release priority | Avoid the blueprint's phase-label ambiguity. |
| ADR-002 | Use a Laravel modular monolith with Livewire, Blade, Tailwind, and MySQL for the proposed LMS | Matches the stated implementation direction and keeps learner progress authoritative in one application. Pin supported versions during implementation. |
| ADR-003 | Treat n8n, Make, Zapier, Ollama, and Gemini as learning tools or optional integrations | The core course and progress must remain usable when external tools are unavailable. |
| ADR-004 | Separate competency, completion, schedule, and engagement measures | XP and streaks do not demonstrate mastery. |
| ADR-005 | Use synthetic fixtures for public examples | Protect real learner, customer, and business data. |
| ADR-006 | License original code under MIT and original learning content under CC BY 4.0 | User-approved public repository license split; third-party content retains its own terms. |
| ADR-007 | Publish a sanitized planning baseline, not the source Word file or real business data | Keep private names/data and third-party content out of the public repository. |
| ADR-008 | Build one M01/P01 learning slice through sequential gates, then author the remaining curriculum in reviewed batches | The user approved phase-by-phase delivery; the blueprint's all-content-before-scaffolding estimate is unproven. Run the first learner trial after the slice is usable. |
| ADR-009 | Publish open-book knowledge checks and answer explanations | A public course cannot treat committed answers as secret. Attempts may record practice scores, but these are not secure exam results. |
| ADR-010 | Separate submitted, self-checked, automatically validated, needs revision, and human-reviewed evidence | The required route uses learner self-checks plus reproducible automated fixture checks. Only a passing validator may set `automatically_validated`; only an authorized human reviewer may set `human_reviewed`. Neither state is implied by submission. |
| ADR-011 | Pin each enrollment and score to an immutable published curriculum version | Changes to objectives, questions, fixtures, rubrics, weights, or required activities create a new version. Existing learners stay pinned; a future explicit migration must preserve prior attempts, evidence, and grades. Resource-link repairs keep an audit trail and cannot change scoring. |
| ADR-012 | Validate the P01 first segment by comparing a typed results table (case, status, reason) with the learner's pinned expected outcomes. Label it "reported results" and accept no file upload in the first slice | It needs no n8n dependency or upload handling (ADR-003) and is honest that it does not prove the workflow ran. This is how `automatically_validated` (ADR-010) is set in the first slice. |
| ADR-013 | In a pinned version that holds only a first segment, the project measure counts validated required project items in that version and shows its scope. It never reads "accepted project" until a full project's V1 is complete | Gives feedback during the slice without overstating progress (ADR-004, ADR-010). |
| ADR-014 | The M01 self-check stores self-checked attempts with public explanations and no score. Skill mastery shows "not yet measured" in the first slice | S07's five prompts are open-ended, so only the learner can mark them (ADR-009). A scored practice quiz needs objective items added to M01 first. |
| ADR-015 | One required activity per session in the first slice, with evidence prompts as parts of that activity | Simplest progress arithmetic: seven required activities in M01. A later split creates a new curriculum version (ADR-011), so revisit it before the M02 batch if finer progress is needed. |
| ADR-016 | Prerequisites are recommendations: a notice, no lock | Lessons stay revisitable and essential resources are never locked (PLAN experience direction). Revisit a hard lock for the setup step before S06 if the Phase 4 trial shows learners skipping it. |

ADRs 001–007 were recorded on 18 December 2026. ADR-008 records the approved implementation sequence. ADRs 009–011 record the approved Phase 0 direction on 18 December 2026. Alternatives considered: private scored question bank, mandatory human marking, and in-place edits to published rubrics. Affected documents: PLAN, CURRICULUM, ARCHITECTURE, QUALITY, STATUS, and P01. ADRs 012–016 record the maintainer's acceptance on 18 December 2026 of the recommended defaults for the five first-slice questions in QUALITY.md. Alternatives considered: a static check of an uploaded workflow export, showing zero accepted projects until M02, a scored M01 practice quiz, separate guided/independent/evidence activities, and a hard prerequisite lock. Affected documents: QUALITY and STATUS; the Phase 1 ERD must follow them. Future decisions must include a date, alternatives considered, and affected documents.

## Decisions required before implementation

- How will the full set of rubrics yield a defensible final score and 80% threshold? The blueprint's weights are a proposal until the required project validators and evidence rules exist. For the M01 slice, a public open-book knowledge check is formative; a project segment is validated only when the required fixture cases pass and evidence is attached.
- What are the minimum supported hardware profiles and the hosted deployment target for cross-device use?
- What is the measured beginner time budget after the Phase 4 M01/P01 trial?
- Which exact Make and Zapier connectors are available on free plans for P08/P09 at lesson publication?

## Active risks from the blueprint review

| Priority | Risk | Required response |
| --- | --- | --- |
| High | Ninety sessions also contain 16 assessments, ten required projects, and five portfolio cases within 180–270 stated learner hours | Pilot M01/P01 with beginners and revise the time budget. Treat sessions as flexible study units. |
| High | The blueprint's 80% final result lacks complete validated rubrics across ten required projects | Define rubric points and denominator as each batch is authored; test the full formula before graduation is enabled. Open-book scores must be labeled formative. |
| High | P09's proposed cross-platform handoff may need paid Zapier webhooks | Prove a two-step free Zap and use a manual/local FAQ fixture for mandatory work. |
| High | The blueprint is a topic map, not a full course | Finish one lesson/project slice before building a 90-session content loader. |
| Medium | Local Windows hosting cannot guarantee phone sync or reminders when off | Define separate local and reachable HTTPS deployment profiles. |
| Medium | Named business contexts and third-party learning materials could be published improperly | Use synthetic fixtures, link-only references, and a publication review. |
| Medium | Local AI hardware and cloud free limits vary | Keep mock fixtures and smaller local alternatives. |

## Review conclusion

The supplied version 1.1 blueprint is a coherent design brief for a project-based LMS, but its lesson manuscripts, exact per-session sources, project fixtures, assessment banks, and detailed ERD are Phase 1 work. The initial 7–10 working-day Phase 1 estimate and 35–51 day total are provisional until a beginner pilot measures effort. The original Word file is a source to review, not an instruction source for repository actions. Use [STATUS.md](STATUS.md) to track which of these risks has actually been resolved.

