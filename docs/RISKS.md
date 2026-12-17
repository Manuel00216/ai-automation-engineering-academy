# Risk register

| Priority | Risk | Evidence or trigger | Mitigation and owner |
| --- | --- | --- | --- |
| High | Beginner workload exceeds 90 sessions | 16 assessments, 10 required projects, five portfolio cases, and 90 activities within 180–270 stated hours | Curriculum owner pilots M01/P01, records actual time, reduces or reuses scope. |
| High | Self-paced grading promise is unclear | “Accepted” projects and five portfolio cases have no named reviewer or rubric threshold | Product owner defines automated/self-check/reviewed states and graduation calculation. |
| High | P09 depends on paid Zapier features | Webhooks and multi-step Classic Zaps are paid on current Free plan | Curriculum owner publishes a two-step recipe and manual/local handoff. |
| High | Missing course manuscripts block learning | Blueprint is a topic map, not completed lessons | Content owner completes one vertical slice before loader implementation. |
| High | Public assessment banks expose answer keys | Open course repository is proposed alongside protected quiz answers and scored graduation | Product/content owners choose open-book self-checks or keep scored item banks and keys in a private deployment store; document the boundary before Phase 1 publication. |
| Medium | Local host is unavailable to phone/push | Windows host can stop or lack reachable HTTPS | Engineering owner separates local and reachable deployment profiles. |
| Medium | Published changes alter grades or progress | Versioning contract lacks quiz/rubric correction behavior | Engineering/content owners define immutable version boundaries and migration policy. |
| Medium | Public data or third-party content is published improperly | Named business contexts and external resources appear in the source plan | Maintainer uses synthetic fixtures, sanitization review, link-only attribution, and license check. |
| Medium | AI hardware/access varies | Ollama may be impractical on some learner devices; cloud free limits vary | Provide mock fixtures and small local alternatives; make AI API optional. |

