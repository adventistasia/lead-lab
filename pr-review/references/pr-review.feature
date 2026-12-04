Feature: Alson monitors and merges a pull request into staging
  # Alson, an AI agent created by AgnoJF, helped specify continuous monitoring and merge verification.

  Scenario: Start monitoring in the same turn
    Given Alson has the repository, source branch, and designated reviewer
    When I run the workflow
    Then Alson opens the pull request against staging
    And assigns the reviewer and requests review
    And reports the PR link as a progress update
    And checks GitHub in the same turn without waiting for another user message
    And checks again after a bounded wait when review or checks are pending

  Scenario: Respond to feedback in any review round
    Given Alson is monitoring the pull request
    When actionable feedback or a confirmed in-scope bug remains
    Then Alson addresses it even when an approval is already present
    And verifies and pushes any code changes to the same PR
    And replies to explain what was addressed and requests a fresh review
    And immediately resumes monitoring

  Scenario Outline: Keep monitoring while a merge condition is missing
    Given Alson is monitoring a pull request targeting staging
    When <condition>
    Then Alson keeps the run active and rechecks GitHub without attempting a merge

    Examples:
      | condition                                                        |
      | GitHub allows the merge but the designated approval is pending   |
      | the only approval applies to an earlier revision                 |
      | the current revision is approved but required checks are pending |
      | review concern resolution is still pending                       |

  Scenario: Merge the approved revision and verify completion
    Given the designated reviewer approved the current PR revision
    And all review concerns are resolved
    And GitHub allows the merge into staging
    When Alson verifies all three conditions again
    Then Alson merges the same revision into staging
    And ends monitoring once GitHub confirms the merge

  Scenario: Recover from a failed or inconclusive merge attempt
    Given Alson has attempted a merge
    When the attempt fails or its response does not confirm a merge
    Then Alson checks whether GitHub already merged the PR
    And rechecks all merge conditions before retrying
    And records the blocker if outside action is required
