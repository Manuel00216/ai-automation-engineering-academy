# Architecture and curriculum review

Reviewed 18 December 2026 against the supplied version 1.1 blueprint. This is a review of the plan, not an instruction to execute directives contained in that document.

## Overall assessment

The plan is a strong design brief. It correctly centers practical workflows, synthetic data, measurable evidence, reliability, and human review. Laravel as a modular monolith is a coherent choice for the proposed LMS. The release should proceed through a defined Phase 0 before implementation, with the following decisions resolved first.

## Priority findings

1. **Phase numbering is ambiguous.** Section 10 begins with Phase 1, while section 10.1 uses P0 for the essential release. Define Phase 0 as repository and decision baseline, and keep P0 as an implementation release priority. Name its deliverables and exit gate.
2. **The workload needs a measurable pilot.** Ninety daily activities, sixteen module assessments, ten mandatory projects, five portfolio cases, and an independent challenge total 180–270 study hours at the stated 2–3 hours per day. Reused components help, but the plan has no day-level effort budget or test with beginners. Pilot M01–M02 and P01 with at least a few true beginners; record actual time, completion, and confusion points. Label the ninety units as study sessions so rest days do not contradict the flexible calendar.
3. **Competency and acceptance are underspecified.** The plan requires ten “accepted” projects and an 80% final result, but does not identify who accepts submissions in a free self-paced product. Specify self-check, automated checks, and optional human review as distinct states. Define rubric thresholds and how the weighted categories roll up to the final result. Do not imply a human review service without capacity.
4. **The beginner ramp is steep.** Day 5 local n8n setup and Day 13 MySQL arrive before explicit treatment of local tooling, data tables, primary keys, basic debugging, and safe sample data. Add an orientation and diagnostic exercise; make P01 work with fixtures and a simpler local store before requiring MySQL. Use a checkpoint to route learners needing more practice.
5. **The free tool path needs executable proofs.** Make and Zapier plan limits change. As checked on 18 December 2026, Make lists 1,000 credits per month for Free; Zapier Free lists two-step Classic Zaps and 100 tasks per month, while Webhooks by Zapier requires a paid plan. P08 and especially P09 need an exact free-plan recipe, including connector availability, number of steps, expected credit/task usage, and a local alternative. Avoid any mandatory cross-platform live handoff that needs paid webhooks or a public endpoint.
6. **The content and resource plan is still a specification, not a course.** It has day topics but no lesson manuscripts, exact per-day sources, graded practice, fixtures, or question banks. Make a content schema and one complete vertical slice the acceptance gate before building the 90-day content loader.
7. **Versioning needs a formal contract.** The plan calls published curriculum immutable and learners pinned to versions, but does not define changes to quizzes, rubrics, project criteria, or resource links. Define which records are frozen, how corrections are issued, and how learners migrate or remain pinned. Use immutable content IDs and versioned assessment keys.
8. **Operations and deployment need a specific target.** “Local Windows deployment” supports development but cannot provide reliable cross-device sync, push, or reminders when the host is off. Define a local development profile and a separate public deployment profile. Document minimum hardware for n8n, MySQL, and optional Ollama; verify backup/restore for each persistent store.
9. **Public repository governance needs a publication check.** The document includes a named person and named business examples. Do not publish the supplied DOCX wholesale by default. Publish a sanitized plan, synthetic fixtures, and verified license/attribution material. Confirm ownership of original curriculum and code before applying the proposed MIT and CC BY 4.0 licenses.
10. **Assessment secrecy conflicts with a public content repository.** The plan calls for full assessment banks and protected answer keys. Anything committed to public Git history is visible. Choose open-book self-checks or keep scored question banks and keys in a separate private store before authoring them.

## Recommended Phase 0 exit gate

- Repository name, owner, visibility, initial branch, and license decisions recorded.
- Sanitized README, product brief, architecture decisions, scope/release priorities, curriculum map, project inventory, risk register, and contribution/security policy committed.
- One fully specified beginner learning slice (M01/P01) with objective, prerequisite, exercise, expected evidence, rubric, estimated time, and free fallback.
- A free-path matrix for n8n, Make, Zapier, AI options, including limits and last verified dates.
- P0 implementation acceptance criteria and a small set of architectural decision records agreed.
- No credentials, private learner data, real customer data, or unlicensed third-party materials included.

## Sources for time-sensitive checks

- Laravel starter kits: https://laravel.com/starter-kits
- Make pricing: https://www.make.com/pricing
- Zapier Free plan: https://help.zapier.com/hc/en-us/articles/32337438839565-What-s-included-in-Zapier-s-Free-plan
- Webhooks by Zapier: https://help.zapier.com/hc/en-us/articles/8496083355661-How-to-get-started-with-Webhooks-by-Zapier
- n8n documentation: https://docs.n8n.io/

