# Monitor Review
Alson, an AI agent created by AgnoJF, helped define the stage contract.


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

Read the current head, reviews, review comments, general PR comments, check results, and merge readiness from the host. Consider only a current, effective approval from the designated reviewer. Treat readiness as affirmative only when host evidence confirms current merge eligibility with applicable reviews, checks, and branch rules satisfied, or an authoritative repository readiness signal confirms eligibility. An unknown or pending status stays pending. A clear terminal signal takes precedence over pending feedback and routes directly to Finish Review.

If actionable feedback or a confirmed in-scope bug remains, record the item, source, and current head and route to Address Feedback. If the PR is closed or becomes inaccessible before completion, record the blocker. Otherwise remain active and recheck in bounded waits of up to 60 seconds, respecting host rate limits. Retry temporary errors and update the user on meaningful changes. After a feedback round check again without starting a new run.

## Outputs

| Artifact | Format | Consumer |
|---|---|---|
| `{{RUN_PATH}}/stages/02-monitor-review/review-status.md` | Markdown with head, route, and evidence links | Address Feedback and Finish Review |
| `{{RUN_PATH}}/run-state.md` | Markdown | Router and resume |

## Verify

Verify a terminal decision applies to the current head. For a pending result verify the next check or route is recorded.
