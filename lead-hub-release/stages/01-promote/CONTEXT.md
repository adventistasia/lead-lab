# Promote the checked staging commit
Alson, an AI agent created by AgnoJF, helped define the promotion gate and checks.

## Interface Contract

| Interface | Declaration |
|---|---|
| Inputs | Human staging check, remote refs, current run records, and any prior promotion evidence |
| Transform | Establish a verified `main` at the checked commit |
| Outputs | `promotion.md` and updated run records |
| Configured mode | Manifest-only |

## Inputs

| Source | Scope | Use |
|---|---|---|
| [Input schema](references/input-schema.md) | Full file | Check required inputs |
| [Review policy](../../_config/review-policy.md) and [evidence sources](../../references/README.md) | Promotion and recovery rules, refs, tests, build | Verify authority and GitHub results |
| [Quality policy](../../_config/quality-policy.md) | Failure recovery and run control | Record blockers and resume safely |
| `{{RUN_PATH}}/run-manifest.md` and `{{RUN_PATH}}/run-state.md` | Candidate, check evidence, refs, promotion mode, and approval or resume fields | Bind the operation to this run |
| GitHub refs, comparison, and Actions runs named in the manifest | Branch heads, changed files, and exact-commit `main` runs | Inspect current state and verify outcomes |

## Input Gate

Confirm the human checked the full SHA and the repository and run path agree with the manifest. Read the remote `main` and `staging` heads. If `main` does not already equal the checked SHA, require `staging` to equal it and prove the proposed update is a fast-forward. If either check fails, record the exact mismatch and stop. If a prior push may have succeeded, reconcile remote state and the push intent before choosing a route.

## Transform

1. For a new branch write, present the Promotion plan from the review policy. Record `Blocked` with the proposed values and resume stage. Stop for explicit approval.
2. On approval, recheck the approved refs and ancestry. Record the approval and push intent. Push the exact approved SHA as a normal fast-forward to remote `main`. A rejected push needs fresh reconciliation before any retry. When `main` already equals the checked SHA, verify the external or prior promotion in place and record the applicable evidence.
3. Check remote `main`, then track the tests and `latest` image workflow for that SHA on `main`. Inspect the workflow path filter if no image run appears. When the filter skipped it and dispatch was approved, confirm `main` still points to the checked SHA, dispatch the existing image workflow on `main`, and verify the run head matches the candidate. Monitor the matching run to completion.
4. Record the successful tests, `latest` push and digest, and image smoke test. A failed or mismatched check blocks publication. Follow the quality and review policies for recovery, preserving prior evidence and checking for existing runs before retrying an authorized action.

## Outputs

| Output | Location | Format | Consumer |
|---|---|---|---|
| Promotion evidence | `{{RUN_PATH}}/stages/01-promote/promotion.md` | Markdown | Publish and Measure |
| Confirmed inputs and state | `{{RUN_PATH}}/run-manifest.md` and `{{RUN_PATH}}/run-state.md` | Markdown | Router and Publish |

Include branch refs, checked SHA and title, comparison, approval or already-promoted evidence, test and image run links, `latest` digest and smoke-test result.

## Verify

Confirm remote `main` equals the checked SHA. Confirm both successful workflows ran on `main` for that SHA and the image logs support the recorded push and smoke test. Record whether the run performed or observed promotion. Route to Publish only when the record is complete.
