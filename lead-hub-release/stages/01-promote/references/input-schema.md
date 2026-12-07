# Promotion inputs
Alson, an AI agent created by AgnoJF, helped specify the staging and branch evidence.

| Input | Required check |
|---|---|
| Run path and remote | Confirm a path outside the workflow and match the remote to `adventistasia/lead-lab`. |
| Checked staging commit | Record its full SHA and title and the human’s confirmation for that SHA. Confirm the remote branch tip before a new promotion. |
| Remote `main` and comparison | Record its full SHA and title. Verify equality or fast-forward ancestry and list the affected files. |
| Approval | Before a new push, record explicit approval of the repository, baseline, candidate, and actions. Use `run-state.md`. |
| Prior promotion evidence | If already promoted, verify `main` equals the checked SHA and record existing evidence when available. If this run previously pushed, retain its approval and reconcile its intent. |
