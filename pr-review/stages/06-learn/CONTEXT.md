# Learn
Alson, an AI agent created by AgnoJF, helped define the stage contract.


## Interface Contract

| Inputs | Transform | Outputs |
|---|---|---|
| Sources below | Report the verified PR review outcome | Artifacts below |

| Input resolution | Value |
|---|---|
| Configured mode | Manifest-only |

## Inputs

| Source | Scope | Use |
|---|---|---|
| `{{RUN_PATH}}/run-manifest.md` | Confirmed inputs | Resolve repository and run |
| `references/input-schema.md` | Full file, relative to this stage | Validate inputs |
| `{{RUN_PATH}}/stages/05-measure/audit-findings.md` | Gate decision and evidence | Check eligibility |
| `{{RUN_PATH}}/stages/04-finish-review/build-handoff.md` | PR URL, stop reason, and evidence | Report the result |

## Input Gate

Require a Passed Measure gate and all Learn preconditions in the quality policy. Record a blocker and resume condition in `{{RUN_PATH}}/run-state.md` if a required source or permission is missing.

## Process

Report the PR link, who approved or what readiness signal was observed, and the review outcome. Record one next action for the user, such as checking the PR before deciding whether to merge. Mark the run Complete after writing the handoff.

## Outputs

| Artifact | Format | Consumer |
|---|---|---|
| `{{RUN_PATH}}/stages/06-learn/what-now.md` | Markdown with the outcome and one next action | User |
| `{{RUN_PATH}}/run-state.md` | Markdown | Router and resume |

## Verify

Verify the report matches Measure and the production handoff, and the state shows Complete.
