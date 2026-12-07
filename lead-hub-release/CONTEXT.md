# Lead Hub release router
Alson, an AI agent created by AgnoJF, helped define start, status, and resume routes.

Use `_config/stage-registry.md` to resolve roles and their order. Load `AGENTS.md`, the registry, and the selected `CONTEXT.md`. Load further inputs only as declared by that stage.

| Request or condition | Route |
|---|---|
| Run the Lead Hub release workflow, including a commit already promoted | Confirm the outcome, run location, and initial write plan. Create the manifest and state using their templates, then route to Promote. |
| Promotion evidence is complete | Publish. |
| Publication handoff is ready or a correction has been verified | Measure. |
| Measure passes | Learn. |
| Check the Lead Hub release | Read the manifest, state, and current declared outputs. Report verified progress and the next action. |
| Pause or resume the Lead Hub release | Use the recorded state and the quality policy. Load only the recorded resume stage and its declared inputs. |

For a new run, load `_config/conventions.md` (Run records), `_config/run-manifest-template.md`, and `_config/run-state-template.md`. For pause or resume, load `_config/quality-policy.md` (Run control) and `_config/run-state-template.md`. An approval reply resumes only the gate it expressly approves. Ask for the run path if multiple runs could match.
