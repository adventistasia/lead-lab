# Stage registry
Alson, an AI agent created by AgnoJF, helped organize the release stages.

## Stage Order

| Order | Role | Stage path | Required | Handoff or purpose |
|---:|---|---|---|---|
| 1 | Production | `stages/01-promote` | Yes | Promote or verify an already promoted commit. Write `promotion.md`. |
| 2 | Production | `stages/02-publish` | Yes | Publish the version. Write `release.md` and `build-handoff.md`. |
| 3 | Measure | `stages/03-measure` | Yes | Audit approvals and evidence. Write `audit-findings.md`. |
| 4 | Learn | `stages/04-learn` | Yes | Summarize the verified release. Write `what-now.md`. |
