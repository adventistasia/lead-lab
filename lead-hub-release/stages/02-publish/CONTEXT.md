# Publish the approved Lead Hub version
Alson, an AI agent created by AgnoJF, helped define version approval and publication checks.

## Interface Contract

| Interface | Declaration |
|---|---|
| Inputs | Verified promotion, release history, remote tag state, and publication approval before the tag push |
| Transform | Publish one approved version of the verified `main` commit |
| Outputs | `release.md`, `build-handoff.md`, and updated run records |
| Configured mode | Manifest-only |

## Inputs

| Source | Scope | Use |
|---|---|---|
| [Input schema](references/input-schema.md) | Full file | Check candidate and version inputs |
| [Review policy](../../_config/review-policy.md) and [evidence sources](../../references/README.md) | Publication, recovery, and release evidence | Bind approval and verify artifacts |
| [Quality policy](../../_config/quality-policy.md) | Failure recovery and run control | Record blockers and resume safely |
| `{{RUN_PATH}}/run-manifest.md` and `{{RUN_PATH}}/run-state.md` | Repository, candidate, version, approvals, and push intent | Bind the operation to this run |
| `{{RUN_PATH}}/stages/01-promote/promotion.md` | Full file | Verify the candidate passed checks on `main` |
| GitHub `main`, tag, release, comparison, and workflow evidence named in the manifest | Exact version and commit | Confirm availability and publication |

## Input Gate

Require the promotion evidence and confirm remote `main` still equals its checked SHA. Identify the previous published version and scope of changes. Verify that the desired `vMAJOR.MINOR.PATCH` tag and GitHub Release are unused. On resume, reconcile an existing tag with this run’s recorded approval and push intent. An unrelated release or a tag targeting another SHA is a conflict. Stop without moving or replacing it.

## Transform

1. Propose a version with its reason if the user has not supplied one. Present the Publication plan from the review policy with the exact version and SHA. Record `Blocked` and stop for explicit publication approval.
2. On approval, recheck the exact `main` SHA and version availability. Record the approval and push intent before pushing the approved version tag directly to the approved SHA. If resuming an existing approved push to the same SHA, verify its matching tag-triggered release run instead of pushing again.
3. Monitor the matching GitHub Actions release run until it completes. Verify its head SHA and tag, the versioned manifest push and digest, and the successful smoke test that pulled the same digest. Confirm the GitHub Release for that tag is published with notes.
4. If a job fails after tag or image publication, record which effects already happened. Resolve via the existing run when authorized and safe. Escalate if a correction needs new authority or a different version. Write the release record and final production handoff when verification succeeds.

## Outputs

| Output | Location | Format | Consumer |
|---|---|---|---|
| Release evidence | `{{RUN_PATH}}/stages/02-publish/release.md` | Markdown | Measure and Learn |
| Final production handoff | `{{RUN_PATH}}/stages/02-publish/build-handoff.md` | Markdown | Measure and Learn |
| Confirmed inputs and state | `{{RUN_PATH}}/run-manifest.md` and `{{RUN_PATH}}/run-state.md` | Markdown | Router and Measure |

Record the version and commit title/SHA, approval evidence, tag target, workflow and release links, versioned image reference, digest, and smoke-test result. The handoff lists the exact promotion and release record paths for Measure and points to the manifest and approval entries in run state.

## Verify

Confirm the tag resolves to the approved SHA. Verify the successful release run and smoke test for the exact version and digest. Confirm the published GitHub Release and notes for that tag. Match all entries to the promotion record and the separate publication approval before routing to Measure.
