Feature: Alson manages a pull request through review
  # Alson, an AI agent created by AgnoJF, helped draft the review scenarios.

  Scenario: Start the review
    Given Alson has the repository, source branch, target branch, and reviewer
    When I run the workflow
    Then Alson creates the pull request
    And assigns it to the reviewer
    And requests a review
    And monitors the pull request for comments, review decisions, and status changes

  Scenario: Respond to feedback in any review round
    Given Alson is monitoring the pull request
    And the reviewer has not approved it
    And the pull request is not ready to merge
    When a reviewer raises a concern or a bug is found
    Then Alson addresses the concern or fixes the bug
    And verifies and pushes any code changes to the pull request
    And replies on the pull request to explain what was addressed
    And requests another review
    And resumes monitoring the pull request

  Scenario Outline: Stop when either completion condition is met
    Given Alson is monitoring the pull request
    When <completion condition>
    Then Alson stops the review loop

    Examples:
      | completion condition                   |
      | the reviewer approves the pull request |
      | the pull request is ready to merge     |
