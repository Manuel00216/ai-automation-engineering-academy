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

ADRs 001–007 were recorded on 18 December 2026. ADR-008 records the approved implementation sequence. ADRs 009–011 record the approved Phase 0 direction on 18 December 2026. Alternatives considered: private scored question bank, mandatory human marking, and in-place edits to published rubrics. Affected documents: PLAN, CURRICULUM, ARCHITECTURE, QUALITY, STATUS, and P01. Future decisions must include a date, alternatives considered, and affected documents.

## Decisions required before implementation

- How will the full set of rubrics yield a defensible final score and 80% threshold? The blueprint's weights are a proposal until the required project validators and evidence rules exist. For the M01 slice, a public open-book knowledge check is formative; a project segment is validated only when the required fixture cases pass and evidence is attached.
- What are the minimum supported hardware profiles and the hosted deployment target for cross-device use?
- What is the measured beginner time budget after the Phase 4 M01/P01 trial?
- Which exact Make and Zapier connectors are available on free plans for P08/P09 at lesson publication?
- Answer the five first-slice questions (validator input and trust, what the project measure counts in a partial slice, whether the M01 self-check yields a score, activity granularity, prerequisite enforcement) listed with recommended defaults in [QUALITY.md](QUALITY.md#open-questions-for-review). They shape the first-slice ERD and must be settled before migrations. Raised 18 December 2026; none is decided.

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

