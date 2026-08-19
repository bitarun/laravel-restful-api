<?php

namespace Tests\Traits;

use App\Models\User;
use Illuminate\Testing\TestResponse;

trait Auth
{
    public const string EMAIL = 'test@gmail.com';
    public const string NAME = 'test';
    public const string PASSWORD = 'password';

    public function register(): TestResponse
    {
        return $this->postJson('api/v1/register', [
            'name' => self::NAME,
            'email' => self::EMAIL,
            'password' => self::PASSWORD,
            'password_confirmation' => self::PASSWORD,
        ]);
    }

    public function login(): TestResponse
    {
        return $this->postJson('api/v1/login', [
            'email' => self::EMAIL,
            'password' => self::PASSWORD,
        ]);
    }

    public function getUser(): ?User
    {
        return User::where('email', self::EMAIL)->first();
    }

    public function logout(): TestResponse
    {
        return $this->withAuthHeaderFast()->postJson('api/v1/logout');
    }

    // Way 1 (needs register & login methods)
    public function withAuthHeader()
    {
        $this->register();
        $loginResponse = $this->login();
        return $this->withHeader('Authorization', 'Bearer ' . $loginResponse['token']);
    }

    // Way 2 (faster & doesn't need any other method)
    public function withAuthHeaderFast(?User $user = null)
    {
        $user ??= User::factory()->create();
        $token = $user->createToken('loginToken')->plainTextToken;

        return $this->withHeader('Authorization', 'Bearer ' . $token);
    }
}
