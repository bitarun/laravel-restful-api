<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\Auth;

class ProductTest extends TestCase
{
    use RefreshDatabase, Auth;

    protected const array PRODUCT_PROPERTIES = ['id', 'productName', 'productPrice', 'discountedPrice', 'discount'];
    protected const string ROUTE_PREFIX = 'api/v1/products/';
    protected const string PRODUCT_NAME = 'test';
    protected const int PRODUCT_PRICE = 100;
    protected const string PRODUCT_DESC = 'test test';

    public function test_get_all_products(): void
    {
        User::factory(3)->hasProducts(rand(1, 3))->create();

        $response = $this->withAuthHeaderFast()
            ->getJson(self::ROUTE_PREFIX);

        $response->assertStatus(200)
            ->assertJsonStructure([
                '*' => self::PRODUCT_PROPERTIES
            ]);
    }

    public function test_get_single_product()
    {
        $product = Product::factory()->create();
        $response = $this->withAuthHeaderFast()
            ->getJson(self::ROUTE_PREFIX . $product->id);

        $response->assertStatus(200)
            ->assertJsonStructure(self::PRODUCT_PROPERTIES);
    }

    public function test_product_store()
    {
        $response = $this->withAuthHeaderFast()
            ->postJson(self::ROUTE_PREFIX, [
                'name' => self::PRODUCT_NAME,
                'price' => self::PRODUCT_PRICE,
                'description' => self::PRODUCT_DESC,
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure(self::PRODUCT_PROPERTIES);

        // Optional (↓)
        $this->assertDatabaseHas('products', [
            'id' => $response['id'],
            'name' => $response['productName'],
        ]);
    }

    public function test_product_update()
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['user_id' => $user->id]);

        $response = $this->withAuthHeaderFast($user)
            ->patchJson(self::ROUTE_PREFIX . $product->id, [
                'user_id' => $product->user_id,
                'name' => self::PRODUCT_NAME . '1',
                'price' => self::PRODUCT_PRICE . '1',
                'description' => self::PRODUCT_DESC . '1'
            ]);

        $response->assertStatus(200)
            ->assertJsonStructure(self::PRODUCT_PROPERTIES);
    }

    public function test_product_update_forbidden_for_non_owner()
    {
        $owner = User::factory()->create();
        $product = Product::factory()->create(['user_id' => $owner->id]);

        $otherUser = User::factory()->create();

        $response = $this->withAuthHeaderFast($otherUser)
            ->patchJson(self::ROUTE_PREFIX . $product->id, [
                'user_id' => $product->user_id,
                'name' => self::PRODUCT_NAME . '1',
                'price' => self::PRODUCT_PRICE . '1',
                'description' => self::PRODUCT_DESC . '1'
            ]);

        $response->assertStatus(403);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => $product->name,
        ]);
    }

    public function test_product_delete()
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['user_id' => $user->id]);

        $response = $this->withAuthHeaderFast($user)
            ->deleteJson(self::ROUTE_PREFIX . $product->id);

        $response->assertStatus(204);

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }

    public function test_product_delete_forbidden_for_non_owner()
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['user_id' => $user->id]);

        $otherUser = User::factory()->create();

        $response = $this->withAuthHeaderFast($otherUser)
            ->deleteJson(self::ROUTE_PREFIX . $product->id);

        $response->assertStatus(403);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
        ]);
    }
}
