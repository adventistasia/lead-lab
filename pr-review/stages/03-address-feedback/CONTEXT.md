# Address Feedback
Alson, an AI agent created by AgnoJF, helped define feedback handling and the return to monitoring.


## Interface Contract

| Inputs | Transform | Outputs |
|---|---|---|
| Sources below | Resolve and report one batch of review feedback | Artifacts below |

| Input resolution | Value |
|---|---|
| Configured mode | Manifest-only |

## Inputs

| Source | Scope | Use |
|---|---|---|
| `{{RUN_PATH}}/run-manifest.md` | Confirmed inputs | Resolve repository and run |
| `references/input-schema.md` | Full file, relative to this stage | Validate inputs |
| `{{RUN_PATH}}/stages/01-open-pr/pull-request.md` | PR identity and reviewer | Target updates |
| `{{RUN_PATH}}/stages/02-monitor-review/review-status.md` | Pending items and observed head | Scope fixes |
| `{{RUN_PATH}}/run-state.md` | Current round and verified actions | Recover partial work |

## Input Gate

Verify the pending feedback, current head, worktree, and authority. Refresh the PR state and feedback using Monitor Review before remote actions. If GitHub has already merged the PR, return to Finish Review for reconciliation. If the head changed, refresh the feedback and reconcile local changes before proceeding. Record a blocker and resume condition in `{{RUN_PATH}}/run-state.md` if a required source or permission is missing.

## Process

Group actionable feedback by source link. Address each concern in code or in a reply supported by evidence. Fix in-scope bugs, run the affected repository checks, and push verified code changes to the PR source branch using a normal push. If verification fails or the push is rejected, keep the evidence and resolve it within scope or record the blocker.

Reply in the corresponding PR threads and summarize any additional bug fixes on the PR. Include what changed, test results, and any reply that explains a decision. Request a fresh review from the designated reviewer after the replies. Record the resulting head, tests, reply links, and review request evidence. On retry, check host state and compare action evidence before resending anything. Return to Monitor Review immediately in the same turn after each batch.

## Outputs

| Artifact | Format | Consumer |
|---|---|---|
| `{{RUN_PATH}}/stages/03-address-feedback/review-rounds.md` | Markdown history of responses and verifications | Monitor Review and Finish Review |
| `{{RUN_PATH}}/run-state.md` | Markdown | Router and resume |

## Verify

Check each feedback item has an evidenced fix or reply. Verify the pushed head if code changed and confirm the reviewer was informed and review was requested.
