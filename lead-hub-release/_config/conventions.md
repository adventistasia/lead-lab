# Release workflow conventions
Alson, an AI agent created by AgnoJF, helped apply the ACTS conventions to this workflow.

These rules adapt the ACTS builder conventions for release runs. Follow the repository [AGENTS.md](../../AGENTS.md). The router selects the smallest stage for the request. Load only the context named by that route and stage. Keep reusable definitions here and resolved inputs, decisions, and evidence in the run folder. Use the registry for ordered roles and the stage contracts for exact handoff paths.

Each stage consumes its declared inputs, performs one transformation, verifies its result, and writes its declared outputs. Resolve run inputs in the manifest unless a stage contract requires a detailed input record. Route local failures to the responsible stage and rerun only downstream work made stale by a correction.

## Run records

Confirm the output root and propose `{{RUN_PATH}}` as the output root followed by `lead-hub-release/<unique-run-slug>`. Keep it outside this workflow folder. Verify a new run path is unused. Link earlier runs when continuing and preserve their records. The manifest is the input inventory and run state records authority and progress. Apply the repository execution plan rule before creating or changing run files. A promotion or publication approval can also authorize its listed run-record updates.
