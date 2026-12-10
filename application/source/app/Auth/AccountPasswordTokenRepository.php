<?php

namespace App\Auth;

use App\Models\User;
use Illuminate\Auth\Passwords\DatabaseTokenRepository;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Database\Query\Builder;
use InvalidArgumentException;
use SensitiveParameter;

class AccountPasswordTokenRepository extends DatabaseTokenRepository
{
    public function create(CanResetPassword $user): string
    {
        $token = $this->createNewToken();
        $payload = $this->getPayload($user->getEmailForPasswordReset(), $token);
        $payload['user_id'] = $this->userId($user);
        $payload['password_version'] = $this->passwordVersion($user);

        $this->getTable()->upsert($payload, ['user_id'], ['email', 'token', 'created_at', 'password_version']);

        return $token;
    }

    protected function deleteExisting(CanResetPassword $user): int
    {
        return $this->getTable()->where('user_id', $this->userId($user))->delete();
    }

    public function exists(CanResetPassword $user, #[SensitiveParameter] $token): bool
    {
        $record = $this->currentAccountToken($user)->first();

        return $record !== null
            && hash_equals($this->passwordVersion($user), $record->password_version ?? '')
            && ! $this->tokenExpired($record->created_at)
            && $this->hasher->check($token, $record->token);
    }

    public function recentlyCreatedToken(CanResetPassword $user): bool
    {
        $record = $this->currentAccountToken($user)->first();

        return $record !== null
            && hash_equals($this->passwordVersion($user), $record->password_version ?? '')
            && $this->tokenRecentlyCreated($record->created_at);
    }

    private function currentAccountToken(CanResetPassword $user): Builder
    {
        return $this->getTable()
            ->where('user_id', $this->userId($user))
            ->where('email', $user->getEmailForPasswordReset());
    }

    private function userId(CanResetPassword $user): int
    {
        if (! $user instanceof User) {
            throw new InvalidArgumentException('The account password broker requires a Lead Hub user.');
        }

        return $user->id;
    }

    private function passwordVersion(CanResetPassword $user): string
    {
        if (! $user instanceof User) {
            throw new InvalidArgumentException('The account password broker requires a Lead Hub user.');
        }

        return hash('sha256', $user->getAuthPassword());
    }
}
