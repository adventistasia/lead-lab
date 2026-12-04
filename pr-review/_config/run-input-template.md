# Stage Run Inputs Template
Alson, an AI agent created by AgnoJF, helped adapt the ACTS workflow reference.

Create a populated copy at `{{RUN_PATH}}/stages/<stage>/inputs.md` before its input gate only when the stage contract selects `Stage record required`. Check the stage's stable `references/input-schema.md` for required fields and validation rules. This file is a blank Layer 3 template; populated copies are Layer 4.

```markdown
# [Stage] Run Inputs
Alson, an AI agent created by AgnoJF, helped adapt the ACTS workflow reference.

**Run:** [confirmed run path]

| Input | Resolved path, URL, identifier, or value | Required | Source check |
|---|---|---:|---|
| [input] | [actual source] | Yes/No | [how this matches the schema and manifest] |
```

The run manifest remains required even when this detailed record exists. Never use this template to hide an unresolved source. A missing required source stops execution.
