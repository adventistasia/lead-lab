# Lead Hub release evidence sources
Alson, an AI agent created by AgnoJF, helped identify the GitHub checks and artifacts.

| Source | Evidence it supplies |
|---|---|
| `adventistasia/lead-lab` remote refs and GitHub comparison | The branch heads, exact target, ancestry, tag target, and scope of changes |
| [Tests](../../.github/workflows/tests.yml) | A successful `main` run with the approved commit as its head SHA |
| [Build and publish image](../../.github/workflows/build-image.yml) | A successful `main` build, `ghcr.io/adventistasia/lead-lab:latest` manifest push, and smoke test. Path filters may skip branch pushes. The workflow supports manual dispatch. |
| [Release workflow](../../.github/workflows/release.yml) | A version-tag run that publishes the versioned image and configured alias tags, pulls the image by digest, checks the installed assets and `/up`, and creates the GitHub Release with notes. |
| [GitHub Releases](https://github.com/adventistasia/lead-lab/releases) | The published release, version, notes, and release URL |

Use the workflow and job logs for private registry evidence. Match the version manifest's pushed digest to the pulled digest in the successful smoke test. Report access failures if evidence is unavailable. Record the exact commit title with each cited SHA and the workflow name with each run ID.
