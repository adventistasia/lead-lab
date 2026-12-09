# Lead Hub Email Delivery
*Alson, an AI agent created by AgnoJF, helped document email delivery and clarify reset-link migration and queued-alert behavior.*

**Status:** Local password-recovery, registration-alert, calendar-reminder, per-user calendar timezone, and announcement implementations are complete with automated verification; staging and production delivery remain unconfigured.

## Notification Matrix

| Notification | Recipients | Trigger | Delivery rule |
|---|---|---|---|
| Participant email verification | The registering participant | Registration or verification resend | Required outside local development before administrator approval |
| Password reset | Any known account, including pending and revoked accounts | Password reset request | Sends a branded email immediately with a single-use link that expires after 60 minutes. The link belongs to the requesting account. The account keeps its access status and role. Deleting a pending registration revokes its outstanding reset link. The Activity Log excludes passwords and tokens. |
| New participant registration | Every administrator with `role=admin`, `is_active=true`, and active access | Successful participant registration | Queues an email with the participant name, email, registration time, and a protected Members-page link. The updated worker skips the alert if the participant was deleted, including alerts already in the queue at deployment. |
| Calendar event reminder | Active, approved, email-verified participants and administrators | Enabled event offset: 3 days, 1 day, or 15 minutes | Queued email with recipient-local date and time, duplicate prevention, and retry tracking |
| Announcement publication | Active, approved, email-verified participants, moderators, and administrators | First manual publication of an announcement | One queued email per announcement and recipient with the title, summary, and protected detail link; edits, pin changes, and republishing an archived announcement do not resend; pending or queued delivery is cancelled on archive |

The account-scoped password reset migration invalidates outstanding email-only links at deployment. Before each [image-only rollback](../deploy/README.md#rollback), the rollback script clears the legacy email-keyed reset-token table. Each account-scoped link is bound to the password version at issue time, so a password reset during rollback invalidates older account-scoped links when the updated image returns. Users can request a fresh link after redeployment.

## Current Configuration

| Item | State |
|---|---|
| Local mail transport | Mailpit on `127.0.0.1:1025`; inbox at `http://127.0.0.1:8025` |
| Portal display name | `Lead Hub`; email display name is `LEADHub`; sender address remains `no-reply@leadlab.test` |
| Local verification gate | Disabled for synthetic development accounts only |
| Queue | Database queue; a persistent worker is required |
| Scheduler | Calendar reminder command is registered every minute; an external scheduler must invoke it |
| Staging mail provider | Not configured |
| Delivery owner | TBD |
| Participant-data rules | Open under the project control records |

## Local Verification

Use synthetic accounts only while the local verification bypass is enabled.

The 2026-09-01 password-recovery verification used automated HTTP and notification tests. Docker and Mailpit were unavailable, so live SMTP inbox evidence remains open.

```text
php artisan queue:work --tries=3
php artisan schedule:run
php artisan queue:failed
```

Confirm the following in Mailpit and the database:

- A registration creates one queued alert for each active administrator.
- Pending, revoked, inactive, and non-administrator accounts receive no alert.
- The participant verification message is absent when the local bypass is enabled.
- Known and unknown password-reset requests show the same response; only known accounts receive a reset email.
- Password-reset links expire after 60 minutes, work once, and leave role and access status unchanged.
- Password resets remove database-backed sessions for the account and record only non-sensitive audit metadata.
- Calendar reminders arrive once per event, recipient, and offset.
- Calendar reminder content uses the recipient's saved IANA timezone, with browser detection for missing values, profile override, and an `Asia/Manila` (`GMT+8`) fallback.
- Calendar event storage and reminder scheduling remain UTC.
- Publishing an announcement creates one durable delivery record per eligible recipient and does not create duplicate records on repeated publish requests.
- Announcement email jobs recheck publication status, access status, email verification, and recipient role before sending; sent records are not replayed.
- Editing or pinning an announcement sends no email, and archiving cancels pending or queued announcement deliveries.
- Republishing an archived announcement restores portal visibility with a new publication time but sends no email and preserves cancelled delivery records.
- Failed jobs record the error and retry according to the queue policy.

## Staging Gate

Before staging or participant use:

1. Configure a dependable SMTP or supported mail provider without storing credentials in the repository.
2. Set `MAIL_BRAND_NAME=LEADHub`; Compose derives the sender display name from this value.
3. Set `LEAD_LAB_REQUIRE_EMAIL_VERIFICATION=true`.
4. Run a persistent queue worker with `php artisan queue:work --tries=3`.
5. Invoke `php artisan schedule:run` every minute through the supported server scheduler.
6. Confirm sender identity, provider delivery logs, announcement audience limits and message-stream fit, failed-job handling, monitoring, and incident ownership.
7. Run synthetic signup, password-reset, verification, reminder, and announcement-publication tests before using real participant data.

For the CHG-42 staging handoff, Dennis Arquillano must apply and confirm the non-secret display values: `APP_NAME=Lead Hub`, `VITE_APP_NAME=${APP_NAME}`, `MAIL_BRAND_NAME=LEADHub`, `SESSION_COOKIE=lead-lab-session`, `CACHE_PREFIX=lead-lab-cache-`, and `REDIS_PREFIX=lead-lab-database-`. Deploy the matching `compose.yaml` so `MAIL_BRAND_NAME` reaches the web, queue, and scheduler containers. Keep the existing `MAIL_FROM_ADDRESS`; do not place credentials in the repository.

Mailpit and the local verification bypass are not staging or production evidence.
