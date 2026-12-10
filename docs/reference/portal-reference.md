# Lead Hub portal reference
*Alson, an AI agent created by AgnoJF, helped document portal features and the admin verification steps.*

## Roles and access

| Role or status | Portal access |
|---|---|
| Participant | Can use protected portal features after approval. |
| Administrator | Can use participant features and administrator content, calendar, and member functions. |
| Moderator | A defined project role; current routes do not expose separate moderator-only functions. |
| Pending | Can sign in but is shown the pending-registration page. |
| Active | Can access protected portal routes. |
| Revoked | Is signed out when trying to use protected portal routes. |

## Participant features

| Feature | Behavior |
|---|---|
| Dashboard | Shows current portal summaries, upcoming events, and recent activity. |
| Classroom | Lists published, non-archived Learning Sessions. Search, Season, and date filters are available. From an open session, select **Back to classroom** to return to the list of published recordings. |
| Learning Session | Shows a video when present, Session Materials, Q&A, and Reflection. |
| Session Materials | Provides authenticated downloads for the session's attached resources. |
| Q&A | Lets active users create questions and answers, vote, and manage their own content. |
| Reflection | Lets active users read shared session reflections and create, edit, or delete their own reflection. An administrator can delete a reflection but cannot edit another participant's words. |
| Calendar | Shows scheduled Calendar Events and their details. |

## Administrator features

| Feature | Behavior |
|---|---|
| Admin Guidelines V0.1 | Gives administrators plain-language guidance for member access, roles, Classroom, Calendar Events, reminders, Q&A moderation, and session reflections. |
| Members | Approve pending participants, revoke access, restore access, or change another member between Participant and Administrator. In **Pending Email Verification**, admins can resend the verification email or delete a registration with the wrong email address. Role changes do not change access status. An administrator cannot disable their own account. |
| Classroom | Create, edit, save drafts, publish, unpublish, archive, restore, and batch-upload up to 10 supporting materials per Learning Session. Each file can be up to 10 MB; administrators can append batches and remove individual materials. The administrator entry point is Classroom. From an open session, select **Back to classroom** to return to the administrator’s recording list. |
| Calendar Events | Create, edit, and delete events. Each event can enable or disable 3-day, 1-day, and 15-minute reminders. Event dates and times use the administrator's effective timezone. |
| Q&A moderation | Administrators can edit or delete questions and answers in any Learning Session. |
| Reflection moderation | Administrators can delete reflections in any visible Learning Session but cannot edit another participant's words. |

### Pending participant email verification

Open **Members → Pending Email Verification** and check the address on the registration.

- If the address is correct, choose **Resend verification email**. If sending fails, choose it again to retry. The participant stays pending until they verify their email.
- If the address is wrong, choose **Delete registration** and confirm. Ask the participant to register again with the correct address.

## Technical operations

Deployment, servers, backups, HTTPS, email, queues, schedulers, monitoring, database operations, and staging access belong to IT or the assigned technical operator. They are not portal administrator tasks.

## Event reminders

New Calendar Events enable all three reminder offsets by default. A reminder is sent only when the recipient is active, approved, email-verified, and a participant or administrator. Delivery depends on operating mail, queue, and scheduler services.

## Current limitations

- Video URL-sharing protection is an open product decision.
- Microsoft 365 SSO is an open product decision.
- Production readiness requires staging evidence for mail, queue, scheduler, backup, restore, monitoring, and other launch gates.
