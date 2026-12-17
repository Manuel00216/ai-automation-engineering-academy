# Assessment and completion policy

**Status:** proposed rules for Phase 1 decision. Do not implement or advertise certification from this draft before the rules and reviewer capacity are approved.

## Separate signals

- **Activity completion:** required activities completed divided by required activities assigned to the learner's pinned curriculum version. Optional work is excluded.
- **Project progress:** required projects accepted under a defined check route divided by ten. A submitted project is not automatically accepted.
- **Skill mastery:** criterion-based evidence from practical tasks, projects, and assessments; show what was self-checked versus independently reviewed.
- **Schedule position:** actual work against the learner's accepted plan; behind schedule does not mean low competency.
- **XP/streak:** engagement only. Neither changes grades or graduation.

## Proposed evidence states

| State | Meaning | Who/what may set it |
| --- | --- | --- |
| Draft | Learner is preparing evidence | Learner |
| Submitted | Evidence was received and awaits a check | Learner submission action |
| Self-checked | Learner attests rubric criteria and provides test artifacts | Learner; label visibly as self-check |
| Auto-validated | Deterministic fixtures/tests meet published criteria | Server-side validator with versioned test definition |
| Review requested | Optional human review is queued, if a reviewer service exists | Learner or admin policy |
| Accepted / needs revision | Criteria were checked and result recorded | Authorized reviewer, or an explicitly designated automated rule |

If human reviewers are unavailable, do not call self-checked evidence “reviewed.” A public portfolio may show the check type and limitations without disclosing private evidence.

## Public repository and answer keys

The blueprint proposes open course content and protected assessment keys. A key committed to a public repository, including Git history, is public even if the app later hides it. Phase 1 must choose a model: openly published practice questions with self-check answers, or a separate private bank for scored attempts. Do not place private keys in `content/` or any public fixture while this decision remains open.

## Scoring proposal to resolve

The blueprint weights knowledge quizzes 10%, guided practice 15%, independent challenges 25%, project implementation 35%, and testing/documentation 15%. Phase 1 must assign each rubric criterion to one category, define how missing and revised work scores, and specify whether the final score uses latest, best, or first passing attempt. Freeze the scoring definition with the curriculum version.

The blueprint proposes graduation after required activity completion, sixteen module assessments, ten accepted projects, five portfolio cases including P10, at least 80% final competency, and an unfamiliar challenge. These are not yet enforceable until acceptance authority and scoring are defined. A completion statement must distinguish educational completion from accreditation.

## Required tests

Test cross-user access, duplicate submissions, altered answer keys, repeated completion, rubric revision, optional activity exclusion, a failed assessment retry, and a learner pinned to an older curriculum version.
