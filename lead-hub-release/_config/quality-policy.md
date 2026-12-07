# Release verification policy
Alson, an AI agent created by AgnoJF, helped define completion and recovery.

Measure records `Passed` only at 100%, with every applicable criterion passing and no unresolved blocker. Use the configured Measure rubric. Record a reason for each `Not Applicable` result. Partial evidence cannot authorize the next stage.

Route failed evidence to the responsible production stage, rerun only affected downstream work, and return to Measure. Observe or resume the existing matching GitHub run when possible. Reuse valid approvals only for the same approved scope. A permanent failure, missing authority, or correction with no progress requires a blocker and a specific next action. Preserve valid artifacts and evidence.

## Run control

Use `run-state.md` to record the resume stage and exact next action. Use `Blocked` for required authority, missing inputs, or a failure needing intervention, and `Paused` when the user asks to stop. On resume, verify the supplied input and recorded evidence before continuing. A `Cancelled` run cannot resume. Mark the run `Complete` only after Measure passes and Learn verifies the handoff.
