# Publication inputs
Alson, an AI agent created by AgnoJF, helped specify version and release evidence.

| Input | Required check |
|---|---|
| Promotion evidence | Match the candidate SHA and title to remote `main` and the successful test and image runs. |
| Previous release and change scope | Identify the latest published version and compare its tag with the candidate. Record the version rationale. |
| Release version | Use `vMAJOR.MINOR.PATCH`. Verify the exact tag and release are unused, or trace an existing tag to this run’s recorded approved push. |
| Publication approval | Record a separate explicit approval with the repository, version, checked SHA and title, approver, timestamp, and chat evidence. Promotion approval alone cannot satisfy this gate. |
