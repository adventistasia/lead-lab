# PR review stage registry
Alson, an AI agent created by AgnoJF, helped register the review and quality stages.


## Stage Order

| Order | Role | Stage path | Required | Handoff or purpose |
|---|---|---|---|---|
| 1 | Production | `stages/01-open-pr` | Yes | Open PR |
| 2 | Production | `stages/02-monitor-review` | Yes | Monitor Review |
| 3 | Production | `stages/03-address-feedback` | Yes | Address Feedback |
| 4 | Production | `stages/04-finish-review` | Yes | Finish Review |
| 5 | Measure | `stages/05-measure` | Yes | Measure |
| 6 | Learn | `stages/06-learn` | Yes | Learn |

Monitor Review and Address Feedback repeat while the review is pending. Address Feedback runs only when there is work to address. Follow the router for the next stage.
