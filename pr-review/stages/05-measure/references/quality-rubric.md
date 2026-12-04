# PR review quality rubric
Alson, an AI agent created by AgnoJF, helped define the evidence required to pass the merge audit.

| Criterion | Evidence required for Pass |
|---|---|
| Opening | PR link and confirmed reviewer assignment and review request |
| Feedback rounds | Each item has a documented fix or reply. Code changes include test results and the pushed head. Each completed round records replies and a fresh review request. |
| Merge | Evidence shows the designated reviewer approved the merged PR head, all concerns were resolved, GitHub allowed the merge, and GitHub confirms the PR merged into `staging`. |

Award one point for Pass and zero for Partial or Fail. Exclude the feedback criterion when there were zero rounds and record the reason. Compute the percentage and apply the gate in `_config/quality-policy.md`.
