# No-cost learning path

Checked 18 December 2026. Provider plans and feature access may change; verify again when each lesson is published.

| Tool | Mandatory route | Limit or fallback |
| --- | --- | --- |
| n8n | Local self-hosted practice with synthetic data | Keep the instance private. Provide setup and restore instructions before M01 is released. [Official docs](https://docs.n8n.io/) |
| AI model | Mock responses/fixtures first; local Ollama where hardware permits | Gemini is optional and never required for grading. Smaller local models and deterministic fixtures must cover weak hardware. [Ollama docs](https://docs.ollama.com/) |
| Make | Free scenarios for P08, using a small synthetic CRM fixture | Current Free plan lists 1,000 credits per month, routers and filters, and a 15-minute minimum interval. Budget actual module runs before publishing. [Make pricing](https://www.make.com/pricing) |
| Zapier | A free two-step Classic Zap for intake/notification in P09 | Current Free plan lists 100 tasks/month and one trigger plus one action for Classic Zaps. Webhooks by Zapier is paid, so no mandatory live Zapier-to-local-n8n handoff. Use a sanitized CSV/manual fixture for the separate local FAQ exercise. [Free plan](https://help.zapier.com/hc/en-us/articles/32337438839565-What-s-included-in-Zapier-s-Free-plan), [webhook eligibility](https://help.zapier.com/hc/en-us/articles/8496083355661-How-to-get-started-with-Webhooks-by-Zapier) |
| Laravel LMS | Local development on supported PHP/MySQL versions | Pin versions at implementation and document a reachable deployment separately. [Starter kits](https://laravel.com/starter-kits) |

For each lesson, record the exact app connectors, plan assumptions, estimated credit/task use, test data, and fallback. The existence of a free plan alone does not prove that a specific project works without payment.

