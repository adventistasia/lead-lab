<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\CalendarEvent;
use App\Models\LearningResource;
use App\Models\LearningSession;
use App\Models\SessionAnswer;
use App\Models\SessionQuestion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class UserActivityTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_login_and_logout_are_attributed_to_the_user(): void
    {
        $user = User::factory()->create(['password' => bcrypt('password')]);

        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])->assertRedirect();
        $this->assertDatabaseHas('activity_logs', ['actor_id' => $user->id, 'action' => 'signed_in']);

        $this->post(route('logout'))->assertRedirect();
        $this->assertDatabaseHas('activity_logs', ['actor_id' => $user->id, 'action' => 'signed_out']);
    }

    public function test_profile_logs_only_changed_field_names(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'New Name', 'email' => $user->email,
        ])->assertRedirect();

        $log = ActivityLog::query()->where('action', 'profile_updated')->firstOrFail();
        $this->assertSame(['fields' => ['name']], $log->metadata);
        $this->assertSame($user->id, $log->actor_id);

        $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'New Name', 'email' => $user->email,
        ])->assertRedirect();
        $this->assertSame(1, ActivityLog::query()->where('action', 'profile_updated')->count());
    }

    public function test_learning_and_announcement_views_ignore_prefetch_and_denied_requests(): void
    {
        $user = User::factory()->create();
        $session = LearningSession::factory()->create(['is_published' => true]);
        $draft = LearningSession::factory()->create(['is_published' => false]);
        $announcement = Announcement::factory()->create(['status' => Announcement::STATUS_PUBLISHED, 'published_at' => now()]);

        $this->actingAs($user)->withHeader('Purpose', 'prefetch')
            ->get(route('sessions.show', $session))->assertOk();
        $this->assertDatabaseMissing('activity_logs', ['actor_id' => $user->id, 'action' => 'session_viewed']);
        $this->withoutHeader('Purpose');
        $this->actingAs($user)->get(route('sessions.show', $draft))->assertNotFound();
        $this->actingAs($user)->get(route('sessions.show', $session))->assertOk();

        $this->actingAs($user)->withHeader('Purpose', 'prefetch')
            ->get(route('announcements.show', $announcement))->assertOk();
        $this->assertDatabaseMissing('activity_logs', ['actor_id' => $user->id, 'action' => 'announcement_viewed']);
        $this->withoutHeader('Purpose');
        $this->actingAs($user)->get(route('announcements.show', $announcement))->assertOk();

        $this->assertSame(1, ActivityLog::query()->where('actor_id', $user->id)->where('action', 'session_viewed')->where('subject_id', $session->id)->count());
        $this->assertSame(1, ActivityLog::query()->where('actor_id', $user->id)->where('action', 'announcement_viewed')->where('subject_id', $announcement->id)->count());
    }

    public function test_material_request_is_logged_only_after_access_and_file_checks(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $session = LearningSession::factory()->create(['is_published' => true]);
        $resource = LearningResource::create([
            'learning_session_id' => $session->id,
            'title' => 'notes.txt',
            'stored_path' => 'resources/notes.txt',
            'mime_type' => 'text/plain',
            'size' => 5,
        ]);

        $this->actingAs($user)->get(route('resources.download', $resource))->assertNotFound();
        $this->assertDatabaseMissing('activity_logs', ['action' => 'resource_download_requested']);
        Storage::disk('local')->put('resources/notes.txt', 'notes');
        $this->actingAs($user)->get(route('resources.download', $resource))->assertOk();
        $this->assertDatabaseHas('activity_logs', ['actor_id' => $user->id, 'action' => 'resource_download_requested', 'subject_id' => $resource->id]);
    }

    public function test_question_answer_and_vote_actions_have_one_event_each(): void
    {
        $user = User::factory()->create();
        $session = LearningSession::factory()->create(['is_published' => true]);
        $sessionUrl = route('sessions.show', $session);
        $this->actingAs($user)->get($sessionUrl)->assertOk();

        $this->from($sessionUrl)->followingRedirects()->actingAs($user)
            ->post(route('sessions.questions.store', $session), ['title' => 'What next?'])
            ->assertOk();
        $question = SessionQuestion::query()->firstOrFail();
        $this->from($sessionUrl)->followingRedirects()->actingAs($user)
            ->post(route('questions.answers.store', $question), ['body' => 'Try this.'])
            ->assertOk();
        $answer = SessionAnswer::query()->firstOrFail();
        $this->from($sessionUrl)->followingRedirects()->actingAs($user)
            ->post(route('questions.vote', $question))->assertOk();
        $this->from($sessionUrl)->followingRedirects()->actingAs($user)
            ->post(route('questions.vote', $question))->assertOk();
        $this->from($sessionUrl)->followingRedirects()->actingAs($user)
            ->post(route('answers.vote', $answer))->assertOk();
        $this->from($sessionUrl)->followingRedirects()->actingAs($user)
            ->post(route('answers.vote', $answer))->assertOk();

        foreach (['qna_question_created', 'qna_answer_created', 'qna_question_vote_added', 'qna_question_vote_removed', 'qna_answer_vote_added', 'qna_answer_vote_removed'] as $action) {
            $this->assertSame(1, ActivityLog::query()->where('action', $action)->where('actor_id', $user->id)->count());
        }

        $this->assertSame(1, ActivityLog::query()->where('action', 'session_viewed')->count());
        $this->actingAs($user)->get($sessionUrl)->assertOk();
        $this->assertSame(2, ActivityLog::query()->where('action', 'session_viewed')->count());
    }

    public function test_successful_qna_action_redirect_does_not_add_a_session_view(): void
    {
        $user = User::factory()->create();
        $session = LearningSession::factory()->create(['is_published' => true]);
        $sessionUrl = route('sessions.show', $session);

        $this->actingAs($user)->get($sessionUrl)->assertOk();
        $this->assertSame(1, ActivityLog::query()->where('action', 'session_viewed')->count());

        $this->from($sessionUrl)->followingRedirects()->actingAs($user)
            ->post(route('sessions.questions.store', $session), ['title' => 'What next?'])
            ->assertOk();

        $this->assertSame(1, ActivityLog::query()->where('action', 'session_viewed')->count());
        $this->assertSame(1, ActivityLog::query()->where('action', 'qna_question_created')->count());

        $this->actingAs($user)->get($sessionUrl)->assertOk();
        $this->assertSame(2, ActivityLog::query()->where('action', 'session_viewed')->count());
    }

    public function test_failed_qna_action_redirect_does_not_add_a_session_view(): void
    {
        $user = User::factory()->create();
        $session = LearningSession::factory()->create(['is_published' => true]);
        $sessionUrl = route('sessions.show', $session);

        $this->from($sessionUrl)->followingRedirects()->actingAs($user)
            ->post(route('sessions.questions.store', $session), ['title' => ''])
            ->assertOk();

        $this->assertSame(0, ActivityLog::query()->where('action', 'session_viewed')->count());
        $this->assertSame(0, ActivityLog::query()->where('action', 'qna_question_created')->count());

        $this->actingAs($user)->get($sessionUrl)->assertOk();
        $this->assertSame(1, ActivityLog::query()->where('action', 'session_viewed')->count());
    }

    public function test_reflection_action_redirects_do_not_add_a_session_view(): void
    {
        $user = User::factory()->create();
        $session = LearningSession::factory()->create(['is_published' => true]);
        $sessionUrl = route('sessions.show', $session);

        $this->actingAs($user)->get($sessionUrl)->assertOk();
        $this->assertSame(1, ActivityLog::query()->where('action', 'session_viewed')->count());

        $this->from($sessionUrl)->followingRedirects()->actingAs($user)
            ->post(route('sessions.reflections.store', $session), ['body' => 'A useful reflection.'])
            ->assertOk();

        $reflection = $session->reflections()->where('user_id', $user->id)->firstOrFail();

        $this->from($sessionUrl)->followingRedirects()->actingAs($user)
            ->patch(route('sessions.reflections.update', [$session, $reflection]), [
                'body' => 'An updated reflection.',
            ])
            ->assertOk();

        $this->from($sessionUrl)->followingRedirects()->actingAs($user)
            ->delete(route('sessions.reflections.destroy', [$session, $reflection]))
            ->assertOk();

        $this->assertSame(1, ActivityLog::query()->where('action', 'session_viewed')->count());

        $this->actingAs($user)->get($sessionUrl)->assertOk();
        $this->assertSame(2, ActivityLog::query()->where('action', 'session_viewed')->count());
    }

    public function test_failed_reflection_action_redirect_does_not_add_a_session_view(): void
    {
        $user = User::factory()->create();
        $session = LearningSession::factory()->create(['is_published' => true]);
        $sessionUrl = route('sessions.show', $session);

        $this->from($sessionUrl)->followingRedirects()->actingAs($user)
            ->post(route('sessions.reflections.store', $session), ['body' => ''])
            ->assertOk();

        $this->assertSame(0, ActivityLog::query()->where('action', 'session_viewed')->count());

        $this->actingAs($user)->get($sessionUrl)->assertOk();
        $this->assertSame(1, ActivityLog::query()->where('action', 'session_viewed')->count());
    }

    public function test_session_edit_redirects_do_not_add_a_session_view(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $session = LearningSession::factory()->create(['is_published' => false]);
        $sessionUrl = route('sessions.show', [$session, 'tab' => 'q-and-a']);
        $updateUrl = route('admin.sessions.update', [
            $session,
            'return_to' => 'session',
            'tab' => 'q-and-a',
        ]);
        $views = ActivityLog::query()
            ->where('actor_id', $admin->id)
            ->where('subject_id', $session->id)
            ->where('action', 'session_viewed');

        $this->actingAs($admin)->get($sessionUrl)->assertOk();
        $this->assertSame(1, $views->count());

        $this->from($sessionUrl)->followingRedirects()
            ->patch($updateUrl, ['title' => 'Updated session'])
            ->assertOk()
            ->assertSessionHasNoErrors();
        $this->assertSame('Updated session', $session->fresh()->title);
        $this->assertSame(1, $views->count());

        $this->from($sessionUrl)->followingRedirects()
            ->patch($updateUrl, ['title' => ''])
            ->assertOk()
            ->assertInertia(fn (Assert $assert) => $assert
                ->component('sessions/show')
                ->has('errors.title'),
            );
        $this->assertSame(1, $views->count());

        $this->get($sessionUrl)->assertOk();
        $this->assertSame(2, $views->count());
    }

    public function test_calendar_edit_redirect_does_not_add_a_calendar_view(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $event = CalendarEvent::factory()->create();
        $calendarUrl = route('calendar');

        $this->actingAs($admin)->get($calendarUrl)->assertOk();
        $this->assertSame(1, ActivityLog::query()->where('action', 'calendar_viewed')->count());

        $this->from($calendarUrl)->followingRedirects()->actingAs($admin)
            ->patch(route('admin.calendar-events.update', [
                'calendarEvent' => $event,
                'return_to' => 'calendar',
            ]), [
                'title' => 'Updated event',
                'starts_at' => '2026-09-30T10:00',
                'ends_at' => '2026-09-30T11:00',
                'description' => 'Updated details.',
            ])
            ->assertOk();

        $this->assertSame(1, ActivityLog::query()->where('action', 'calendar_viewed')->count());
        $this->assertSame(1, ActivityLog::query()->where('action', 'calendar_event_updated')->count());

        $this->actingAs($admin)->get($calendarUrl)->assertOk();
        $this->assertSame(2, ActivityLog::query()->where('action', 'calendar_viewed')->count());
    }

    public function test_participant_edits_and_deletions_are_attributed_once_and_denied_edits_are_not_logged(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $session = LearningSession::factory()->create(['is_published' => true]);
        $sessionUrl = route('sessions.show', $session);
        $question = $session->questions()->create(['user_id' => $user->id, 'title' => 'Question']);
        $answer = $question->answers()->create(['user_id' => $user->id, 'body' => 'Answer']);

        $this->actingAs($user)->get($sessionUrl)->assertOk();
        $this->actingAs($other)->patch(route('sessions.questions.update', [$session, $question]), ['title' => 'No'])->assertForbidden();
        $this->from($sessionUrl)->followingRedirects()->actingAs($user)
            ->patch(route('sessions.questions.update', [$session, $question]), ['title' => 'Updated'])
            ->assertOk();
        $this->from($sessionUrl)->followingRedirects()->actingAs($user)
            ->patch(route('questions.answers.update', [$question, $answer]), ['body' => 'Updated'])
            ->assertOk();
        $this->from($sessionUrl)->followingRedirects()->actingAs($user)
            ->delete(route('questions.answers.destroy', [$question, $answer]))
            ->assertOk();
        $this->from($sessionUrl)->followingRedirects()->actingAs($user)
            ->delete(route('sessions.questions.destroy', [$session, $question]))
            ->assertOk();

        foreach (['qna_question_updated', 'qna_answer_updated', 'qna_answer_deleted', 'qna_question_deleted'] as $action) {
            $this->assertSame(1, ActivityLog::query()->where('action', $action)->where('actor_id', $user->id)->count());
        }
        $this->assertSame(0, ActivityLog::query()->where('actor_id', $other->id)->count());
        $this->assertSame(1, ActivityLog::query()->where('action', 'session_viewed')->count());
    }

    public function test_calendar_records_real_views_event_open_and_broadcast_click_only(): void
    {
        $user = User::factory()->create();
        $event = CalendarEvent::factory()->create(['live_broadcast_url' => 'https://example.com/live']);
        $this->actingAs($user)->withHeader('Purpose', 'prefetch')->get(route('calendar'))->assertOk();
        $this->assertDatabaseMissing('activity_logs', ['actor_id' => $user->id, 'action' => 'calendar_viewed']);
        $this->withoutHeader('Purpose');
        $this->actingAs($user)->get(route('calendar', ['month' => '2026-09']))->assertOk();
        $this->actingAs($user)->post(route('calendar.events.view', $event))->assertNoContent();
        $this->actingAs($user)->get(route('calendar.events.broadcast', $event))->assertRedirect('https://example.com/live');
        $this->assertSame(1, ActivityLog::query()->where('actor_id', $user->id)->where('action', 'calendar_viewed')->count());
        $this->assertDatabaseHas('activity_logs', ['actor_id' => $user->id, 'action' => 'calendar_event_viewed', 'subject_id' => $event->id]);
        $this->assertDatabaseHas('activity_logs', ['actor_id' => $user->id, 'action' => 'calendar_broadcast_clicked', 'subject_id' => $event->id]);
        $this->get(route('calendar.events.broadcast', 999999))->assertNotFound();
        $noLink = CalendarEvent::factory()->create(['live_broadcast_url' => null]);
        $this->get(route('calendar.events.broadcast', $noLink))->assertNotFound();
        $this->assertDatabaseMissing('activity_logs', ['action' => 'calendar_broadcast_clicked', 'subject_id' => $noLink->id]);
    }
}
