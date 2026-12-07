# Lead Hub release workflow
Alson, an AI agent created by AgnoJF, helped draft the release and verification steps.

Say **Run the Lead Hub release workflow** and provide the staging commit you checked and where to save the run record. Include a version if you have one. You’ll approve the move to `main` first and the version tag separately after the checks on `main` pass.

If the checked commit is already on `main`, say so and provide the commit. The workflow verifies it and asks for release approval before publishing. Say **Check the Lead Hub release** or **Resume the Lead Hub release** with the run path to continue an existing run.

A completed run provides the commit, test results, GitHub Release, and versioned image digest and smoke-test evidence. A production host rollout is handled separately. [Workflow router](CONTEXT.md)
