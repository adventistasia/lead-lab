# Release acceptance criteria
Alson, an AI agent created by AgnoJF, helped specify the evidence required to pass.

| Criterion | Pass condition | Correction owner |
|---|---|---|
| Checked commit | The human staging check identifies the same SHA and title promoted and released. | Promote |
| Promotion authority | A branch write has prior explicit approval for its baseline and candidate. Mark this criterion `Not Applicable` only when evidence shows this run verified an existing promotion and performed no branch write. | Promote |
| Main verification | The record confirms `main` reached the checked SHA and matching successful tests and `latest` image publication and smoke-test runs. | Promote |
| Publication authority | Separate explicit approval for the exact version and SHA was recorded after `main` verification and before the tag push. | Publish |
| GitHub Release | The approved tag resolves to the approved SHA. The associated workflow succeeded and published the GitHub Release with notes. | Publish |
| Versioned image | Logs show the version tag pushed with a digest and the successful smoke test pulled that digest and passed `/up`. | Publish |
