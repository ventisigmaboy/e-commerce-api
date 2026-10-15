<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EcommerceApiTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private string $token;
    private Product $product;
    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        // Create category and product
        $this->category = Category::create([
            'name' => 'Test Category',
            'slug' => 'test-category',
            'description' => 'Test description'
        ]);

        $this->product = Product::create([
            'category_id' => $this->category->id,
            'name' => 'Test Gadget',
            'slug' => 'test-gadget',
            'description' => 'A wonderful gadget for testing',
            'price' => 29.99,
            'stock' => 50,
            'is_visible' => true
        ]);

        // Create user & token
        $this->user = User::factory()->create([
            'email' => 'api_tester@example.com'
        ]);

        $this->token = $this->user->createToken('test_token')->plainTextToken;
    }

    public function test_auth_registration_and_login(): void
    {
        // 1. Register
        $regResponse = $this->postJson('/api/auth/register', [
            'name' => 'New User',
            'email' => 'newuser@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123'
        ]);

        $regResponse->assertStatus(201)
            ->assertJsonStructure(['token', 'user' => ['id', 'email', 'name']]);

        // 2. Login
        $loginResponse = $this->postJson('/api/auth/login', [
            'email' => 'newuser@example.com',
            'password' => 'password123'
        ]);

        $loginResponse->assertStatus(200)
            ->assertJsonStructure(['token', 'user']);
    }

    public function test_user_profile(): void
    {
        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->getJson('/api/auth/user');

        $response->assertStatus(200)
            ->assertJsonPath('user.email', 'api_tester@example.com');
    }

    public function test_public_product_and_category_endpoints(): void
    {
        // Products list
        $products = $this->getJson('/api/products');
        $products->assertStatus(200)
            ->assertJsonStructure(['data', 'current_page']);

        // Single product
        $product = $this->getJson('/api/products/' . $this->product->id);
        $product->assertStatus(200)
            ->assertJsonPath('product.id', $this->product->id);

        // Popular products
        $popular = $this->getJson('/api/products/popular');
        $popular->assertStatus(200)
            ->assertJsonStructure(['products']);

        // Special offers
        $special = $this->getJson('/api/products/special-offers');
        $special->assertStatus(200)
            ->assertJsonStructure(['products']);

        // Banners
        $banners = $this->getJson('/api/banners');
        $banners->assertStatus(200)
            ->assertJsonStructure(['banners']);

        // Categories
        $categories = $this->getJson('/api/categories');
        $categories->assertStatus(200)
            ->assertJsonStructure(['categories']);
    }

    public function test_shopping_cart_workflow(): void
    {
        $headers = ['Authorization' => 'Bearer ' . $this->token];

        // 1. Add item to cart
        $addResponse = $this->withHeaders($headers)
            ->postJson('/api/cart/items', [
                'product_id' => $this->product->id,
                'quantity' => 2
            ]);

        $addResponse->assertStatus(201)
            ->assertJsonPath('cart.total_quantity', 2);

        $itemId = $addResponse->json('cart_item.id');

        // 2. View cart
        $cartResponse = $this->withHeaders($headers)
            ->getJson('/api/cart');

        $cartResponse->assertStatus(200)
            ->assertJsonPath('cart.total_quantity', 2);

        // 3. Update item quantity
        $updateResponse = $this->withHeaders($headers)
            ->putJson('/api/cart/items/' . $itemId, [
                'quantity' => 3
            ]);

        $updateResponse->assertStatus(200)
            ->assertJsonPath('cart.total_quantity', 3);

        // 4. Delete item
        $deleteResponse = $this->withHeaders($headers)
            ->deleteJson('/api/cart/items/' . $itemId);

        $deleteResponse->assertStatus(200)
            ->assertJsonPath('cart.total_quantity', 0);
    }

    public function test_checkout_and_order_flow(): void
    {
        $headers = ['Authorization' => 'Bearer ' . $this->token];

        // Add item
        $this->withHeaders($headers)
            ->postJson('/api/cart/items', [
                'product_id' => $this->product->id,
                'quantity' => 2
            ])->assertStatus(201);

        // Checkout
        $checkoutResponse = $this->withHeaders($headers)
            ->postJson('/api/checkout', [
                'customer_name' => 'API Tester',
                'customer_email' => 'api_tester@example.com',
                'shipping_address' => [
                    'street' => '123 Test Ave',
                    'city' => 'Phnom Penh',
                    'state' => 'Phnom Penh',
                    'zip' => '12000',
                    'country' => 'Cambodia'
                ]
            ]);

        $checkoutResponse->assertStatus(201)
            ->assertJsonPath('order.status', 'pending');

        $orderId = $checkoutResponse->json('order.id');

        // Check order in orders list
        $ordersResponse = $this->withHeaders($headers)
            ->getJson('/api/orders');

        $ordersResponse->assertStatus(200)
            ->assertJsonCount(1, 'orders');

        // Check single order details
        $singleOrder = $this->withHeaders($headers)
            ->getJson('/api/orders/' . $orderId);

        $singleOrder->assertStatus(200)
            ->assertJsonPath('order.id', $orderId);

        // Stock should have been decremented from 50 to 48
        $this->assertEquals(48, $this->product->fresh()->stock);
    }
}
