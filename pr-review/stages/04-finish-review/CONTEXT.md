# Finish Review
Alson, an AI agent created by AgnoJF, helped define how to merge the approved revision and verify the result.


## Interface Contract

| Inputs | Transform | Outputs |
|---|---|---|
| Sources below | Merge the approved revision into `staging` and record GitHub confirmation | Artifacts below |

| Input resolution | Value |
|---|---|
| Configured mode | Manifest-only |

## Inputs

| Source | Scope | Use |
|---|---|---|
| `{{RUN_PATH}}/run-manifest.md` | Confirmed inputs | Resolve repository and run |
| `references/input-schema.md` | Full file, relative to this stage | Validate inputs |
| `{{RUN_PATH}}/stages/01-open-pr/pull-request.md` | PR URL and initial reviewer actions | Trace the run |
| `{{RUN_PATH}}/stages/02-monitor-review/review-status.md` | Merge conditions or observed merge, head, links, and time | Verify readiness or reconcile the merge |
| `{{RUN_PATH}}/run-state.md` | Last merge attempt and its evidence when present | Recover an interrupted merge |
| `{{RUN_PATH}}/stages/03-address-feedback/review-rounds.md` | Review rounds if present | Link work performed |

## Input Gate

Verify the PR identity, `staging` target, and merge authorization. Recheck all three merge conditions from Monitor Review against GitHub before issuing a merge. If readiness changed, return to Monitor Review. If the PR is already merged, reconcile the live result with the recorded approved head and merge evidence. Record a blocker if required evidence, access, authority, or another outside action is needed.

## Process

Record the approved head and merge conditions in the run state before attempting the merge. Use a GitHub merge action that requires the expected head so it cannot merge a newer revision. Follow branch protection and repository merge rules.

After any attempt, verify the live PR state. If the merge is pending, failed for a recoverable reason, or the response was inconclusive, return to Monitor Review to recheck the PR and every merge condition before retrying. Use the monitoring wait between retries for temporary errors. Record the specific blocker when outside action is required.

Once GitHub confirms the approved revision merged into `staging`, write the PR URL, approved head, base branch, and GitHub merge evidence in the handoff. List the exact paths to the opening record, review status, and any review rounds for Measure. Record when there were zero rounds.

## Outputs

| Artifact | Format | Consumer |
|---|---|---|
| `{{RUN_PATH}}/stages/04-finish-review/build-handoff.md` | Markdown with terminal result and exact artifact paths | Measure and Learn |
| `{{RUN_PATH}}/run-state.md` | Markdown | Router and resume |

## Verify

Verify GitHub marks the PR merged into `staging` and the evidence matches the approved PR head. Verify the handoff links the merge evidence and each produced review artifact.
