# Monitor Review
Alson, an AI agent created by AgnoJF, helped define continuous polling and the conditions for a merge.


## Interface Contract

| Inputs | Transform | Outputs |
|---|---|---|
| Sources below | Classify the latest PR state and route the review loop | Artifacts below |

| Input resolution | Value |
|---|---|
| Configured mode | Manifest-only |

## Inputs

| Source | Scope | Use |
|---|---|---|
| `{{RUN_PATH}}/run-manifest.md` | Confirmed inputs | Resolve repository and run |
| `references/input-schema.md` | Full file, relative to this stage | Validate inputs |
| `{{RUN_PATH}}/stages/01-open-pr/pull-request.md` | PR identity and reviewer | Find the live PR |
| `{{RUN_PATH}}/run-state.md` | Review cursor and verified actions | Resume without duplication |
| `{{RUN_PATH}}/stages/03-address-feedback/review-rounds.md` | Handled feedback IDs when present | Find new feedback |

## Input Gate

Verify the host PR matches the recorded identity. Check the current source head and reviewer identity. Record a blocker and resume condition in `{{RUN_PATH}}/run-state.md` if a required source or permission is missing.

## Process

Check immediately after Open PR and on every return to this stage. Read the PR state, base, current head, reviews, review threads, general comments, required checks, and merge eligibility from GitHub. If the base has changed from `staging`, record the blocker and the action needed.

Route to Finish Review when all three conditions apply to the same current head.

- The designated reviewer has an effective approval for that revision.
- All review concerns are resolved and any confirmed in-scope bugs have been addressed.
- GitHub allows the merge under the current checks and branch rules.

If actionable feedback or a confirmed in-scope bug remains, record the item, source, and head and route to Address Feedback, even if approval is present. If a concern or GitHub requirement needs outside action, record the blocker and who can resolve it. If the PR is already merged, route to Finish Review to reconcile the merge against the recorded evidence. Record a blocker if it was closed without merging or access requires outside action.

When approval, resolution, or GitHub eligibility is pending or unknown, keep the run `Running`. Record the next check, wait up to 60 seconds at a time, and check again in the same turn. Honor host rate limits and retry temporary errors. Send progress updates on meaningful changes. Check again after each feedback round using the same PR and run.

## Outputs

| Artifact | Format | Consumer |
|---|---|---|
| `{{RUN_PATH}}/stages/02-monitor-review/review-status.md` | Markdown with head, route, and evidence links | Address Feedback and Finish Review |
| `{{RUN_PATH}}/run-state.md` | Markdown | Router and resume |

## Verify

Before routing for a merge, verify that all three conditions apply to the recorded head and record the evidence and observation time. For a pending result, verify the next check or route is recorded and carry it out.
