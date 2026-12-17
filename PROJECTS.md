# Project Lab specification

**Status:** project inventory and common evidence contract. Full client briefs, fixtures, workflow exports, rubrics, and observed results are Phase 1 deliverables; none should be described as completed learner projects.

## Required projects

| ID | Sessions | Prototype and required test evidence |
| --- | --- | --- |
| P01 | 5–14; AI extension later | Product listing/data entry: validate supplier rows, prevent duplicate entries, generate approved listing drafts. Test invalid and repeated records. |
| P02 | 15–21 | Appointment booking: availability, confirmation, reminders. Test conflicts and repeat requests. |
| P03 | 22–29 | Customer feedback analytics: topic/sentiment classification, validated report. Test accuracy and uncertainty. |
| P04 | 27–31 | Email/support automation: categorize, route, draft, escalate. Test misrouting and human approval. |
| P05 | 32–37 | Invoice/payment reminder: extract fields, calculate dates/amounts deterministically, draft approved reminder. Test duplicate and unjustified reminders. |
| P06 | 38–53 | SOP/knowledge assistant: approved checklist and source-grounded answers. Test citations, completeness, abstention. |
| P07 | 46–60 | IT help desk: scoped tools, retrieval, escalation. Test restrictions and recovery. |
| P08 | 61–75 | Lead qualification/reactivation in Make: eligibility, opt-out, segmentation, follow-up draft/approval. Test duplicate prevention and budgeted free-plan usage. |
| P09 | 76–84 | Customer support intake in Zapier plus separate local FAQ exercise. Keep mandatory Zap two-step/free-plan compatible; test unsupported questions and escalation. |
| P10 | 54–60 kickoff; 85–90 | Inquiry to CRM, availability, confirmed booking, approved follow-up, reporting. Test end-to-end failure and restoration. |

Five portfolio cases proposed by the blueprint: P01 catalog, integrated P03/P04 feedback/support, P05 invoice/reminders, P06 knowledge assistant, and P10 capstone. Their evidence may be combined without pretending they are five separate production deployments.

## Optional projects

P11 voice receptionist with simulated audio; P12 proposal response from approved documents; P13 sales call analysis from synthetic or consented transcripts; P14 contract checklist for human review; P15 churn/win-back with transparent rules and consent. Optional projects never reduce required progress.

## Brief and submission contract

Each brief needs a simulated client, target user, current process, pain point, scope, inputs/outputs, constraints, risks, measurable success criteria, fixture, and handover. Each submission needs architecture, reproducible sanitized workflow, normal/failure tests, AI evaluation where used, security review, measured or clearly estimated value, README, limitations, and demo evidence. The check route and acceptance authority are still proposed in [ASSESSMENT_POLICY.md](docs/ASSESSMENT_POLICY.md).

Use synthetic or explicitly authorized sandbox data. Do not publish real business/customer records or claim time savings without a measured baseline.
