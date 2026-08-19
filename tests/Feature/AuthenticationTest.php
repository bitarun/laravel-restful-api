<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Tests\Traits\Auth;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase, Auth;
    /**
     * A basic feature test example.
     */
    public function test_user_authentication(): void
    {
        // Register
        $registerResponse = $this->register();

        $registerResponse->assertStatus(201)->assertJsonStructure(['message', 'token']);

        $this->assertDatabaseHas('users', [
           'email' => self::EMAIL,
        ]);


        // Login
        $loginResponse = $this->login();

        $loginResponse->assertStatus(200)->assertJsonStructure([
            'message', 'user', 'token'
        ]);


        // Logout
        $user = $this->getUser();

        $logoutResponse = $this->logout();

        $logoutResponse->assertStatus(200)->assertJsonStructure(['message']);
        $this->assertCount(0, $user->fresh()->tokens);
    }
}
























