# Curriculum plan

**Status:** topic map from the blueprint, not completed learning content. [Progress](docs/STATUS.md) and [Phase 0 gate](docs/PHASE_0.md) show what remains to author and test. A session is a unit of study, not necessarily one consecutive calendar day; learners may schedule rest days.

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

Complete M01 and the P01 V1 brief before bulk writing. Add a local-tooling orientation, simple data-table and debugging concepts, and a no-cost fixture path before MySQL. Test with actual beginners and revise time estimates. Exact lesson manuscripts and assessment questions are Phase 1 deliverables.
