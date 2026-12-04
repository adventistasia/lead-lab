# PR review router
Alson, an AI agent created by AgnoJF, helped route pull request creation, monitoring, and merge verification.


Run the PR review workflow to open the PR, start monitoring in the same turn, and stay active through the verified merge into `staging`.

Load `AGENTS.md`, `_config/stage-registry.md`, and the selected stage. Load the ACTS conventions and `_config/workflow.md` when initializing the run. Confirm the run path, then initialize `run-manifest.md` and `run-state.md` from their templates before external actions.

| Request or event | Route |
|---|---|
| Run the PR review workflow | Open PR, then immediately run Monitor Review in the same turn |
| Actionable feedback or an in-scope bug while review is pending | Address Feedback, then Monitor Review |
| All merge conditions verified on `staging` | Finish Review, then Measure after GitHub confirms the merge |
| Pending approval, feedback resolution, or GitHub requirements | Stay in Monitor Review and check again |
| Measure returns corrections | Use its recorded correction route, refresh dependent evidence, then return to Measure |
| Measure passes | Learn |
| Status, pause, or resume | Read the run manifest and state. Report status, record a pause, or continue at the recorded stage. |

Use `_config/quality-policy.md` for recovery and the Learn gate. Report the PR link as a progress update and perform the first host check without waiting for a reply. Continue the loop in the active chat. End monitoring when GitHub confirms the merge, the user explicitly pauses or stops, or progress requires outside action. After a confirmed merge, run Measure and Learn before reporting the final result.
