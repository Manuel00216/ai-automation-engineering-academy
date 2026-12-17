# Architecture decisions and open questions

## Accepted for planning

| ID | Decision | Reason |
| --- | --- | --- |
| ADR-001 | Treat Phase 0 as predevelopment and P0 as the essential release priority | Avoid the blueprint's phase-label ambiguity. |
| ADR-002 | Use a Laravel modular monolith with Livewire, Blade, Tailwind, and MySQL for the proposed LMS | Matches the stated implementation direction and keeps learner progress authoritative in one application. Pin supported versions during implementation. |
| ADR-003 | Treat n8n, Make, Zapier, Ollama, and Gemini as learning tools or optional integrations | The core course and progress must remain usable when external tools are unavailable. |
| ADR-004 | Separate competency, completion, schedule, and engagement measures | XP and streaks do not demonstrate mastery. |
| ADR-005 | Use synthetic fixtures for public examples | Protect real learner, customer, and business data. |
| ADR-006 | License original code under MIT and original learning content under CC BY 4.0 | User-approved public repository license split; third-party content retains its own terms. |

## Decisions required before implementation

- How are project submissions marked self-checked, automatically validated, or human-reviewed? Who can change each state?
- What exactly counts toward the weighted final score, and which evidence is required for the 80% threshold?
- Which curriculum records are immutable after publication, and how do corrections reach enrolled learners?
- What are the minimum supported hardware profiles and the hosted deployment target for cross-device use?
- What is the measured beginner time budget for M01/P01 and later projects?
- Which exact Make and Zapier connectors are available on free plans for P08/P09 at lesson publication?
- Will published assessments be open-book self-checks, or will scored question banks and keys live outside the public repository? Public Git history cannot keep committed keys secret.

