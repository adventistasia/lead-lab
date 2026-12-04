# Command: submit-pr
Alson, an AI agent created by AgnoJF, helped create this file and diagram the pull request review cycle.

## Purpose

The command should handle the entire PR review lifecycle, from creation to reviewer approval.

## Execution Instructions

GIVEN the changes are ready for a pull request

WHEN this command is invoked

THEN create a pull request

AND target the `staging` branch

AND assign Dennis as reviewer

AND monitor the pull request for review feedback.

WHEN the reviewer raises concerns

THEN address all actionable concerns

AND validate the changes

AND push the changes to the same pull request

AND inform the reviewer of the changes

AND request another review

AND resume monitoring.

WHEN the reviewer approves the pull request

AND no unresolved review concerns remain

THEN stop monitoring

AND report the final status to the user.

ELSE continue the review cycle.

## Constraints

- Do not merge the pull request.
- Do not dismiss reviewer concerns without justification.
- Escalate concerns that require a user decision.
- Do not create a duplicate pull request.
  - Preserve the intended scope of the changes.

## **Execution flow**

```mermaid
---
config:
  sequence:
    mirrorActors: false
    wrap: true
---
sequenceDiagram
    actor U as User
    participant A as Alson
    participant G as GitHub
    actor D as Dennis

    U->>A: Run submit-pr when changes are ready
    A->>G: Open a pull request targeting staging
    A->>G: Assign Dennis as reviewer
    G-->>D: Notify Dennis of the review request

    loop Until Dennis approves and all concerns are resolved
        A->>G: Check review activity
        alt Dennis raises concerns
            D->>G: Submit review feedback
            G-->>A: Return review feedback
            opt A concern requires a user decision
                A->>U: Escalate the concern
                U-->>A: Provide a decision
            end
            A->>A: Address actionable concerns and validate changes
            A->>G: Push changes to the same pull request
            A->>D: Explain the changes and request another review
        else Dennis approves
            D->>G: Approve the pull request
        end
        G-->>A: Return approval and unresolved concerns
    end

    A->>A: Stop monitoring
    A-->>U: Report the final status
```

## **How to invoke it**

```
run submit-pr
```

## **Implementation considerations**

| Item            | Requirement                                        |
| --------------- | -------------------------------------------------- |
| Reviewer        | Configure Dennis's exact GitHub username.          |
| Monitoring      | Requires persistent execution or scheduled checks. |
| Completion      | Reviewer approval with no unresolved concerns.     |
| Merge authority | Remains with the human.                            |

I intentionally added validation, duplicate PR prevention, escalation, and merge restrictions as safeguards.

**The principle:** You own the decision that the changes are ready for review. Alson owns the execution of the review cycle until approval.
