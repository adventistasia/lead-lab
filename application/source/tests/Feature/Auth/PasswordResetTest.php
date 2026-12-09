<?php

namespace Tests\Feature\Auth;

use App\Http\Responses\PasswordResetLinkResponse;
use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Auth\Passwords\PasswordBrokerManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Laravel\Fortify\Features;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->skipUnlessFortifyHas(Features::resetPasswords());
    }

    public function test_reset_password_link_screen_can_be_rendered(): void
    {
        $response = $this->get(route('password.request'));

        $response->assertOk();
    }

    public function test_reset_password_link_request_uses_same_response_for_known_and_unknown_emails(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $knownResponse = $this->from(route('password.request'))->post(route('password.email'), [
            'email' => $user->email,
        ]);
        $unknownResponse = $this->from(route('password.request'))->post(route('password.email'), [
            'email' => 'unknown@example.com',
        ]);

        $knownResponse
            ->assertRedirect(route('password.request'))
            ->assertSessionHas('status', PasswordResetLinkResponse::MESSAGE)
            ->assertSessionMissing('errors');
        $unknownResponse
            ->assertRedirect(route('password.request'))
            ->assertSessionHas('status', PasswordResetLinkResponse::MESSAGE)
            ->assertSessionMissing('errors');

        Notification::assertSentTo($user, ResetPasswordNotification::class);
        Notification::assertSentTimes(ResetPasswordNotification::class, 1);
    }

    public function test_json_password_reset_link_requests_use_the_same_response_for_known_and_unknown_emails(): void
    {
        Notification::fake();

        $user = User::factory()->create();
        $expected = ['message' => PasswordResetLinkResponse::MESSAGE];

        $knownResponse = $this->postJson(route('password.email'), [
            'email' => $user->email,
        ]);
        $unknownResponse = $this->postJson(route('password.email'), [
            'email' => 'unknown@example.com',
        ]);

        $knownResponse->assertOk()->assertExactJson($expected);
        $unknownResponse->assertOk()->assertExactJson($expected);
        Notification::assertSentTimes(ResetPasswordNotification::class, 1);
    }

    public function test_all_known_account_states_can_request_and_reset_a_password(): void
    {
        Notification::fake();

        $states = [
            'active-participant' => [
                'role' => 'participant',
                'access_status' => User::ACCESS_ACTIVE,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            'active-administrator' => [
                'role' => 'admin',
                'access_status' => User::ACCESS_ACTIVE,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            'pending-participant' => [
                'role' => 'participant',
                'access_status' => User::ACCESS_PENDING,
                'is_active' => false,
                'email_verified_at' => null,
            ],
            'revoked-participant' => [
                'role' => 'participant',
                'access_status' => User::ACCESS_REVOKED,
                'is_active' => false,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($states as $label => $attributes) {
            $user = User::factory()->create($attributes);
            $resetPassword = "Reset-{$label}-Password1!";

            $this->from(route('password.request'))
                ->post(route('password.email'), ['email' => $user->email])
                ->assertSessionHas('status', PasswordResetLinkResponse::MESSAGE);

            Notification::assertSentTo($user, ResetPasswordNotification::class);

            $notification = Notification::sent($user, ResetPasswordNotification::class)->first();

            $this->post(route('password.update'), [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => $resetPassword,
                'password_confirmation' => $resetPassword,
            ])->assertRedirect(route('login'));

            $user->refresh();

            $this->assertTrue(Hash::check($resetPassword, $user->password));
            $this->assertSame($attributes['access_status'], $user->access_status);
            $this->assertSame($attributes['role'], $user->role);
            $this->assertSame($attributes['is_active'], $user->is_active);
            $this->assertSame(
                $attributes['email_verified_at'] !== null,
                $user->email_verified_at !== null,
            );
        }
    }

    public function test_reset_password_notification_has_branded_secure_content(): void
    {
        $user = User::factory()->create([
            'name' => 'Lead Hub Participant',
            'email' => 'participant@example.com',
        ]);

        $message = (new ResetPasswordNotification('reset-token'))->toMail($user);

        $this->assertSame('Reset your LEADHub password', $message->subject);
        $this->assertSame('Hello Lead Hub Participant,', $message->greeting);
        $this->assertContains(
            'We received a request to reset the password for your LEADHub account.',
            $message->introLines,
        );
        $this->assertSame('Reset password', $message->actionText);
        $this->assertStringContainsString('/reset-password/reset-token', $message->actionUrl);
        $this->assertContains(
            'This secure link expires in 60 minutes and can be used only once.',
            $message->outroLines,
        );
        $this->assertContains(
            'For your security, do not forward this email or share the reset link.',
            $message->outroLines,
        );
        $this->assertSame('LEADHub Support', $message->salutation);
        $rendered = (string) $message->render();

        $this->assertStringContainsString('LEADHub', $rendered);
        $this->assertStringNotContainsString('Lead Lab', $rendered);
    }

    public function test_reset_password_screen_can_be_rendered(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post(route('password.email'), ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPasswordNotification::class, function (ResetPasswordNotification $notification) {
            $response = $this->get(route('password.reset', $notification->token));

            $response->assertOk();

            return true;
        });
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post(route('password.email'), ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPasswordNotification::class, function (ResetPasswordNotification $notification) use ($user) {
            $rememberToken = $user->remember_token;

            $response = $this->post(route('password.update'), [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'New-password1!',
                'password_confirmation' => 'New-password1!',
            ]);

            $response
                ->assertSessionHasNoErrors()
                ->assertRedirect(route('login'));

            $this->assertTrue(Hash::check('New-password1!', $user->refresh()->password));
            $this->assertNotSame($rememberToken, $user->remember_token);
            $this->assertDatabaseHas('activity_logs', [
                'action' => 'password_reset',
                'subject_type' => User::class,
                'subject_id' => $user->id,
            ]);

            return true;
        });
    }

    public function test_password_cannot_be_reset_with_invalid_token(): void
    {
        $user = User::factory()->create();

        $response = $this->post(route('password.update'), [
            'token' => 'invalid-token',
            'email' => $user->email,
            'password' => 'Newpassword123!',
            'password_confirmation' => 'Newpassword123!',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_password_reset_token_expires(): void
    {
        $user = User::factory()->create();
        $token = Password::broker()->createToken($user);

        DB::table(config('auth.passwords.users.account_table'))
            ->where('user_id', $user->id)
            ->update([
                'created_at' => now()->subMinutes(
                    (int) config('auth.passwords.'.config('fortify.passwords').'.expire') + 1,
                ),
            ]);

        $response = $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'New-password1!',
            'password_confirmation' => 'New-password1!',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertTrue(Hash::check('password', $user->refresh()->password));
    }

    public function test_the_migration_invalidates_legacy_links_and_preserves_image_only_rollback(): void
    {
        $user = User::factory()->create();
        $legacyBroker = (new PasswordBrokerManager($this->app))->broker();
        $oldToken = $legacyBroker->createToken($user);
        $migration = require database_path('migrations/2026_12_09_000000_scope_password_reset_tokens_to_accounts.php');
        $migration->down();
        $migration->up();

        $this->assertDatabaseEmpty(config('auth.passwords.users.table'));
        $this->assertFalse($legacyBroker->tokenExists($user, $oldToken));

        // Switch to the previous image's broker without rolling back the migration.
        $this->app->instance('auth.password', new PasswordBrokerManager($this->app));
        Password::clearResolvedInstance('auth.password');
        Notification::fake();
        $this->post(route('password.email'), ['email' => $user->email])->assertSessionHas('status');
        $token = Notification::sent($user, ResetPasswordNotification::class)->sole()->token;
        $this->assertDatabaseHas(config('auth.passwords.users.table'), ['email' => $user->email]);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'New-password1!',
            'password_confirmation' => 'New-password1!',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('New-password1!', $user->refresh()->password));
        $this->assertDatabaseEmpty(config('auth.passwords.users.table'));
    }

    public function test_a_reassigned_email_cannot_inherit_a_legacy_or_account_scoped_reset_link(): void
    {
        $original = User::factory()->create();
        $newOwner = User::factory()->create();
        $address = $original->email;
        $legacyBroker = (new PasswordBrokerManager($this->app))->broker();
        $legacyToken = $legacyBroker->createToken($original);

        $original->update(['email' => 'first-new-address@example.test']);
        $newOwner->update(['email' => $address]);

        $migration = require database_path('migrations/2026_12_09_000000_scope_password_reset_tokens_to_accounts.php');
        $migration->down();
        $migration->up();
        $this->assertDatabaseEmpty(config('auth.passwords.users.table'));

        $reset = [
            'email' => $address,
            'password' => 'New-password1!',
            'password_confirmation' => 'New-password1!',
        ];

        $this->post(route('password.update'), $reset + ['token' => $legacyToken])
            ->assertSessionHasErrors('email');

        $newOwnerToken = Password::broker()->createToken($newOwner);
        $newOwner->update(['email' => 'second-new-address@example.test']);
        $original->update(['email' => $address]);

        $this->post(route('password.update'), $reset + ['token' => $newOwnerToken])
            ->assertSessionHasErrors('email');
        $this->assertTrue(Hash::check('password', $original->refresh()->password));
        $this->assertTrue(Hash::check('password', $newOwner->refresh()->password));

        $currentToken = Password::broker()->createToken($original);
        $this->post(route('password.update'), $reset + ['token' => $currentToken])
            ->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('New-password1!', $original->refresh()->password));
    }

    public function test_late_token_issuance_for_a_deleted_account_cannot_affect_its_replacement(): void
    {
        $original = User::factory()->unverified()->create();
        $original->delete();
        $replacement = User::factory()->create(['email' => $original->email]);
        $replacementToken = Password::broker()->createToken($replacement);
        $lateToken = Password::broker()->createToken($original);

        $reset = [
            'email' => $replacement->email,
            'password' => 'New-password1!',
            'password_confirmation' => 'New-password1!',
        ];

        $this->post(route('password.update'), $reset + ['token' => $lateToken])
            ->assertSessionHasErrors('email');
        $this->assertTrue(Hash::check('password', $replacement->refresh()->password));

        $this->post(route('password.update'), $reset + ['token' => $replacementToken])
            ->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('New-password1!', $replacement->refresh()->password));
    }

    public function test_password_reset_token_can_only_be_used_once(): void
    {
        $user = User::factory()->create();
        $token = Password::broker()->createToken($user);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'New-password1!',
            'password_confirmation' => 'New-password1!',
        ])->assertRedirect(route('login'));

        $response = $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'Another-password1!',
            'password_confirmation' => 'Another-password1!',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertTrue(Hash::check('New-password1!', $user->refresh()->password));
    }

    public function test_password_reset_requires_matching_password_confirmation(): void
    {
        $user = User::factory()->create();
        $token = Password::broker()->createToken($user);

        $response = $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'New-password1!',
            'password_confirmation' => 'Different-password1!',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertTrue(Hash::check('password', $user->refresh()->password));
    }

    public function test_password_reset_invalidates_database_sessions_and_logs_without_sensitive_data(): void
    {
        config(['session.driver' => 'database']);

        $user = User::factory()->create();
        $sessionTable = (string) config('session.table', 'sessions');

        DB::table($sessionTable)->insert([
            'id' => 'password-reset-session-one',
            'user_id' => $user->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Password reset test',
            'payload' => base64_encode('test-session'),
            'last_activity' => now()->timestamp,
        ]);

        $token = Password::broker()->createToken($user);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'New-password1!',
            'password_confirmation' => 'New-password1!',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseMissing($sessionTable, ['user_id' => $user->id]);

        $activity = DB::table('activity_logs')
            ->where('action', 'password_reset')
            ->where('subject_id', $user->id)
            ->first();

        $this->assertNotNull($activity);
        $metadata = json_decode((string) $activity->metadata, true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame(['source' => 'password_recovery'], $metadata);
        $this->assertStringNotContainsString($token, (string) $activity->metadata);
        $this->assertStringNotContainsString('New-password1!', (string) $activity->metadata);
    }

    public function test_reset_password_link_requests_are_throttled_without_revealing_status(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => $user->email])
            ->assertSessionHas('status', PasswordResetLinkResponse::MESSAGE);

        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => $user->email])
            ->assertSessionHas('status', PasswordResetLinkResponse::MESSAGE);

        Notification::assertSentToTimes($user, ResetPasswordNotification::class, 1);
    }
}
