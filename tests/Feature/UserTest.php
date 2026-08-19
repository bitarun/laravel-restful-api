<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\Auth;

class UserTest extends TestCase
{
    use RefreshDatabase, Auth;

    protected const array USER_PROPERTIES = ['name', 'email', 'products'];
    protected const string ROUTE_PREFIX = 'api/v1/users/';

    public function test_get_all_users()
    {
        User::factory()->count(3)->create();
        $response = $this->withAuthHeaderFast()
            ->getJson(self::ROUTE_PREFIX);

        $response->assertStatus(200)
            ->assertJsonStructure([
                '*' => self::USER_PROPERTIES,
            ]);
    }

    public function test_get_single_user()
    {
        $userId = User::factory()->hasProducts(2)->create()->id;
        $response = $this->withAuthHeaderFast()
            ->getJson(self::ROUTE_PREFIX . $userId);

        $response->assertStatus(200)
            ->assertJsonStructure(self::USER_PROPERTIES);
    }

    public function test_user_store()
    {
        $response = $this->withAuthHeaderFast()
            ->postJson(self::ROUTE_PREFIX, [
                'name' => self::NAME,
                'email' => self::EMAIL,
                'password' => self::PASSWORD,
                'password_confirmation' => self::PASSWORD,
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure(self::USER_PROPERTIES);

        // Optional
        $this->assertDatabaseHas('users', [
            'email' => $response['email'],
        ]);
    }

    public function test_user_update()
    {
        $user = $this->createdUser();

        $response = $this->withAuthHeaderFast($user)->putJson(self::ROUTE_PREFIX . $user->id, [
            'name' => self::NAME . '1',
            'email' => self::EMAIL,
            'password' => self::PASSWORD . '1',
            'password_confirmation' => self::PASSWORD . '1',
        ]);

        $response->assertStatus(200)->assertJsonStructure(self::USER_PROPERTIES);
    }

    public function test_user_update_forbidden_for_other_user()
    {
        $user = $this->createdUser();

        $otherUser = User::factory()->create();

        $response = $this->withAuthHeaderFast($otherUser)
            ->putJson(self::ROUTE_PREFIX . $user->id, [
                'name' => self::NAME . '1',
                'email' => $user->email,
                'password' => self::PASSWORD . '1',
                'password_confirmation' => self::PASSWORD . '1',
            ]);

        $response->assertStatus(403);
    }

    public function test_user_delete()
    {
        $user = $this->createdUser();
        $response = $this->withAuthHeaderFast($user)
            ->deleteJson(self::ROUTE_PREFIX . $user->id);

        $response->assertStatus(204);

        $this->assertDatabaseMissing('users', [
            'id' => $user->id,
        ]);
    }

    public function test_user_delete_forbidden_for_other_user()
    {
        $user = $this->createdUser();

        $otherUser = User::factory()->create();

        $response = $this->withAuthHeaderFast($otherUser)
            ->deleteJson(self::ROUTE_PREFIX . $user->id);

        $response->assertStatus(403);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
        ]);
    }

    protected function createdUser(): User
    {
        return User::factory()->create();
    }
}
