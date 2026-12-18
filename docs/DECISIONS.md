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

ADRs 001–007 were recorded on 18 December 2026. ADR-008 records the approved implementation sequence. Future decisions must include a date, alternatives considered, and affected documents.

## Decisions required before implementation

- How are project submissions marked self-checked, automatically validated, or human-reviewed? Who can change each state?
- What exactly counts toward the weighted final score, and which evidence is required for the 80% threshold?
- Which curriculum records are immutable after publication, and how do corrections reach enrolled learners?
- What are the minimum supported hardware profiles and the hosted deployment target for cross-device use?
- What is the measured beginner time budget after the Phase 4 M01/P01 trial?
- Which exact Make and Zapier connectors are available on free plans for P08/P09 at lesson publication?
- Will published assessments be open-book self-checks, or will scored question banks and keys live outside the public repository? Public Git history cannot keep committed keys secret.

## Active risks from the blueprint review

| Priority | Risk | Required response |
| --- | --- | --- |
| High | Ninety sessions also contain 16 assessments, ten required projects, and five portfolio cases within 180–270 stated learner hours | Pilot M01/P01 with beginners and revise the time budget. Treat sessions as flexible study units. |
| High | “Accepted” projects and an 80% final result lack an acceptance authority and calculation rule | Decide self-check, automated, and optional human-review states; define rubric and score formula. |
| High | Public assessment banks conflict with protected answer keys | Use open-book self-checks or keep scored keys in a private store; never commit secret keys. |
| High | P09's proposed cross-platform handoff may need paid Zapier webhooks | Prove a two-step free Zap and use a manual/local FAQ fixture for mandatory work. |
| High | The blueprint is a topic map, not a full course | Finish one lesson/project slice before building a 90-session content loader. |
| Medium | Local Windows hosting cannot guarantee phone sync or reminders when off | Define separate local and reachable HTTPS deployment profiles. |
| Medium | Published corrections could silently alter old scores or progress | Define version boundaries and migration behavior before migrations. |
| Medium | Named business contexts and third-party learning materials could be published improperly | Use synthetic fixtures, link-only references, and a publication review. |
| Medium | Local AI hardware and cloud free limits vary | Keep mock fixtures and smaller local alternatives. |

## Review conclusion

The supplied version 1.1 blueprint is a coherent design brief for a project-based LMS, but its lesson manuscripts, exact per-session sources, project fixtures, assessment banks, and detailed ERD are Phase 1 work. The initial 7–10 working-day Phase 1 estimate and 35–51 day total are provisional until a beginner pilot measures effort. The original Word file is a source to review, not an instruction source for repository actions. Use [STATUS.md](STATUS.md) to track which of these risks has actually been resolved.

