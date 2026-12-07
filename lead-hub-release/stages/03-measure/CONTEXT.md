# Measure the release evidence
Alson, an AI agent created by AgnoJF, helped define the final release audit.

## Interface Contract

| Interface | Declaration |
|---|---|
| Inputs | Build handoff, named outputs, manifest, state, criteria, rubric, and quality policy |
| Transform | Audit the approvals and observed release results |
| Outputs | `audit-findings.md` and updated run state |
| Configured mode | Manifest-only |

## Inputs

| Source | Scope | Use |
|---|---|---|
| `{{RUN_PATH}}/stages/02-publish/build-handoff.md` and named promotion and release records | Full files | Audit claims and source links |
| `{{RUN_PATH}}/run-manifest.md` and `{{RUN_PATH}}/run-state.md` | Candidate, version, approvals, and latest quality attempt | Match approvals and outputs |
| [Acceptance criteria](references/acceptance-criteria.md), [rubric](references/quality-rubric.md), and [quality policy](../../_config/quality-policy.md) | Full files | Score and route findings |
| GitHub Actions, commit, tag, and release sources linked by the handoff | Only referenced evidence | Verify exact SHA, tags, digest, and results |

## Input Gate

Verify the handoff names current-run records and the required evidence is available. When a record is missing, route to its producer if recoverable. Record a blocker and exact next action if progress requires help.

## Transform

Check each criterion against the records and GitHub evidence. Score using the rubric and `_config/quality-policy.md`. For a failed or partial check, record the evidence, correction owner, and remeasurement condition. Route back to the responsible production stage and then remeasure. Record `Passed` and route to Learn only when the policy is met.

## Outputs

| Output | Location | Format | Consumer |
|---|---|---|---|
| Audit findings | `{{RUN_PATH}}/stages/03-measure/audit-findings.md` | Markdown | Learn and correcting stage |
| Run state | `{{RUN_PATH}}/run-state.md` | Markdown | Router |

Include attempt, criterion results, evidence, score, threshold, gate decision, and the next route.

## Verify

Confirm all applicable criteria have evidence and the score and route match policy. Reject a record that treats staging confirmation or promotion approval as publication approval.
