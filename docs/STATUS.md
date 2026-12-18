# Project status and change history

Last updated: 18 December 2026. This is the only progress record. A document marked “drafted” is not a completed learner or software outcome.

## Current state

**Phase 2 (Laravel foundation) is in progress; its gate is not met.** The application runs locally with accounts and a basic layout. It has no curriculum tables, lessons, or study plan yet. The M01/P01 pilot is internally checked and its first n8n segment ran locally, but has not been learner-tested. Phase 1 has 60 first-slice acceptance examples (55 reviewed by the maintainer; five added and one changed since), eighteen accepted first-slice decisions (ADR-012 to ADR-029), and accepted UX flows, server actions, and database design. No full course or graduation assessment exists.

| Work | State | Evidence or blocker |
| --- | --- | --- |
| Public repo, MIT/CC BY split, centralized documentation | Done | Root README/policies and the canonical `docs/` documents (seven, plus `UX.md`, `BACKEND.md`, and `DATA-MODEL.md` added in Phase 1) |
| Blueprint review and risk analysis | Done | Active findings in [DECISIONS.md](DECISIONS.md) |
| M01/P01 pilot content | Internal draft check passed; learner review later | [Seven lessons](../content/pilot/M01.md), [project brief](../content/pilot/P01.md), [starter workflow](../content/pilot/workflows/P01-M01-segment.json), synthetic fixtures and expected outcomes |
| M01 content the screens need | Partly done | Fallback lines added to six sessions; self-check explanations, access labels, split-out checklist items, and section fields are still needed ([list](UX.md#content-these-screens-need)) |
| Beginner time trial | Scheduled after Phase 4 slice | Requires a usable interactive learning flow and observed completion times |
| Assessment acceptance and public answer-key rules | Decided for first slice | Open-book formative checks; distinct self-check, automated validation, and human-review authority in [DECISIONS.md](DECISIONS.md). Full graduation formula remains unverified. |
| P08/P09 exact no-cost recipes | Open for Phase 5 batch | Provider limits are recorded in [RESOURCES.md](RESOURCES.md); connectors and usage budgets unproven |
| Curriculum correction/version contract | Decided for first slice | Enrollment pin and immutable published scoring content in [DECISIONS.md](DECISIONS.md); exact ERD is Phase 1 work |
| Local/reachable deployment profiles | Local pilot defined; hosted profile later | Official local n8n route and Node support in [ARCHITECTURE.md](ARCHITECTURE.md); machine minimum needs Phase 4 measurement, reachable HTTPS deployment is later work |
| Phase 1 first-slice acceptance examples | Reviewed by the maintainer except six added or changed by ADR-025 to ADR-028; not implemented or tested | [60 examples](QUALITY.md#first-slice-acceptance-examples-phase-1-draft) and the decisions in [DECISIONS.md](DECISIONS.md) (ADR-012 to ADR-029) |
| Phase 1 UX flows and responsive states | Accepted by the maintainer with three additions (ADR-027), from a summary rather than a screen-by-screen walk-through; six UX questions decided (ADR-017 to ADR-022, with UQ-2 changed by ADR-025 and ADR-026) | [UX.md](UX.md): 20 screens, 10 flows, responsive and accessibility requirements; text wireframes only, no visual design, nothing built or learner-tested. `scripts/verify_phase0.py` checks that it accounts for all 60 acceptance examples and that its IDs are consistent; that is a consistency check, not a design review |
| Phase 1 backend actions/authorization, ERD | Accepted by the maintainer (ADR-029) | [BACKEND.md](BACKEND.md) and [DATA-MODEL.md](DATA-MODEL.md); only the accounts part is built |
| Phase 2 application: accounts, permissions, layout | Built and tested locally | Register, sign in and out, change name and password, the admin ability, `user:make-admin`, `user:reset-password`, header and navigation, error pages; 19 tests ([evidence](#phase-2-evidence-first-part)) |
| Phase 2 content, enrollment, and evidence tables | Not started | The other tables in [DATA-MODEL.md](DATA-MODEL.md), their ownership tests, seed fixtures, and `user:delete` (ADR-028) |

## Next task

Finish Phase 2: the first-slice migrations from [DATA-MODEL.md](DATA-MODEL.md), policies and ownership tests for them, seed fixtures, and `user:delete`. The start page is a placeholder until the program catalog (SC-G1) in Phase 3. Write the five self-check explanations before Phase 4. A learner trial follows the usable slice in Phase 4.

## Phase 2 evidence (first part)

| Check | Environment and procedure | Actual result |
| --- | --- | --- |
| Tests | Ubuntu 26.04 on WSL 2, PHP 8.5.4, MySQL 8.4.13; `php artisan test` | 19 passed, 66 assertions. They cover AC-A6 to AC-A8, the sign-in return in AC-A2, the admin ability for AC-A4 (no admin screens yet), and the console commands |
| Fresh copy | The project files without `vendor`, `node_modules`, or `.env`, copied to a new folder; `composer run setup`, then `php artisan test` | Setup succeeded and the same 19 tests passed. It reused the installed tools and database user, so the Ubuntu install steps were not repeated |
| Browser | Local app: register, Home, Profile, change name, account menu, sign out, then open Home again; a 375 px wide phone layout | All worked; `/home` asked for sign-in after sign out. A wrapped "Sign in" button found on the phone layout was fixed and re-checked. The password form was not submitted in the browser; tests cover it |
| Code style and packages | `./vendor/bin/pint --test`, `composer audit`, `npm install` | Style passed; no known vulnerabilities reported |

Run by the project authoring agent on 18 December 2026 with synthetic accounts. Accessibility was not audited, and no one else has tried the app. The repository has no continuous integration.

## Phase 0 gate evidence

| Check | Environment and procedure | Actual result |
| --- | --- | --- |
| Fixture oracle | `python scripts/verify_phase0.py` over seven public CSV rows | 7/7 expected full-P01 decisions matched; this is a reference check, not an n8n V1 implementation |
| M01 runnable segment | Local Windows, Node 24.14.1, n8n 2.50.15; imported three isolated copies of the [starter workflow](../content/pilot/workflows/P01-M01-segment.json) with C01/C03/C04 values and ran `n8n execute --id` on each; independently checked terminal node JSON | C01 `ready_for_next_check`; C03 `needs_correction/missing_sku`; C04 `needs_correction/invalid_price`; 3/3 passed |
| Documentation | `python scripts/verify_phase0.py` and `git diff --check` | Fourteen Markdown files checked; no broken relative links or whitespace errors |
| Independent re-run of the M01 segment | Linux, Node 24.24.0 (checksum-verified tarball), n8n 2.50.15 installed from npm into a throwaway folder; three isolated copies of the starter workflow with C01/C03/C04 values, `n8n import:workflow` then `n8n execute --id`; terminal node read from the execution JSON | Same 3/3 outcomes as the Windows run: C01 `ready_for_next_check`; C03 `needs_correction/missing_sku`; C04 `needs_correction/invalid_price` |
| Node support and links | `npm view n8n engines`; a real n8n command on Node 22.23.5; HTTP status of the seven `docs.n8n.io` links in the repo | n8n 2.50.15 requires Node >=24.0.0 and exits on Node 22, although the live npm guide still says 20.19–24.x. Guidance corrected in ARCHITECTURE.md and M01-S05. All seven links returned 200; page content was not compared with the lessons |
| SKU trim fix | Linux, Node 24.24.0, n8n 2.50.15; six isolated copies of the changed starter run with `n8n execute --id`: C01, C03, C04 plus three edge rows (`"   "`, tab+newline, `"  SKU-100  "`); the same spaces-only row was also run against the pre-fix workflow | Changed starter 6/6 as expected: C01 ready; C03 and C04 as before; spaces-only and tab/newline `needs_correction/missing_sku`; padded valid SKU ready. Pre-fix workflow passed the spaces-only row as `ready_for_next_check`. `scripts/verify_phase0.py` now statically checks that the starter trims `sku`; that check does not run n8n and fails on the pre-fix JSON |

Checks were run by the project authoring agent on 18 December 2026. The n8n test data, installation, and generated execution logs stay outside the public repository. The starter workflow contains synthetic fields only. Its M01 branch test does not cover the later name, quantity, duplicate, MySQL, listing-draft, or approval behavior. No beginner has yet completed the lessons; actual session times and hardware suitability are unmeasured.

## Change history

| Date | Change | Result |
| --- | --- | --- |
| 2026-12-18 | Created the public planning repository and approved MIT/CC BY 4.0 split | Phase 0 baseline visible |
| 2026-12-18 | Audited the blueprint and documented scope, stack, projects, risks, phases, and tests | Plan reviewable; gates still open |
| 2026-12-18 | Consolidated duplicate Markdown files into seven canonical project documents | One status, plan, curriculum, architecture, quality, resource, and decision source |
| 2026-12-18 | Approved sequential vertical-slice procedure and drafted M01/P01 Phase 0 pilot | Plan revised; content and fixture review pending |
| 2026-12-18 | Chose public open-book checks, distinct evidence authority, and immutable published scoring versions | First-slice policy recorded; final graduation formula awaits complete validated rubrics |
| 2026-12-18 | Ran the M01 n8n SKU/price segment against C01/C03/C04 and checked fixtures/docs | 3/3 live branch cases passed; Phase 0 planning gate closed; Phase 1 design is next |
| 2026-12-18 | Re-ran the segment independently, found the Node 24 requirement, fixed a fixture-row count in M01-S04 | 3/3 reproduced; setup guidance now says Node 24+. Known gap, not yet fixed: the starter workflow does not trim spaces, so a whitespace-only SKU passes as `ready_for_next_check` (no fixture covers it; checked by graph walk, not in n8n). Resolve in M02 or add a fixture row. |
| 2026-12-18 | Made the starter workflow trim `sku` before the empty check; matched M01-S06 and the P01 starter note | Gap above closed for the SKU field and verified in n8n (see “SKU trim fix”). The public fixture is unchanged at seven rows, so the whitespace cases are not in `products.csv`; trimming `product_name` and storing trimmed values remain M02 work |
| 2026-12-18 | Drafted Phase 1 first-slice acceptance examples in QUALITY.md: 46 examples, traceability to PLAN behaviors, M01 sessions and the P01 rubric, and five open questions | Proposed and unreviewed; nothing is implemented or tested. Open questions recorded in DECISIONS.md. `scripts/verify_phase0.py` now checks that example IDs are unique and every cited ID is defined |
| 2026-12-18 | Accepted the recommended defaults for the five first-slice questions: validator checks reported results with no upload (ADR-012); project measure counts validated items in the pinned version (ADR-013); M01 self-check is self-checked, unscored (ADR-014); one activity per session (ADR-015); prerequisites are soft (ADR-016) | Recorded in DECISIONS.md and QUALITY.md. The examples still need review, and the Phase 1 ERD, UX flows, and backend actions must follow these decisions |
| 2026-12-18 | Drafted first-slice UX flows and responsive states in the new [UX.md](UX.md): guest, learner, and admin flows, 20 screens, vocabulary contract, shell and responsive rules, accessibility requirements, content gaps in the M01 draft, and six open questions. Records the maintainer's instruction that Duolingo is a reference for the interface and that we build our own version: the guided-path idea is adopted; lives, currency, leaderboards, paid streak recovery, pressure messages, and its branding and assets are not. Also corrected QUALITY.md, which sent the full accessibility review to "Phase 8" although PLAN makes Phase 7 the release QA phase | Proposed and unreviewed; nothing is built. `scripts/verify_phase0.py` now checks UX.md covers all 46 examples and has consistent screen, flow, and question IDs. UX.md also flags that AC-M2's Then clause needs clarifying under the proposed schedule rule (UQ-2) |
| 2026-12-18 | Saved the earlier Laravel sub-stack discussion in ARCHITECTURE.md as "Laravel candidates for Phase 2 (not accepted)" after re-checking the versions and dependency constraints on Packagist | Candidates only; no ADR, nothing installed. Pinning and the open "not verified" items belong to Phase 2 |
| 2026-12-18 | Accepted the recommended defaults for the six UX questions: session completion needs a checklist and review answer (ADR-017); weekday study schedule with no rescheduling (ADR-018); no email verification or self-service reset in the local pilot (ADR-019); guests see summaries only (ADR-020); self-attested P01 criteria do not gate the validated item (ADR-021); optional unscored self-marks (ADR-022) | Recorded in DECISIONS.md and UX.md; AC-M2 reworded to match ADR-018. Screens, flows, and examples still need review; the ERD and backend actions must follow these decisions |
| 2026-12-18 | Reviewed the first-slice acceptance examples with the maintainer in eight groups: 21 changed and 9 added (55 in total); chose one app time zone (ADR-023) and that a passed project segment stays counted (ADR-024); added fallback lines to M01-S01 to S04, S06, and S07 | Examples reviewed; nothing is implemented or tested. Self-check explanations and access labels are still unwritten, and the UX flows are still unreviewed |
| 2026-12-18 | Allowed learners to change their start date and study days (ADR-025) and changed when the schedule reads ahead (ADR-026): added AC-M8 and AC-M9, changed AC-M6, updated PLAN and UX | Recorded in the documents; nothing is implemented or tested. The three examples have not been reviewed |
| 2026-12-18 | Maintainer accepted the screens with a visitor header, sign out, and Profile contents (ADR-027) and chose command-based account removal (ADR-028); added AC-A7 to AC-A9; drafted [BACKEND.md](BACKEND.md) and [DATA-MODEL.md](DATA-MODEL.md) | Design proposed; no code, migrations, or tests |
| 2026-12-18 | Maintainer accepted the server and database design (ADR-029), closing the Phase 1 gate | Accepted as a whole after a summary; the five added and one changed acceptance examples and the two design documents were not walked through one by one. Phase 2 is next |
| 2026-12-18 | Maintainer chose the TALL stack with PHP 8.4, MySQL 8.4, Fortify, and Pest (ADR-030) | Recorded; nothing is installed |
| 2026-12-18 | Moved development to Ubuntu on WSL 2 with PHP 8.5 (ADR-031), created the Laravel application, and built accounts, the admin ability, two console commands, and the responsive layout. `scripts/verify_phase0.py` now skips installed packages when it checks links | 19 tests pass locally and on a fresh copy. Phase 2 continues with the remaining tables |

Update this file with the deliverable, evidence link or test result, remaining blocker, and next gate whenever verified work changes state. Record accepted choices in [DECISIONS.md](DECISIONS.md), not here.
