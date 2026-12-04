# PR review workflow definition
Alson, an AI agent created by AgnoJF, helped define the outcome and run inputs.


Alson creates a pull request, requests review, and owns the feedback loop until the designated reviewer approves or the repository reports the PR ready to merge.

The user starts a run and supplies or confirms its scope. The reviewer provides feedback and may approve. The Git host is authoritative for PR identity, branch head, reviewer actions, comments, and merge readiness. The local checkout and repository tests provide evidence for fixes. The run manifest records the resolved sources.

## Scope and runtime records

- Confirm the repository, checkout, source and target branches, reviewer, and run output root. Resolve values from the request or verified context. Ask only for missing or ambiguous values.
- A request to run this workflow authorizes pushing in-scope changes to the source branch and the PR and reviewer actions described in the Gherkin, subject to repository rules and applicable permissions. Merging is outside this workflow.
- Use the ACTS manifest and state templates. In the state also record PR URL, source head, current round, pending feedback IDs and links, and the last confirmed push, reply, and review request. Keep one active executor per PR.
- Use `references/pr-review.feature` as the behavioral specification. Stage records and host links provide evidence for the quality check.
- The quality threshold is 80%. Measure applies the full gate defined in the quality policy.
