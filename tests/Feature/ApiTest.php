<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_access_profile(): void
    {
        $register = $this->postJson('/api/v1/auth/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $register->assertCreated()
            ->assertJsonPath('data.email', 'test@example.com')
            ->assertJsonStructure(['token']);

        $token = $register->json('token');

        $this->withToken($token)
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.email', 'test@example.com');
    }

    public function test_guest_can_use_cart_and_auth_user_can_checkout(): void
    {
        $category = Category::create([
            'name' => 'Pizza',
            'slug' => 'pizza',
            'status' => true,
        ]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Margherita',
            'slug' => 'margherita',
            'price' => 1000,
            'status' => true,
        ]);

        $cart = $this->postJson('/api/v1/cart/items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $cart->assertCreated()
            ->assertJsonPath('data.total', 2100)
            ->assertJsonStructure(['cart_key']);

        $cartKey = $cart->json('cart_key');
        $user = User::factory()->create();

        $checkout = $this->withToken(
            $user->createToken('test')->plainTextToken
        )->withHeader('X-Cart-Key', $cartKey)->postJson('/api/v1/checkout', [
            'full_name' => 'Test User',
            'phone' => '03001234567',
            'address' => 'Test Address',
            'city' => 'Lahore',
            'payment_method' => 'cod',
        ]);

        $checkout->assertCreated()
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.total', 2100)
            ->assertJsonStructure(['data' => ['order_number']]);
    }

    public function test_public_catalog_supports_search_and_product_detail(): void
    {
        $category = Category::create([
            'name' => 'Burgers',
            'slug' => 'burgers',
            'status' => true,
        ]);
        Product::create([
            'category_id' => $category->id,
            'name' => 'Zinger Burger',
            'slug' => 'zinger-burger',
            'price' => 750,
            'status' => true,
        ]);

        $this->getJson('/api/v1/products?search=Zinger')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'zinger-burger');

        $this->getJson('/api/v1/products/zinger-burger')
            ->assertOk()
            ->assertJsonPath('data.name', 'Zinger Burger');
    }
}
