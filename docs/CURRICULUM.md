# Curriculum plan

**Status:** topic and project map from the blueprint, not completed learning content. [STATUS.md](STATUS.md) shows what remains to author and test. A session is a unit of study, not necessarily one consecutive calendar day; learners may schedule rest days.

## Learning design

Each module moves from business problem discovery to concepts, workflow design, build, evaluation, and showcase. Every project evolves from a functional baseline toward AI-assisted, reliable, and portfolio-ready versions only when AI adds measured value. The target is portfolio-ready junior competence, not guaranteed expert mastery or employment.

The blueprint's three-hour session allocates 36 minutes to concepts/resources, 30 to guided practice, 78 to independent implementation, 24 to testing/troubleshooting, and 12 to documentation/reflection. These are hypotheses until the beginner pilot measures actual time.

## Module sequence

| Module | Sessions | Focus | Main project/checkpoint |
| --- | --- | --- | --- |
| M01 Automation foundations | 1–7 | Business process, triggers/actions, deterministic vs AI, local n8n, data validation | Start P01; setup and first-workflow checkpoint |
| M02 APIs, webhooks and data | 8–14 | HTTP, JSON, API tests, credentials, webhooks, data storage, duplicates | Finish P01 V1 |
| M03 Workflow engineering | 15–21 | Expressions, branching, transforms, pagination, schedules, calendar conflicts | P02 appointment booking |
| M04 Generative AI | 22–29 | Limits, context, prompts, mock/local AI, structured output, classification | P03; enhance P01; start P04 |
| M05 Business workflows | 30–37 | Email/support, invoice extraction, deterministic dates, approvals, retry/dedup | P04 and P05 |
| M06 Agents and knowledge | 38–45 | SOP discovery, scoped tools, state, approvals, checklist | P06 V1; P07 scaffold |
| M07 RAG and MCP | 46–53 | Retrieval, embeddings, ingestion, citations/abstention, tool permissions | P06 V2; P07 knowledge reuse |
| M08 Production engineering | 54–60 | Architecture, retries, idempotency, security, monitoring, backup | P07 complete; P10 design |
| M09 Make foundations | 61–64 | Free-plan limits, scenarios, connections, mapping, known pattern | P08 V1 |
| M10 Make workflow logic | 65–68 | Routers, filters, iterators, aggregation, duplicate-safe segments | P08 segmentation |
| M11 Make integrations | 69–71 | Supported apps, credentials, errors | P08 V2 |
| M12 Make AI workflows | 72–75 | Qualification, consent, draft/approval, platform comparison | P08 complete |
| M13 Zapier foundations | 76–78 | Triggers/actions, connections, mapping, free-plan basic Zap | P09 intake |
| M14 Zapier business workflows | 79–81 | Intake, notification, validation, failures, comparison | P09 V1 |
| M15 AI application automation | 82–84 | Approved FAQs, local FAQ simulation, escalation, unsupported questions | P09 complete |
| M16 Professional readiness | 85–90 | Capstone tests, recovery, portfolio, demo, unfamiliar challenge | P10 and five portfolio cases |

## Lesson definition of ready

A required lesson needs a stable ID/version, one observable outcome, prerequisites, original explanation, a verified free resource and fallback, guided exercise, independent challenge, synthetic input, expected output, normal and failure checks, evidence prompt, rubric, time estimate, and review question. Authors must not copy third-party lessons. Store external provider, URL, language, access class, license note, and last-verified date in `RESOURCES.md` or versioned content metadata.

## Immediate authoring slice

The [M01 pilot draft](../content/pilot/M01.md) and [P01 brief](../content/pilot/P01.md) start this work. Add a local-tooling orientation, simple data-table and debugging concepts, and a no-cost fixture path before MySQL. The interactive beginner trial follows the usable slice in Phase 4; revise time estimates from its observations. Remaining lesson manuscripts and assessment questions are produced in Phase 5 batches.

## Project Lab

All projects are educational prototypes. Full briefs, fixtures, workflow exports, rubrics, and observed results are Phase 1 deliverables. Five portfolio cases are proposed: P01 catalog; integrated P03/P04 feedback/support; P05 invoice/reminders; P06 knowledge assistant; and P10 capstone.

| ID | Study sessions | Prototype and required evidence |
| --- | --- | --- |
| P01 | 5–14; AI extension later | Product listing/data entry: M01 validates a record; M02 adds storage and duplicate tests for V1; approved drafts follow. |
| P02 | 15–21 | Appointment booking: availability, confirmation, reminders, conflict/repeat tests. |
| P03 | 22–29 | Feedback analytics: classification, validated report, accuracy/uncertainty tests. |
| P04 | 27–31 | Email/support: categorization, routing, draft, escalation, approval. |
| P05 | 32–37 | Invoice/reminders: extraction, deterministic calculations, duplicate/unjustified-reminder tests. |
| P06 | 38–53 | SOP assistant: approved checklist, source-grounded answers, citation/abstention tests. |
| P07 | 46–60 | IT help desk: scoped tools, retrieval, escalation, restriction/recovery tests. |
| P08 | 61–75 | Make lead qualification/reactivation: eligibility, opt-out, segments, approved draft, dedupe. |
| P09 | 76–84 | Free-plan Zapier intake/notification plus separate local FAQ exercise; unsupported-question test. |
| P10 | 54–60 kickoff; 85–90 | End-to-end inquiry to confirmed booking, approved follow-up and report; failure/restore tests. |

Optional P11–P15 cover simulated voice reception, proposal response, sales-call analysis, contract checklist, and churn/win-back. They do not block graduation. Each project needs a simulated client brief, requirements, architecture, synthetic fixture, reproducible sanitized workflow, normal/failure tests, security review, rubric, limitations, and handover. Claims of saved time or accuracy need measured evidence or an explicit estimate label.

## Assessment and evidence policy

Keep four signals separate: required activity completion, validated required projects, skill mastery, and schedule position. XP and streaks do not prove mastery. Knowledge questions and explanations are public and open-book; practice attempts may be scored for feedback, but never described as a secure exam. The blueprint proposes weights of 10% knowledge, 15% guided practice, 25% independent challenges, 35% project implementation, and 15% testing/documentation. These weights and the 80% graduation threshold are a proposal until all required rubrics, missing-work rules, and retry rules are implemented and tested. Do not issue a graduation result from the M01 pilot.

Evidence states distinguish draft, submitted, self-checked, automatically validated, needs revision, and human-reviewed when a reviewer is actually assigned. A learner can self-check and submit; only the LMS validator can mark a fixture pass, and only an authorized reviewer can claim human review. Each rubric must specify which checks are machine-verifiable and which are self-attested. Do not label a self-attested project as independently verified. See [DECISIONS.md](DECISIONS.md).

## Authoring contracts

For a lesson, record stable ID/version, objective, prerequisites, estimated time, original explanation, specific free source and fallback, guided practice, independent build, synthetic input, expected output, normal and failure tests, evidence/rubric, and review prompt. For a project, add the client problem, scope, constraints, measurable success, V1–V4 outcomes, approval boundary, evaluation set, and known limitations. Templates are unnecessary until authors start Phase 1; these contracts are the current source of truth.
