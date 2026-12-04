# Measure
Alson, an AI agent created by AgnoJF, helped define the stage contract.


## Interface Contract

| Inputs | Transform | Outputs |
|---|---|---|
| Sources below | Audit the stop evidence and review actions | Artifacts below |

| Input resolution | Value |
|---|---|
| Configured mode | Manifest-only |

## Inputs

| Source | Scope | Use |
|---|---|---|
| `{{RUN_PATH}}/run-manifest.md` | Confirmed inputs | Resolve repository and run |
| `references/input-schema.md` | Full file, relative to this stage | Validate inputs |
| `{{RUN_PATH}}/stages/04-finish-review/build-handoff.md` | Full file and the exact evidence it names | Verify the outcome |
| `_config/quality-policy.md` | Gate Rule and Quality Loop | Apply the passing gate |
| `references/quality-rubric.md` | Full file, relative to this stage | Score the applicable criteria |

## Input Gate

Require the production handoff and the evidence it names. Record a blocker and resume condition in `{{RUN_PATH}}/run-state.md` if a required source or permission is missing.

## Process

Evaluate each criterion in the rubric. Record any excluded criterion and its reason.

Record the score, evidence, and gate. For incomplete opening evidence route to Open PR for reconciliation. For a feedback discrepancy, reconcile in Address Feedback, using Monitor Review first to check that review is still pending before any external changes. For missing or stale stop evidence route to Monitor Review, then Finish Review when terminal evidence is verified. Otherwise route an incomplete handoff to Finish Review. Apply the recovery rules when evidence or authority is missing.

## Outputs

| Artifact | Format | Consumer |
|---|---|---|
| `{{RUN_PATH}}/stages/05-measure/audit-findings.md` | Markdown with criterion results, score, gate, and route | Learn or correction stage |
| `{{RUN_PATH}}/run-state.md` | Markdown | Router and resume |

## Verify

Record Passed only if the configured threshold and every applicable criterion pass and no unresolved blocker exists.
