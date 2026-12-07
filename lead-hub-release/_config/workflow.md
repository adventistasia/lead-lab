# Lead Hub release definition
Alson, an AI agent created by AgnoJF, helped define release inputs and outcomes.

Promote a human-checked staging commit to `main` and publish a verified version of Lead Hub. The release approver makes each decision. The operator or agent executes it and reports evidence.

| Input | Source |
|---|---|
| Checked staging commit, title, and confirmation | Human staging check and GitHub commit |
| Branches, comparison, checks, prior tags and releases | Lead Hub repository and GitHub Actions |
| Version and separate approvals | Designated human approver in chat |
| Run location | Confirmed output root and unique run path |

| Product | Consumer |
|---|---|
| Promotion evidence for the exact commit, tests, and `latest` image | Publish and Measure |
| Version tag, GitHub Release, and published image with digest and smoke-test evidence | Release approver and Measure |
| Audit and final handoff | Release approver and future run operators |

Success requires verified promotion, checks on `main`, a separately approved versioned release, and a successful smoke test of the published image. Verification stops at the published release and container image.
