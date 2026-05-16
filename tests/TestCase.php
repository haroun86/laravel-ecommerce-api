<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;   
use App\Models\OrderProduct;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;


abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    #[Test] // استخدام الـ Attribute بدلاً من التعليق القديم
    public function a_user_can_successfully_place_an_order()
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Electronics', 'slug' => 'electronics']);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Laptop',
            'slug' => 'laptop',
            'description' => 'High performance laptop',
            'price' => 1000.00,
            'stock_quantity' => 5,
        ]);

        $payload = [
            'shipping_address' => '123 Nile Street, Cairo, Egypt',
            'phone_number' => '01234567890',
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 2
                ]
            ]
        ];

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/checkout', $payload);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'order_id', 'total_amount'])
            ->assertJsonFragment(['total_amount' => 2000.00]);

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'total_amount' => 2000.00,
            'status' => 'pending'
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock_quantity' => 3
        ]);
    }

    #[Test] // استخدام الـ Attribute هنا أيضاً
    public function an_order_fails_if_requested_quantity_exceeds_stock()
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Books', 'slug' => 'books']);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Clean Code Book',
            'slug' => 'clean-code',
            'description' => 'Great book for developers',
            'price' => 50.00,
            'stock_quantity' => 1,
        ]);

        $payload = [
            'shipping_address' => 'Giza, Egypt',
            'phone_number' => '01012345678',
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 5
                ]
            ]
        ];

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/checkout', $payload);

        $response->assertStatus(422);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock_quantity' => 1
        ]);

        $this->assertDatabaseCount('orders', 0);
    }
}
