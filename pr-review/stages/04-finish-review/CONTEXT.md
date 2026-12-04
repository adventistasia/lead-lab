# Finish Review
Alson, an AI agent created by AgnoJF, helped define the stage contract.


## Interface Contract

| Inputs | Transform | Outputs |
|---|---|---|
| Sources below | Record the reason the review loop ended | Artifacts below |

| Input resolution | Value |
|---|---|
| Configured mode | Manifest-only |

## Inputs

| Source | Scope | Use |
|---|---|---|
| `{{RUN_PATH}}/run-manifest.md` | Confirmed inputs | Resolve repository and run |
| `references/input-schema.md` | Full file, relative to this stage | Validate inputs |
| `{{RUN_PATH}}/stages/01-open-pr/pull-request.md` | PR URL and initial reviewer actions | Trace the run |
| `{{RUN_PATH}}/stages/02-monitor-review/review-status.md` | Terminal signal, current head, evidence link and time | Verify the stop |
| `{{RUN_PATH}}/stages/03-address-feedback/review-rounds.md` | Review rounds if present | Link work performed |

## Input Gate

Require a verified terminal observation from Monitor Review. If the observation is invalid or stale, return to Monitor Review. Record a blocker and resume condition in `{{RUN_PATH}}/run-state.md` if a required source or permission is missing.

## Process

Write the reason, Git host evidence, current head, and PR URL. List the exact paths to the opening record, terminal status, and any review rounds for Measure. Record when there were zero rounds.

## Outputs

| Artifact | Format | Consumer |
|---|---|---|
| `{{RUN_PATH}}/stages/04-finish-review/build-handoff.md` | Markdown with terminal result and exact artifact paths | Measure and Learn |
| `{{RUN_PATH}}/run-state.md` | Markdown | Router and resume |

## Verify

Verify the handoff links the relevant host evidence and every produced review artifact.
