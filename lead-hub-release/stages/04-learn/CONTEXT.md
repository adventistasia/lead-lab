# Close the verified release run
Alson, an AI agent created by AgnoJF, helped define the final release handoff.

## Interface Contract

| Interface | Declaration |
|---|---|
| Inputs | Passed audit, build handoff, current run state, and handoff template |
| Transform | Summarize the published release and record the next action |
| Outputs | `what-now.md` and completed run state |
| Configured mode | Manifest-only |

## Inputs

| Source | Scope | Use |
|---|---|---|
| `{{RUN_PATH}}/stages/03-measure/audit-findings.md` | Decision and evidence | Confirm the verification gate |
| `{{RUN_PATH}}/stages/02-publish/build-handoff.md` and named records | Version, commit, results, and evidence links | Prepare the release summary |
| `{{RUN_PATH}}/run-manifest.md` and `{{RUN_PATH}}/run-state.md` | Run identity and final quality record | Update completion |
| [Handoff template](references/what-now-template.md) and [quality policy](../../_config/quality-policy.md) | Template and completion rule | Shape and verify the output |

## Input Gate

Require a `Passed` audit at the configured threshold for these current outputs, all applicable checks passing, and no unresolved blocker. Otherwise return to Measure or follow the recorded correction route.

## Transform

Summarize the exact release, tests, and smoke-test evidence. Point the user to the GitHub Release and identify the next action supported by the run. When the request ends at publication, record release verification as complete. If a separate rollout was requested, name its handoff action and owner only when confirmed.

## Outputs

| Output | Location | Format | Consumer |
|---|---|---|---|
| Final handoff | `{{RUN_PATH}}/stages/04-learn/what-now.md` | Markdown | Release approver |
| Run state | `{{RUN_PATH}}/run-state.md` | Markdown | Router and status requests |

## Verify

Match the version, commit, and digest to the passed audit. Confirm all evidence links refer to the same release. Mark `Complete` after writing and checking the handoff.
