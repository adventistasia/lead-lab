# Quality Gate Policy
Alson, an AI agent created by AgnoJF, helped adapt the ACTS workflow reference.

This policy governs the quality check at the end of every configured workflow.

`Measure` and `Learn` are default role names. A workflow may rename them, but it must preserve the final quality-gate and next-action contracts.

## Gate Rule

The default passing threshold is **80%**. A workflow may set a higher threshold in its workflow configuration.

The quality gate passes only when all of these conditions are true:

- The quality percentage is at or above the configured threshold.
- Every applicable acceptance criterion is `Pass`.
- Every `Not Applicable` result has a recorded reason.
- No automatic fail condition or unresolved blocker exists.
- The artifact and its evidence are complete enough to verify.

`Partial` and `Fail` are not passing results. `Accept with Conditions` is not a quality-gate pass unless every condition has been resolved and rechecked.

Calculate the score as:

```text
Quality % = (total awarded points / total possible points) x 100
```

Use the scoring scale in the configured Measure stage's `references/quality-rubric.md`. The Measure path is owned by `_config/stage-registry.md`. Do not round a score up to meet the threshold.

## Quality Loop

1. Measure the final production output against every acceptance criterion and rubric dimension.
2. If the gate passes, route to Learn.
3. If the gate fails, list every failed or partial item with evidence, severity, correction, and responsible production stage.
4. Route correctable findings to the responsible production stage. Re-run dependent production stages when a correction makes their outputs stale.
5. Return to Measure after correction. Do not run Learn while the gate is failed.
6. Repeat until the gate passes or the run is blocked.

There is no fixed retry limit. The agent stops only for a required intervention, an unresolvable route, or a correction with no measurable progress, and records that reason in `run-state.md`.

The agent fixes issues without asking for permission when the needed information, tools, and authority are already available. It does not hide a failure by lowering the threshold, deleting a criterion, or marking an applicable criterion `Not Applicable`.

## Blocked And Paused Runs

Use `{{RUN_PATH}}/run-state.md` as the durable control record.

Set the run to `Blocked` when progress requires missing evidence, user information, access, authority, or a human decision. Set it to `Paused` when the user explicitly asks to stop. In either case:

- save the latest valid artifacts and audit findings;
- record the exact reason and requested input or action;
- record the last completed stage and the resume stage;
- record the quality attempt and latest score, if available;
- stop execution and do not guess or continue downstream.

`Blocked` and `Paused` are resumable. `Cancelled` is not resumed as the same run.

A governance response requested after a passed quality gate is not a production blocker. Keep the execution status complete and use the separate `Governance state`, such as `Governance pending`, until the decision maker responds.

When the user says `Resume this pipeline`, load `run-state.md`, validate the supplied information, update the state to `Running`, and continue from the recorded resume stage. Do not restart completed stages unless the new information makes their outputs stale.

If an attempted correction produces no measurable improvement, or the responsible stage cannot be identified, mark the run `Blocked` and explain the intervention needed. Do not loop without progress.

## Human Gates

Quality failure alone is not a human review gate. The agent corrects it when it can. Existing `Review` and `Approval` rules still apply, and the agent must stop at those gates even when the quality score passes.

## Learn Precondition

Learn may run only after Measure records:

- quality gate: `Passed`;
- quality score at or above the configured threshold;
- all applicable acceptance criteria: `Pass`;
- no unresolved quality blocker.

Learn produces the `What Now?` recommendation. Its recommendation does not claim human acceptance unless the decision maker has explicitly accepted the result.
