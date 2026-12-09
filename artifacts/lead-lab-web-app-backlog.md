# Lead Hub Web App Product Backlog
*Alson, an AI agent created by AgnoJF, helped organize the backlog and record the reset-link rollback and email reassignment test results.*

**Status:** Approved Option B delivery structure  
**Approved:** PM direction recorded 2026-08-19; CHG-02 approved 2026-08-20; CHG-27 approved 2026-08-26; CHG-30 approved 2026-08-27; CHG-31 approved 2026-08-30; CHG-44 approved 2026-09-08; CHG-46 and CHG-47 approved 2026-09-10; CHG-55 approved 2026-11-12
**Last reconciled:** 2026-11-12 against current requirements, application source, build handoffs, audit findings, and PM Control action records
**Owner:** Requester + IT team
**Source scope:** `projects/lead-lab/artifacts/lead-lab-web-app-scope-and-requirements.md`

## Structure Rules

- This backlog implements the approved Option B Lead Hub scope only.
- Every item maps to an approved requirement, operational deliverable, or acceptance activity.
- Individual owners remain `TBD` until separately assigned.
- RQ-17 (video protection) and RQ-18 (Microsoft 365 SSO) remain conditional.
- RQ-19 exclusions must not enter the backlog without an approved change.
- The administrator Classroom recordings page is approved under CHG-02 and must remain traceable to RQ-20.
- The prior WordPress backlog remains historical evidence and is not rewritten here.
- `Implemented locally` means the feature implementation and automated local checks are complete; browser, staging, and launch acceptance remain separate gates.
- CHG-27 (Add event-level email reminders to Lead Lab calendar events) is approved and must remain traceable to RQ-14 (The application should provide a calendar with scheduled events and configurable email reminders); local delivery evidence does not replace staging mail, queue, scheduler, or participant-data evidence.
- CHG-44 (Add per-user calendar timezone handling with an Asia/Manila fallback) is approved and must remain traceable to RQ-14 (The application should provide a calendar with scheduled events and configurable email reminders); UTC remains the storage and scheduling standard.

## Work Packages

| WP | Work package | Purpose | Requirements |
|---|---|---|---|
| WP-01 | Product foundation and access | Application shell, public homepage, environment, authentication, roles, and access lifecycle. | RQ-01, RQ-09, RQ-15 |
| WP-02 | Community | Posts, comments, categories, announcements, and moderation. | RQ-12, RQ-15, RQ-16 |
| WP-03 | Classroom and session content | Courses, modules, lessons, recorded sessions, videos, materials, participant reflections, and administrator recordings access. | RQ-02, RQ-06, RQ-07, RQ-13, RQ-20, RQ-23 |
| WP-04 | Calendar and events | Administrator-created published events, responsive calendar viewing, and event-level email reminders. | RQ-14 |
| WP-05 | Search and discovery | Search plus season/date discovery. | RQ-03, RQ-04, RQ-05 |
| WP-06 | Administration and moderation | Member, content, permission, season, course, lesson, event, file, and moderation administration. | RQ-02, RQ-09, RQ-15, RQ-16 |
| WP-07 | Security and operations | Server-side protection, HTTPS, backups, restore testing, monitoring, logs, mail transport, queue processing, reminder scheduling, and conditional decisions. | RQ-10, RQ-11, RQ-14, RQ-17, RQ-18 |
| WP-08 | Content readiness | September program content and verification. | RQ-02, RQ-06, RQ-07 |
| WP-09 | Quality, participant testing, and launch | Testing, participant validation, acceptance, release, and fallback. | RQ-01 to RQ-16, RQ-19, RQ-20, RQ-23 |

## Backlog Items

| ID | Backlog item | Work package | Priority | Requirement trace | Dependency | Owner | Status |
|---|---|---|---|---|---|---|---|
| LL-01 | Verify supported runtime, database, storage, staging, and deployment method. | WP-01 | Must | RQ-10, RQ-11 | IT environment | TBD | Ready for verification |
| LL-02 | Build the authenticated application shell and navigation. | WP-01 | Must | RQ-01, RQ-08 | LL-01 | TBD | Implemented locally |
| LL-03 | Implement participant self-registration with a participant-only role, pending state, configurable email verification, administrator approval, and a registration-pending status page with verification guidance and a secondary support contact. | WP-01 | Must | RQ-01, RQ-09 | Authentication decision | TBD | Implemented locally |
| LL-04 | Implement participant, moderator, and administrator permissions. | WP-01/WP-06 | Should | RQ-15 | LL-03 | TBD | In progress |
| LL-05 | Build community posts, comments, categories, and pinned announcements. | WP-02 | Should | RQ-12 | LL-02, LL-04 | TBD | Not started |
| LL-06 | Build basic moderation controls. | WP-02/WP-06 | Could | RQ-16 | LL-05 | TBD | Not started |
| LL-07 | Build courses, modules, and lessons. | WP-03 | Should | RQ-13 | LL-02, LL-04 | TBD | Not started |
| LL-08 | Build session fields for title, season, date, description, video, and materials. | WP-03 | Must | RQ-02 | LL-02 | TBD | Implemented locally |
| LL-09 | Implement YouTube video embedding and playback. | WP-03 | Must | RQ-06 | LL-08, video decision | TBD | Implemented locally |
| LL-10 | Implement private material storage and authenticated downloads for PDF, DOC, DOCX, TXT, PPT, PPTX, JPG, JPEG, PNG, and WEBP files up to 25 MB. | WP-03/WP-07 | Must | RQ-07, RQ-10 | LL-03, LL-01 | TBD | Implemented locally |
| LL-11 | Build administrator-created published event records with title, optional `Location`, optional `Live broadcast link`, start and end date-times, descriptions, administrator edit/delete actions in a click-opened event popup, responsive calendar viewing, continuous multi-day event markers, event-level email reminder settings for active administrators and participants, and effective per-user timezone display. | WP-04 | Should | RQ-14 | LL-02, LL-04 | TBD | Implemented locally |
| LL-12 | Implement search across session and material metadata. | WP-05 | Must | RQ-05 | LL-08, LL-10 | TBD | Implemented locally |
| LL-13 | Implement season and date filters. | WP-05 | Must | RQ-03, RQ-04 | LL-08 | TBD | Implemented locally |
| LL-14 | Build member administration, access approval, revocation, restoration, and permission management, with exclusive Active Users, Pending Email Verification, Pending Admin Acceptance, and Revoked Access views and live pending counts. [#89 — Manage pending participant email verification](https://github.com/adventistasia/lead-lab/issues/89) passed local automated and browser checks for deletion, resend, retry, and verified-account restrictions. | WP-06 | Must | RQ-09, RQ-15 | LL-03, LL-04 | TBD | In progress |
| LL-15 | Build content, season, course, lesson, event, and file administration, including dashboard event creation and click-opened calendar edit/delete workflows with optional event location, live broadcast link, and reminder settings. | WP-06 | Must | RQ-02, RQ-13, RQ-14 | LL-08, LL-11 | TBD | In progress |
| LL-16 | Record relevant administrative activity, including registration and access changes. | WP-06/WP-07 | Must | RQ-11 | LL-14, LL-15 | TBD | Implemented locally |
| LL-17 | Enforce server-side authorization for routes, APIs, and files, including pending and revoked access states. | WP-07 | Must | RQ-10 | LL-01, LL-03, LL-10 | TBD | Implemented locally |
| LL-18 | Configure HTTPS, backups, restore testing, uptime monitoring, and incident checks. | WP-07 | Must | RQ-11 | LL-01, IT procedures | TBD | Not started |
| LL-19 | Decide and test acceptable embedded-video URL protection. | WP-07 | Unresolved | RQ-17 | Video decision, host capability | TBD | Conditional |
| LL-20 | Decide whether Microsoft 365 SSO is retained, replaced, or deferred. | WP-07 | Unresolved | RQ-18 | Identity decision, IT capability | TBD | Conditional |
| LL-21 | Obtain and approve the September content inventory. | WP-08 | Must | RQ-02, RQ-06, RQ-07 | Media team | TBD | Not started |
| LL-22 | Load and quality-check required session content and materials. | WP-08 | Must | RQ-02, RQ-06, RQ-07 | LL-21, LL-08, LL-09, LL-10 | TBD | Not started |
| LL-23 | Test authentication, roles, registration, exclusive account-state views, live pending counts, access approval, revocation, restoration, and direct unauthorized requests. | WP-09 | Must | RQ-01, RQ-09, RQ-10, RQ-15 | LL-03, LL-04, LL-14, LL-17 | TBD | Implemented locally |
| LL-24 | Test content, search, filters, account-state tabs and counts, video, supporting-material format and size validation, downloads, community, classroom, administrator recordings navigation, calendar popup details, role-based calendar actions, event reminders, recipient-local reminder dates, timezone conversion, registration-pending support contact, and moderation. | WP-09 | Must | RQ-02 to RQ-07, RQ-12 to RQ-16, RQ-20 | WP-02 to WP-07 | TBD | In progress |
| LL-25 | Test desktop, tablet, and mobile workflows, including responsive account-state tabs, registration-pending support contact, calendar event popup opening, role-specific actions, user-local date and time display, timezone profile overrides, browser detection, fallback behavior, and calendar month boundaries. | WP-09 | Must | RQ-08 | WP-01 to WP-06 | TBD | In progress |
| LL-26 | Run participant acceptance testing and record defects or exceptions. | WP-09 | Must | RQ-01 to RQ-16, RQ-20 | LL-22 to LL-25, LL-28 | TBD | Not started |
| LL-27 | Obtain LeadLab Director acceptance and release or activate SharePoint fallback. | WP-09 | Must | RQ-01 to RQ-16, RQ-19, RQ-20 | LL-26, DEP-07 | TBD | Not started |
| LL-28 | Add the administrator Classroom sidebar link and separate recordings page listing all session recordings. | WP-03/WP-06 | Must | RQ-20 | LL-02, LL-08, LL-15, LL-17 | TBD | Implemented locally |
| LL-29 | Restore and verify email verification and real mail transport before staging or participant use. | WP-01/WP-07 | Must | RQ-01, RQ-09, RQ-11 | DEP-09 (Option B authentication and participant-data handling decision), ACT-21 (Restore and verify email verification and real mail transport before staging or participant use) | TBD | Not started |
| LL-30 | Build session detail Session Materials and Q&A tabs with session-scoped questions, answers, voting, author ownership, administrator moderation, a fixed-height scrollable question feed, and a collapsed Ask a question form toggle. | WP-03/WP-06/WP-09 | Should | RQ-07, RQ-10, RQ-15, RQ-16, RQ-21 | LL-03, LL-04, LL-08, LL-10, LL-17 | TBD | Implemented locally |
| LL-36 | Build the session Reflection tab with one shared plain-text reflection per participant and session, author edit/delete controls, administrator deletion, session isolation, validation, safe rendering, and responsive accessibility coverage. | WP-03/WP-06/WP-09 | Should | RQ-10, RQ-15, RQ-21, RQ-23 | LL-03, LL-17, LL-30 | TBD | In progress |
| LL-31 | Implement and verify event-level email reminders for 3 days, 1 day, and 15 minutes before an event, including administrator create/edit controls, active verified participant and administrator recipients, recipient-local date and time content, UTC scheduling, queue and mail delivery, rescheduling, deletion suppression, retry handling, duplicate prevention, monitoring, and staging acceptance. | WP-04/WP-06/WP-07/WP-09 | Should | RQ-14, RQ-08, RQ-10, RQ-11 | LL-11, LL-15, LL-24, LL-29, ACT-21 (Restore and verify email verification and real mail transport before staging or participant use), DEP-11 (Production email transport, queue worker, and scheduler for calendar reminders) | TBD | In progress |
| LL-32 | Implement and verify queued participant registration alerts to all active administrators, including recipient filtering, non-sensitive content, retry handling, monitoring, and staging acceptance. | WP-01/WP-06/WP-07/WP-09 | Must | RQ-01, RQ-09, RQ-11, RQ-22 | LL-03, LL-14, LL-29, ACT-21 (Restore and verify email verification and real mail transport before staging or participant use), DEP-12 (Staging and production email delivery operations for registration alerts) | TBD | Implemented locally |
| LL-33 | Add a mobile-only fullscreen control across authenticated application screens, synchronize native fullscreen state, and provide an accessible unsupported-browser fallback. | WP-09 | Should | RQ-08 | LL-25, DEP-05 (Domain name availability and production URL), ACT-26 (Confirm staging HTTPS and enforce synthetic-data-only review until HTTPS is active) | TBD | Implemented locally |
| LL-34 | Reframe the public homepage as an organization-facing LeadLab Growth Series landing page with the approved value proposition, participant benefits, 42-week experience summary, Personal Leadership Project, Register CTA, and preserved login and workspace links. | WP-01 | Should | RQ-08 | CHG-31 (Reframe the public homepage as an organization-facing LeadLab Growth Series landing page), D-46 (Approve the public homepage value proposition and content boundary) | TBD | Implemented locally |
| LL-35 | Implement and verify per-user calendar timezone handling: store a valid IANA timezone on the user account, use browser detection only when no timezone is saved, allow profile override, use `Asia/Manila` (`GMT+8`) as the fallback, apply the effective timezone to calendar, dashboard, event forms, and reminder emails, and retain UTC storage and scheduling. | WP-01/WP-04/WP-06/WP-07/WP-09 | Should | RQ-14, RQ-08, RQ-10, RQ-11 | LL-11, LL-24, LL-25, LL-31 | TBD | Implemented locally |
| LL-37 | Automatically create one Lead Hub session linked to each new session video uploaded to the Lead Lab YouTube channel without manual link entry. Confirm which uploads qualify and whether imported sessions start as drafts or publish automatically. | WP-03 | TBD | Pending approval | LL-08 (Session fields), LL-09 (YouTube embedding and playback) | TBD | Proposed |
| LL-38 | Automatically generate one question per session based on the content of its video for the session's Q&A tab. | WP-03 | TBD | Pending approval | LL-09 (YouTube embedding and playback), LL-30 (Session Materials and Q&A tabs) | TBD | Proposed |

### Verified member administration review fixes

All three fixes passed the local automated acceptance checks for [#89 — Manage pending participant email verification](https://github.com/adventistasia/lead-lab/issues/89).

| Priority | Fix | Verified result |
|---|---|---|
| P2 | Store reset tokens by account ID and password version. Invalidate outstanding email-only links. | The migration clears old links and leaves the previous table available. The previous app issued and redeemed a fresh reset link against the migrated SQLite database with the schema left in place. A reset on the rollback image makes the earlier account-scoped link fail after redeploy. |
| P2 | Reject links from a previous owner of an email address. | The reassignment test rejects both a legacy token and an account-scoped token from a previous owner. The current owner can use a fresh link. |
| P3 | Skip queued admin alerts when the participant record is gone. | The database worker finishes an alert with the legacy payload without recording a failed job. The email runbook documents this behavior. |
| P3 | Return to the filtered Members list when the registration is gone. | Both **Delete registration** and **Resend verification email** preserve the filters and show a clear message. |

The PHP suite passed 246 tests on SQLite. Reset-link checks reject account-scoped links without a password version marker and links issued before a rollback-image password change. A separate SQLite run using the previous image's code confirmed it can issue and redeem a fresh link after migration; after returning to the updated image, the older scoped link was rejected and a fresh link worked. Apply both password reset migrations before using the fixes with the local server database.

## Status Reconciliation

As of 2026-09-08, `Implemented locally` marks work supported by current application source and recorded local automated or review evidence. It does not mean staging, participant, production, or launch acceptance is complete. `In progress` includes partial implementation or open acceptance evidence; `Not started` remains for work without current implementation evidence.

## Change Traceability

| Change | Applied baseline effect |
|---|---|
| CHG-02 (Add an administrator Classroom link and session recordings page) | Added RQ-20, LL-28, and the related feature and acceptance coverage. |
| CHG-13 (Replace invite-only or administrator-created participant onboarding with participant self-registration and administrator approval) | Replaced invitation-only participant onboarding with self-registration, pending access, administrator approval, revocation, restoration, and related testing. |
| CHG-14 (Temporarily bypass email verification and local verification-notification delivery in development) | Added a local-only bypass; staging and production must restore the verification gate and real mail transport. |
| CHG-16 (Add `Session Materials` and `Q&A` tabs to each session detail view) | Added RQ-21 and LL-30 for protected session materials, session-scoped Q&A, participant interaction, author controls, administrator moderation, and local acceptance testing. |
| CHG-17 (Defer the Gate 1 environment and ownership reassessment while the local core-functionality build is completed) | Changed delivery sequence only; Gate 1 remains required before staging and no schedule baseline is approved. |
| CHG-20 (Add the Lead Lab calendar event workflow) | Clarified LL-11 and the calendar portion of LL-15 for published administrator-created events, administrator edit/delete actions, and responsive calendar viewing under the existing RQ-14 (The application should provide a calendar with scheduled events) baseline. The event form does not include a meeting link. |
| CHG-26 (Add separate optional `Location` and `Live broadcast link` fields to Lead Lab calendar events) | Expanded LL-11 and the calendar portion of LL-15 with optional event location and live broadcast details, administrator create/edit behavior, authorized display, validation, persistence, and acceptance coverage. The live broadcast link presentation was corrected to meet readable contrast after screenshot review. |
| CHG-27 (Add event-level email reminders to Lead Lab calendar events) | Expanded RQ-14, LL-11, LL-15, LL-24, and LL-31 with default-enabled 3-day, 1-day, and 15-minute event reminders, administrator create/edit controls, active verified participant and administrator recipients, UTC scheduling, queue and mail delivery, retry and duplicate controls, and staging acceptance. |
| CHG-28 (Add a click-opened calendar event popup on `/calendar`) | Expanded RQ-14, LL-11, LL-15, LL-24, and LL-25 with popup event details, administrator-only Edit and Delete actions, participant action hiding, and desktop, mobile, accessibility, and role-specific acceptance evidence. |
| CHG-29 (Add queued participant registration alerts to all active administrators) | Added RQ-22 and LL-32 for queued registration alerts to active administrators, with non-sensitive content, recipient filtering, and staging delivery acceptance. |
| CHG-30 (Add a mobile-only fullscreen toggle to all authenticated application screens) | Added LL-33 for the mobile-only native fullscreen control, state synchronization, graceful fallback, and responsive acceptance coverage. |
| CHG-31 (Reframe the public homepage as an organization-facing LeadLab Growth Series landing page) | Added LL-34 for the approved public value proposition and content boundary, while preserving registration, login, and workspace routes. |
| CHG-38 (Expand protected supporting-material uploads to common document, presentation, text, and image formats) | Clarified RQ-07 and LL-10 for PDF, DOC, DOCX, TXT, PPT, PPTX, JPG, JPEG, PNG, and WEBP uploads up to 25 MB, while retaining private storage, authenticated downloads, and the existing single-material replacement behavior. Added format and size validation to LL-24 acceptance coverage. |
| CHG-44 (Add per-user calendar timezone handling with an Asia/Manila fallback) | Expanded RQ-14, LL-11, LL-24, LL-25, LL-31, and LL-35 with saved IANA timezone preferences, browser detection for missing values, profile override, `Asia/Manila` (`GMT+8`) fallback, recipient-local reminder content, and explicit UTC storage and scheduling. |
| CHG-42 (Rename the portal-facing brand from Lead Lab and LeadLab to Lead Hub) | Updated the portal-facing brand, visible logo, browser favicon, active documentation, runtime display defaults, user-facing messages, and related tests. Preserved program and role names, technical identifiers, URLs, domains, storage paths, package and repository identifiers, sender address, and production scope. |
| CHG-46 (Separate users by account state) | Expanded RQ-09, LL-14, LL-23, LL-24, and LL-25 with exclusive administrator account-state tabs, live pending counts, state-transition behavior, and responsive acceptance coverage. |
| CHG-47 (Add a support contact to the registration pending page) | Expanded RQ-01, LL-03, LL-24, and LL-25 with a secondary clickable `mailto:leadhub@ssd.org` support contact for pending users. |
| CHG-55 (Add a shared per-session Reflection tab) | Added RQ-23 and LL-36 for protected session reflections, one reflection per participant and session, shared read access, author controls, administrator deletion, validation, safe rendering, and responsive acceptance coverage. |

## Delivery Sequence

1. Complete the Gate 1 environment and ownership reassessment and confirm the deployment and operations path.
2. Complete the remaining product build scope, including community, courses/modules/lessons, and permission gaps.
3. Restore target-state email verification and confirm staging mail, queue, scheduler, and monitoring.
4. Obtain, load, and quality-check the September content.
5. Run security, responsive, feature, browser, and participant acceptance testing.
6. Obtain final acceptance or activate the SharePoint fallback.

## Conditional And Deferred Work

- `LL-19 (video protection decision and test)` remains conditional.
- `LL-20 (Microsoft 365 SSO decision)` remains conditional.
- RQ-19 exclusions remain outside the backlog.
- The feature freeze date is not baselined by this artifact.
- The WordPress-to-web-app platform decision requires separate governance reconciliation.
