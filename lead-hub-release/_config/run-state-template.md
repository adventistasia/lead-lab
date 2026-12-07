# Release run state template
Alson, an AI agent created by AgnoJF, helped define the approval and resume record.

Keep the following in `{{RUN_PATH}}/run-state.md`, with the repository attribution line directly under its title.

| Field | Record |
|---|---|
| Run and progress | Run path, updated timestamp, current stage, last completed stage, and status (`Running`, `Blocked`, `Paused`, `Complete`, or `Cancelled`) |
| Resume | Block or pause reason, exact input or action needed, responsible party, resume stage, and evidence links |
| Promotion approval | Pending, approved, declined, superseded, or not applicable. Include approver, timestamp, chat evidence, repository, baseline and candidate with titles, and approved actions. |
| Publication approval | Pending, approved, declined, or superseded. Include approver, timestamp, chat evidence, repository, version, and candidate with title. |
| Remote write intent and receipt | Operation, approved values, intended time, observed remote result, matching job or release links, and pending verification. |
| Quality | Attempt, score or not measured, gate decision, audit path, and next route |

Preserve prior approval and intent entries when replacing values. On resume, match current facts against the record before using approval again.
