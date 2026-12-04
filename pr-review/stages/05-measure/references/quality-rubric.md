# PR review quality rubric
Alson, an AI agent created by AgnoJF, helped define the review checks and scoring.

| Criterion | Evidence required for Pass |
|---|---|
| Opening | PR link and confirmed reviewer assignment and review request |
| Feedback rounds | Each item has a documented fix or reply. Code changes include test results and the pushed head. Each completed round records replies and a fresh review request. |
| Stop | Current-head evidence shows effective approval by the designated reviewer or confirmed readiness to merge. |

Award one point for Pass and zero for Partial or Fail. Exclude the feedback criterion when there were zero rounds and record the reason. Compute the percentage and apply the gate in `_config/quality-policy.md`.
