<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UpdateCartTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_add_a_product_to_the_cart()
    {
        //ARRANGE
        $product = Product::factory()->create();

        //ACT
        $response = $this->put("/cart/{$product->getKey()}",['quantity' => 1]);

        //ASSERT
        $response->assertRedirect("/cart");
        $response->assertSessionHas("cart");
        $cart = session('cart');
        $this->assertEquals(1,$cart->items->count());

        $response2 = $this->get('/cart');
        $response2
            ->assertSee($product->name)
            ->assertSee($product->getPrice())
            ->assertSee($cart->totalPrice());
    }
}
