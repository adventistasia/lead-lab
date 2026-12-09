<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Auth\Passwords\PasswordBrokerManager;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Schema;
use Inertia\Testing\AssertableInertia as Assert;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class AdminMemberVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['fortify.require_email_verification' => true]);
    }

    public function test_both_stale_actions_return_to_the_filtered_members_list(): void
    {
        Notification::fake();
        $admin = User::factory()->create(['role' => 'admin']);
        $participant = $this->pendingParticipant(['name' => 'Stale Participant']);
        $participant->delete();

        $filters = ['state' => 'pending-email-verification', 'search' => 'Stale'];
        $parameters = ['user' => $participant->id] + $filters;
        $members = route('admin.members.index', $filters);
        $message = 'This participant is no longer awaiting email verification.';

        $this->actingAs($admin)
            ->post(route('admin.members.resend-verification', $parameters), [
                'email' => $participant->email,
            ])
            ->assertRedirect($members)
            ->assertInertiaFlash('toast.type', 'error')
            ->assertInertiaFlash('toast.message', $message);

        $this->delete(route('admin.members.delete-registration', $parameters))
            ->assertRedirect($members)
            ->assertInertiaFlash('toast.type', 'error')
            ->assertInertiaFlash('toast.message', $message);

        Notification::assertNothingSent();
    }

    public function test_admin_can_delete_a_pending_registration_and_the_participant_can_register_again(): void
    {
        Notification::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $participant = $this->pendingParticipant();
        $members = route('admin.members.index', ['state' => 'pending-email-verification']);

        $this->actingAs($admin)
            ->from($members)
            ->delete(route('admin.members.delete-registration', $participant), [
                'email' => $participant->email,
            ])
            ->assertRedirect($members)
            ->assertInertiaFlash('toast.message', 'Pending registration deleted.');

        $this->assertModelMissing($participant);
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'pending_registration_deleted',
            'actor_id' => $admin->id,
            'subject_type' => User::class,
            'subject_id' => $participant->id,
        ]);
        $this->get(route('admin.activity-logs.index', ['action' => 'pending_registration_deleted']))
            ->assertInertia(fn (Assert $page) => $page
                ->has('logs.data', 1)
                ->where('logs.data.0.action_label', 'Pending registration deleted')
                ->where('logs.data.0.actor.name', $admin->name)
                ->where('logs.data.0.subject.id', $participant->id)
                ->where('logs.data.0.subject.available', false)
                ->where('actions', fn ($actions) => collect($actions)->contains([
                    'value' => 'pending_registration_deleted',
                    'label' => 'Pending registration deleted',
                ]))
            );
        $this->get($members)->assertInertia(fn (Assert $page) => $page
            ->has('members.data', 0)
            ->where('counts.pending-email-verification', 0)
        );

        Auth::logout();
        $this->post(route('register.store'), [
            'name' => $participant->name,
            'email' => 'correct@example.com',
            'password' => 'Password1!',
            'password_confirmation' => 'Password1!',
        ])->assertRedirect(route('registration.pending', absolute: false));

        $this->assertDatabaseHas('users', [
            'email' => 'correct@example.com',
            'access_status' => User::ACCESS_PENDING,
            'email_verified_at' => null,
        ]);
    }

    public function test_deleting_the_only_registration_on_page_two_returns_to_page_one_with_both_filters(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->unverified()->count(10)->create([
            'name' => 'A Filtered Participant',
            'access_status' => User::ACCESS_PENDING,
            'is_active' => false,
        ]);
        $participant = $this->pendingParticipant(['name' => 'Z Filtered Participant']);
        $this->pendingParticipant(['name' => 'Unrelated']);
        $this->pendingParticipant(['name' => 'Verified Filtered Participant', 'email_verified_at' => now()]);
        $filters = ['state' => 'pending-email-verification', 'search' => 'Filtered Participant'];
        $pageOne = route('admin.members.index', $filters);
        $pageTwo = route('admin.members.index', $filters + ['page' => 2]);

        $this->actingAs($admin)->get($pageTwo)->assertInertia(fn (Assert $page) => $page
            ->has('members.data', 1)
            ->where('members.data.0.id', $participant->id)
        );

        $this->from($pageTwo)
            ->delete(route('admin.members.delete-registration', ['user' => $participant] + $filters), [
                'email' => $participant->email,
            ])
            ->assertRedirect($pageOne);

        $this->get($pageOne)->assertInertia(fn (Assert $page) => $page
            ->where('filters.state', $filters['state'])
            ->where('filters.search', $filters['search'])
            ->where('members.current_page', 1)
            ->where('members.total', 10)
            ->has('members.data', 10)
        );
    }

    public function test_a_deleted_registrations_reset_link_cannot_reset_a_new_account_with_the_same_email(): void
    {
        Notification::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $participant = $this->pendingParticipant();
        $legacyBroker = (new PasswordBrokerManager($this->app))->broker();
        $legacyToken = $legacyBroker->createToken($participant);

        $this->post(route('password.email'), ['email' => $participant->email])
            ->assertSessionHasNoErrors();
        $reset = Notification::sent($participant, ResetPasswordNotification::class)->sole();

        $this->actingAs($admin)
            ->delete(route('admin.members.delete-registration', $participant), [
                'email' => $participant->email,
            ])
            ->assertInertiaFlash('toast.message', 'Pending registration deleted.');
        $this->assertFalse($legacyBroker->tokenExists($participant, $legacyToken));

        Auth::logout();
        $this->post(route('register.store'), [
            'name' => 'Replacement Participant',
            'email' => $participant->email,
            'password' => 'Password1!',
            'password_confirmation' => 'Password1!',
        ])->assertRedirect(route('registration.pending', absolute: false));

        $replacement = User::query()->where('email', $participant->email)->sole();
        $this->assertNotSame($participant->id, $replacement->id);
        $this->assertFalse($legacyBroker->tokenExists($replacement, $legacyToken));
        $passwordHash = $replacement->password;

        Auth::logout();
        $this->post(route('password.update'), [
            'token' => $reset->token,
            'email' => $replacement->email,
            'password' => 'ChangedPassword1!',
            'password_confirmation' => 'ChangedPassword1!',
        ])->assertSessionHasErrors('email');

        $this->assertSame($passwordHash, $replacement->refresh()->password);
    }

    public function test_admin_cannot_delete_a_registration_after_its_email_changes(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $participant = $this->pendingParticipant();
        $confirmedEmail = $participant->email;
        Password::broker()->createToken($participant);
        $participant->update(['email' => 'corrected@example.com']);

        $this->actingAs($admin)
            ->delete(route('admin.members.delete-registration', $participant), [
                'email' => $confirmedEmail,
            ])
            ->assertSessionHasErrors('registration');

        $this->assertModelExists($participant);
        $this->assertDatabaseHas('users', [
            'id' => $participant->id,
            'email' => 'corrected@example.com',
        ]);
        $this->assertDatabaseHas(config('auth.passwords.users.account_table'), [
            'user_id' => $participant->id,
            'email' => $confirmedEmail,
        ]);
        $this->assertDatabaseMissing('activity_logs', [
            'action' => 'pending_registration_deleted',
            'subject_id' => $participant->id,
        ]);
    }

    public function test_admin_cannot_delete_a_registration_after_a_case_only_email_change(): void
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            Schema::table('users', function (Blueprint $table): void {
                $table->string('email')->collation('nocase')->change();
            });
        }

        $admin = User::factory()->create(['role' => 'admin']);
        $participant = $this->pendingParticipant(['email' => 'pending@example.test']);
        $confirmedEmail = $participant->email;
        Password::broker()->createToken($participant);
        $participant->update(['email' => 'PENDING@example.test']);

        $this->assertTrue(User::query()
            ->whereKey($participant->id)
            ->where('email', $confirmedEmail)
            ->exists());

        $this->actingAs($admin)
            ->delete(route('admin.members.delete-registration', $participant), [
                'email' => $confirmedEmail,
            ])
            ->assertSessionHasErrors('registration');

        $this->assertModelExists($participant);
        $this->assertDatabaseHas('users', [
            'id' => $participant->id,
            'email' => 'PENDING@example.test',
        ]);
        $this->assertDatabaseHas(config('auth.passwords.users.account_table'), [
            'user_id' => $participant->id,
            'email' => $confirmedEmail,
        ]);
        $this->assertDatabaseMissing('activity_logs', [
            'action' => 'pending_registration_deleted',
            'subject_id' => $participant->id,
        ]);
    }

    public function test_worker_discards_a_queued_admin_alert_after_its_pending_registration_is_deleted(): void
    {
        config(['queue.default' => 'database']);

        $admin = User::factory()->create(['role' => 'admin']);
        $email = 'queued-registration@example.com';
        $this->post(route('register.store'), [
            'name' => 'Queued Registration',
            'email' => $email,
            'password' => 'Password1!',
            'password_confirmation' => 'Password1!',
        ])->assertRedirect(route('registration.pending', absolute: false));

        $participant = User::query()->where('email', $email)->sole();
        $this->assertDatabaseCount('jobs', 1);

        $this->actingAs($admin)
            ->delete(route('admin.members.delete-registration', $participant), [
                'email' => $participant->email,
            ])
            ->assertInertiaFlash('toast.message', 'Pending registration deleted.');

        $this->artisan('queue:work', ['connection' => 'database', '--once' => true])
            ->assertSuccessful();
        $this->assertDatabaseCount('jobs', 0);
        $this->assertDatabaseCount('failed_jobs', 0);
    }

    public function test_admin_can_resend_verification_and_the_participant_can_use_the_new_link(): void
    {
        Notification::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $participant = $this->pendingParticipant();
        $members = route('admin.members.index', ['state' => 'pending-email-verification']);

        $this->actingAs($admin)
            ->from($members)
            ->post(route('admin.members.resend-verification', $participant), [
                'email' => $participant->email,
            ])
            ->assertRedirect($members)
            ->assertInertiaFlash('toast.message', 'Verification email sent.');

        $this->assertNull($participant->refresh()->email_verified_at);
        $this->assertTrue($participant->isPending());
        Notification::assertSentToTimes($participant, VerifyEmail::class, 1);
        $notification = Notification::sent($participant, VerifyEmail::class)->sole();
        $link = $notification->toMail($participant)->actionUrl;

        $this->actingAs($participant)->get($link)
            ->assertRedirect(route('dashboard').'?verified=1');

        $this->assertTrue($participant->refresh()->hasVerifiedEmail());
        $this->assertTrue($participant->isPending());

        $this->actingAs($admin)
            ->delete(route('admin.members.delete-registration', $participant), [
                'email' => $participant->email,
            ])
            ->assertSessionHasErrors('registration');
        $this->post(route('admin.members.resend-verification', $participant), [
            'email' => $participant->email,
        ])
            ->assertInertiaFlash('toast.type', 'error');

        $this->assertModelExists($participant);
        Notification::assertSentToTimes($participant, VerifyEmail::class, 1);
    }

    public function test_resend_rejects_an_email_that_changed_since_the_members_list_loaded(): void
    {
        Notification::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $participant = $this->pendingParticipant();
        $reviewedEmail = $participant->email;
        $participant->update(['email' => 'updated@example.test']);
        $members = route('admin.members.index', [
            'state' => 'pending-email-verification',
            'search' => $participant->name,
        ]);
        $resend = route('admin.members.resend-verification', [
            'user' => $participant->id,
            'state' => 'pending-email-verification',
            'search' => $participant->name,
        ]);

        $this->actingAs($admin)
            ->from($members)
            ->post($resend, [
                'email' => $reviewedEmail,
            ])
            ->assertRedirect($members)
            ->assertInertiaFlash('toast.type', 'error')
            ->assertInertiaFlash('toast.message', 'The participant email changed. Review the updated address before resending.');

        Notification::assertNothingSent();
        $this->assertDatabaseHas('users', [
            'id' => $participant->id,
            'email' => 'updated@example.test',
            'email_verified_at' => null,
        ]);

        $this->get($members)->assertInertia(fn (Assert $page) => $page
            ->where('filters.search', $participant->name)
            ->where('members.data.0.id', $participant->id)
            ->where('members.data.0.email', 'updated@example.test')
        );
    }

    public function test_a_mail_transport_failure_is_reported_and_an_admin_can_retry(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $participant = $this->pendingParticipant();
        $members = route('admin.members.index', ['state' => 'pending-email-verification']);
        $resend = route('admin.members.resend-verification', $participant);
        $email = ['email' => $participant->email];

        Notification::shouldReceive('send')->once()->andThrow(new TransportException('SMTP unavailable'));

        $this->actingAs($admin)->from($members)->post($resend, $email)
            ->assertRedirect($members)
            ->assertInertiaFlash('toast.type', 'error')
            ->assertInertiaFlash('toast.message', 'Could not send the verification email. Please try again.');

        Notification::fake();

        $this->post($resend, $email)
            ->assertInertiaFlash('toast.message', 'Verification email sent.');

        Notification::assertSentToTimes($participant, VerifyEmail::class, 1);
        $this->assertFalse($participant->refresh()->hasVerifiedEmail());
    }

    public function test_member_verification_actions_require_admin_access_and_an_eligible_registration(): void
    {
        Notification::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $participant = $this->pendingParticipant();
        $this->actingAs(User::factory()->create());
        $this->delete(route('admin.members.delete-registration', $participant))->assertForbidden();
        $this->post(route('admin.members.resend-verification', $participant), [
            'email' => $participant->email,
        ])->assertForbidden();

        $this->actingAs($admin);
        $ineligible = [
            $this->pendingParticipant(['email_verified_at' => now()]),
            $this->pendingParticipant(['role' => 'admin']),
            $this->pendingParticipant(['access_status' => User::ACCESS_REVOKED]),
            $this->pendingParticipant(['access_status' => User::ACCESS_ACTIVE, 'is_active' => true]),
        ];

        foreach ($ineligible as $member) {
            $this->delete(route('admin.members.delete-registration', $member), [
                'email' => $member->email,
            ])
                ->assertSessionHasErrors('registration');
            $this->post(route('admin.members.resend-verification', $member), [
                'email' => $member->email,
            ])
                ->assertInertiaFlash('toast.type', 'error');
            $this->assertModelExists($member);
        }

        config(['fortify.require_email_verification' => false]);
        $this->delete(route('admin.members.delete-registration', $participant), [
            'email' => $participant->email,
        ])
            ->assertSessionHasErrors('registration');
        $this->post(route('admin.members.resend-verification', $participant), [
            'email' => $participant->email,
        ])
            ->assertInertiaFlash('toast.type', 'error');
        $this->assertModelExists($participant);
        Notification::assertNothingSent();
        $this->assertDatabaseMissing('activity_logs', ['action' => 'pending_registration_deleted']);
    }

    /** @param array<string, mixed> $attributes */
    private function pendingParticipant(array $attributes = []): User
    {
        return User::factory()->unverified()->create(array_replace([
            'access_status' => User::ACCESS_PENDING,
            'is_active' => false,
        ], $attributes));
    }
}
