# Open PR
Alson, an AI agent created by AgnoJF, helped define the handoff from opening a PR to monitoring it.


## Interface Contract

| Inputs | Transform | Outputs |
|---|---|---|
| Sources below | Open and route one pull request for review | Artifacts below |

| Input resolution | Value |
|---|---|
| Configured mode | Manifest-only |

## Inputs

| Source | Scope | Use |
|---|---|---|
| `{{RUN_PATH}}/run-manifest.md` | Confirmed inputs | Resolve repository and run |
| `references/input-schema.md` | Full file, relative to this stage | Validate inputs |
| `{{RUN_PATH}}/run-state.md` | Current PR identity, if recorded | Resume safely |
| `references/pr-review.feature` | Start the review | Required actions |

## Input Gate

Verify the repository, checkout, source branch, `staging` target, reviewer, and write access. If a recorded PR targets another branch, record the blocker for the user. Verify the intended diff and protect unrelated local work. Record a blocker and resume condition in `{{RUN_PATH}}/run-state.md` if a required source or permission is missing.

## Process

Check for an existing open PR matching the repository and branch pair before creating one. On recovery, reconcile with the recorded PR or a verified matching PR. If more than one candidate matches or its scope differs, stop for clarification. Push the intended source head if needed, create the PR with a title and summary grounded in the diff, assign it to the reviewer, and request their review. Checkpoint the PR link and each confirmed action so retries can verify remote state before repeating mutations. If the host cannot perform a required action, record the specific limitation.

## Outputs

| Artifact | Format | Consumer |
|---|---|---|
| `{{RUN_PATH}}/stages/01-open-pr/pull-request.md` | Markdown with host links | Monitor Review and Finish Review |
| `{{RUN_PATH}}/run-state.md` | Markdown | Router and resume |

## Verify

Confirm the PR URL, source branch, `staging` target, reviewer assignment, and review request in host state or action responses. Record Monitor Review as the next stage with the run still `Running`. Share the PR link as a progress update and perform the first host check in the same turn.
