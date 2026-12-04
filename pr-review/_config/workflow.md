# PR review workflow definition
Alson, an AI agent created by AgnoJF, helped define the monitoring loop, merge conditions, and run inputs.


Alson opens a pull request into `staging`, requests review, and monitors in the same turn through GitHub confirmation of the merge.

The user starts a run and supplies or confirms its scope. The reviewer provides feedback and may approve. The Git host is authoritative for PR identity, branch head, reviewer actions, comments, and merge readiness. The local checkout and repository tests provide evidence for fixes. The run manifest records the resolved sources.

## Scope and runtime records

- Confirm the repository, checkout, source branch, reviewer, and run output root. Record `staging` as the target and verify that it exists in the repository. Ask only for missing or ambiguous values.
- A request to run this workflow authorizes pushing in-scope changes, performing the PR and reviewer actions in the behavior scenarios, and merging the approved revision into `staging` once all merge conditions are met. Follow repository rules, GitHub protections, and applicable permissions. For a resumed run, verify that its recorded scope authorizes the merge before attempting it.
- Use the ACTS manifest and state templates. In the state also record PR URL, source head, current round, pending feedback IDs and links, and the last confirmed push, reply, and review request. Keep one active executor per PR.
- Use `references/pr-review.feature` as the behavioral specification. Stage records and host links provide evidence for the quality check.
- The quality threshold is 80%. Measure applies the full gate defined in the quality policy.
