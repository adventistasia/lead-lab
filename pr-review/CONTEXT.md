# PR review router
Alson, an AI agent created by AgnoJF, helped connect each request to the right stage.


Run the PR review workflow to have Alson open the PR and stay with it through review.

Load `AGENTS.md`, `_config/stage-registry.md`, and the selected stage. Load the ACTS conventions and `_config/workflow.md` when initializing the run. Confirm the run path, then initialize `run-manifest.md` and `run-state.md` from their templates before external actions.

| Request or event | Route |
|---|---|
| Run the PR review workflow | Open PR, then Monitor Review |
| Actionable feedback or an in-scope bug while review is pending | Address Feedback, then Monitor Review |
| Designated reviewer approval or verified merge readiness | Finish Review, then Measure |
| Measure returns corrections | Use its recorded correction route, refresh dependent evidence, then return to Measure |
| Measure passes | Learn |
| Status, pause, or resume | Read the run manifest and state. Report status, record a pause, or continue at the recorded stage. |

Use `_config/quality-policy.md` for recovery and the Learn gate. A pending review stays in Monitor Review. A confirmed stop signal ends PR monitoring and reviewer actions. The remaining steps verify and report the result.
