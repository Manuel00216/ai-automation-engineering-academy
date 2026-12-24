# Resource registry and free-access policy

**Status:** seed registry. Phase 1 must map a specific verified source to each lesson, add exact URLs/sections, language, estimated duration, license notes, access class, last-verified date, and fallback. A resource's presence here does not mean its content may be copied or rehosted.

| Provider/resource | Intended modules | Access and verification action |
| --- | --- | --- |
| [n8n documentation](https://docs.n8n.io/) and n8n Academy | M01–M08 | Official setup/nodes/AI guidance; verify the exact lesson section and local installation path. |
| [n8n local npm setup](https://docs.n8n.io/deploy/host-n8n/install-options/install-with-npm.md), [Docker Compose setup](https://docs.n8n.io/deploy/host-n8n/install-options/install-using-docker-compose.md) | M01 | Two self-hosting paths; check current version support before a learner installs. No public tunnel required. |
| [MySQL reference manual](https://dev.mysql.com/doc/) | M02 and app database | Official SQL reference; pair with beginner-friendly original explanation. |
| [Postman learning center](https://learning.postman.com/) | M02 | API test reference; a cURL alternative avoids requiring an account. |
| [Microsoft Generative AI for Beginners](https://github.com/microsoft/generative-ai-for-beginners) | M04–M05 | Concept reference; select specific lessons and verify license/access. |
| [Ollama documentation](https://docs.ollama.com/) | M04, M06–M07 | Optional local AI; provide mock responses when hardware is insufficient. |
| [Microsoft AI Agents for Beginners](https://github.com/microsoft/ai-agents-for-beginners) | M06–M07 | Agent/tool concepts; exact sections still to map. |
| [Hugging Face Agents Course](https://huggingface.co/learn/agents-course/) | M06–M07 | Selected exercises; check account/hardware expectations. |
| [Model Context Protocol docs](https://modelcontextprotocol.io/docs/getting-started/intro) | M07 | Permission and tool concepts; exact lesson references pending. |
| [Make Academy](https://academy.make.com/) and [Make pricing](https://www.make.com/pricing) | M09–M12 | Verify connectors and budget credits before P08 becomes mandatory. |
| [Zapier learning](https://zapier.com/learn/) and [Free plan](https://help.zapier.com/hc/en-us/articles/32337438839565-What-s-included-in-Zapier-s-Free-plan) | M13–M15 | Keep mandatory P09 within current free steps/tasks; webhooks are not assumed free. |
| [Git documentation](https://git-scm.com/doc) | M16 | Portfolio/version-control practice. |

Other blueprint suggestions, including specific videos, CS50 Python, LangGraph, Gemini, and provider AI-agent courses, are candidates until exact lessons, access, and licensing are checked. Mandatory exercises must work without a card, paid trial, paid certification, or paid AI API.

## Module 1 extra help (optional)

Approved by the maintainer on 24 December 2026 (ADR-035). These are linked only, never copied, and no session needs them. On 24 December 2026 all eight opened without an account or payment. The three articles were read; the videos were checked by title, description, owner and length, not watched. The n8n screen in an older video may differ from the version installed today.

| Session | Title and link | By | Type and length | Good to know |
| --- | --- | --- | --- | --- |
| S01 | [Introduction to Automation](https://www.youtube.com/watch?v=4BVTkqbn_tY) | n8n | Video, 12 min | Official n8n course |
| S01 | [How to Create a Simple Process Map](https://www.youtube.com/watch?v=nRqrXl3SzIA) | Adriana Girdler | Video, 11 min | The topic does not age |
| S02 | [Problem Statements](https://www.nngroup.com/articles/problem-statements/) | Nielsen Norman Group | Article, about 8 min | Written for designers; the method fits any request |
| S03 | [How does n8n handle data?](https://www.youtube.com/watch?v=2YfWuNziPE4) | n8n | Video, 15 min | Official n8n course |
| S04 | [Deterministic AI: what it is and when to use it](https://zapier.com/blog/deterministic-ai/) | Zapier | Article, about 15 min | Also promotes Zapier products |
| S05 | [Build Your First Workflow](https://www.youtube.com/watch?v=4cQWJViybAQ) | n8n | Video, 14 min | It connects Slack; the lesson does not need Slack |
| S06 | [The If Node Explained](https://www.youtube.com/watch?v=ONw785bLUxA) | Tommy Eberle | Video, 14 min | Not made by n8n |
| S07 | [Negative testing](https://www.browserstack.com/guide/negative-testing) | BrowserStack | Article, about 11 min | Some difficult words; no good short video was found |

## No-cost route and current limits

Checked 18 December 2026. Provider plans and feature access may change; verify again when each lesson is published. For each mandatory exercise, record the exact connector, number of steps, estimated credits/tasks, test data, and fallback. A free plan's existence does not prove that a specific exercise works without payment.

| Tool | Mandatory route | Limit or fallback |
| --- | --- | --- |
| n8n | Local self-hosted practice with synthetic data | Keep private; publish setup and restore instructions before M01 is released. [Official docs](https://docs.n8n.io/) |
| AI model | Mock responses/fixtures first; local Ollama where hardware permits | Gemini remains optional. Smaller local models and deterministic fixtures must cover weak hardware. [Ollama docs](https://docs.ollama.com/) |
| Make | Free scenarios for P08 using a small synthetic CRM fixture | Free lists 1,000 credits/month, routers and filters, and a 15-minute minimum interval. Budget module runs before publishing. [Make pricing](https://www.make.com/pricing) |
| Zapier | Two-step Classic Zap for P09 intake/notification | Free lists 100 tasks/month and one trigger plus one action. Webhooks by Zapier is paid, so use a sanitized CSV/manual fixture for a separate local FAQ exercise. [Free plan](https://help.zapier.com/hc/en-us/articles/32337438839565-What-s-included-in-Zapier-s-Free-plan), [webhook eligibility](https://help.zapier.com/hc/en-us/articles/8496083355661-How-to-get-started-with-Webhooks-by-Zapier) |
| Laravel LMS | Local development with pinned supported PHP/MySQL versions | Define a separate reachable deployment profile for cross-device features. [Starter kits](https://laravel.com/starter-kits) |

## Attribution and rights

Original curriculum text and project instructions in this repository use [CC BY 4.0](../CONTENT_LICENSE.md); original code uses [MIT](../LICENSE). Linked provider courses, docs, videos, trademarks, software, and workflows remain under their owners' terms. Do not copy or rehost external lessons just because they are free. n8n is source-available under its own license; Make and Zapier are external services. No provider endorsement is implied.

Before adding a third-party asset, record its source URL, author/provider, license, required attribution, and approved use here or beside the asset. Design inspiration from gamified learning paths, coding challenges, technical roadmaps, and GitHub portfolios calls for original interface and artwork.
