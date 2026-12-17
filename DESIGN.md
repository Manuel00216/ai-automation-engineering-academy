# Experience and interface specification

**Status:** design direction for Phase 1, not approved mockups or implemented screens. Build a distinct engineering-themed interface; do not copy Duolingo branding, characters, assets, or proprietary layouts.

## Information architecture

Learner navigation: Home, Learn, Projects, Skills, Resources, Portfolio, Profile. Home contains the current task, dashboard, and personal schedule. Learn contains courses, modules, lessons, and the interactive path. Skills contains assessments and competency evidence. Admin content tools are separate from the learner navigation.

| View | Desktop | Mobile |
| --- | --- | --- |
| Home | Sidebar, main learning path, right progress/goal panel | Top summary, vertical path, touch-friendly task cards, bottom navigation |
| Lesson | Readable central lesson with resource, practice, tests, evidence and reflection | Short concepts, review, videos and quizzes; deeper workflow building may use desktop |
| Project Lab | Space for brief, requirements, architecture, implementation, tests and evidence | Read/review tasks and evidence status with clear desktop handoff where needed |
| Skills/portfolio | Distinct learning, project, mastery and schedule measures; selected public artifacts | Same information in a single-column hierarchy |

## Behavior rules

- Show objective and expected output before an exercise. Give learners access to previously completed and reference lessons even after a missed goal.
- The path may recommend prerequisites; it must not hide essential resources because of a streak.
- Show accepted planned date, actual completion date, and reschedule history separately. Rescheduling requires learner acceptance or a previously enabled flexible mode.
- Label self-assessed, automatically checked, and human-reviewed evidence distinctly. Show uncertainty and limitations in AI exercises.
- Use private progress by default. No public leaderboard, virtual currency, limited lives, paid recovery, or pressure messaging.
- Keep install, push, offline reading, and external AI optional. An unavailable optional service must have a clear fallback.

## Accessibility and responsive acceptance

Keyboard navigation, visible focus, readable typography, sufficient contrast, descriptive labels, semantic headings, and usable error text are required. The visual path must also have a linear list/text alternative. Test narrow phone and desktop viewports with real lesson and project content; do not approve a screen based only on empty placeholders. Use accessible controls for progress charts and never rely on color alone.

Phase 1 must deliver screen inventory, content hierarchy, navigation map, responsive wireframes, and acceptance examples. Visual palette, spacing, icon set, and exact breakpoints remain to be chosen and documented before implementation.
