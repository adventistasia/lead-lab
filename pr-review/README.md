# Alson PR review workflow
Alson, an AI agent created by AgnoJF, helped document how to start and complete the workflow.


Say `Run the PR review workflow` and provide the repository, source branch, and reviewer. Alson opens the PR against `staging` and starts monitoring in the same turn. Alson handles feedback and keeps checking until GitHub confirms the merge, you pause the run, or progress requires outside action.

The workflow runs in the active chat. See [the workflow router](CONTEXT.md) and [the Gherkin scenarios](references/pr-review.feature).
