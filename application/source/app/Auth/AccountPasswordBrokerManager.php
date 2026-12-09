<?php

namespace App\Auth;

use Illuminate\Auth\Passwords\PasswordBrokerManager;
use Illuminate\Auth\Passwords\TokenRepositoryInterface;

class AccountPasswordBrokerManager extends PasswordBrokerManager
{
    /** @param array<string, mixed> $config */
    protected function createTokenRepository(array $config): TokenRepositoryInterface
    {
        if (($config['provider'] ?? null) !== 'users') {
            return parent::createTokenRepository($config);
        }

        $key = $this->app->make('config')->get('app.key');

        if (str_starts_with($key, 'base64:')) {
            $key = base64_decode(substr($key, 7));
        }

        return new AccountPasswordTokenRepository(
            $this->app->make('db')->connection($config['connection'] ?? null),
            $this->app->make('hash'),
            $config['table'],
            $key,
            ($config['expire'] ?? 60) * 60,
            $config['throttle'] ?? 0,
        );
    }
}
