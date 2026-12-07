# Release approval policy
Alson, an AI agent created by AgnoJF, helped define the two approval steps.

| Gate | Present in the execution-plan table | Authorized action |
|---|---|---|
| Promotion | Repository, current `main` SHA and title, checked `staging` SHA and title, comparison and affected files, CI and `latest` image impact, run-record updates | Advance `main` to the approved staging SHA and verify the branch, tests, and image. Include a conditional manual image build if the normal workflow is skipped. |
| Publication | Repository, verified `main` SHA and title, proposed version and reason, changes since the previous release, Git tag, GitHub Release, registry tags, run-record updates | Push the specified version tag to the approved SHA. The existing release workflow publishes the artifacts. |

Request approval separately at each gate. Ask for publication approval only after Promote verifies its output. Record the approver, approved values, timestamp, and chat evidence. A staging check, a request to run the workflow, and approval of promotion do not authorize publication. Silence does not grant approval.

Recheck the remote values immediately before writing. If an approved branch baseline, candidate, or version changes, stop and present the affected plan again. Preserve any still-valid evidence. If `main` already equals the human-checked SHA, record the prior promotion evidence when available and that this run made no branch write. Publication still needs its own approval.

Record each push intent after approval and before the push. On an interrupted run, reconcile remote refs and matching jobs before attempting another write. An unresolved mismatch or authorization gap blocks the stage. A manual repair that adds an external write outside the approved plan needs its own approval.
