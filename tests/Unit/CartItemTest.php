<?php

namespace Tests\Unit;

use App\Models\Product;
use App\Shopping\CartItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\TestCase;

class CartItemTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_has_a_product()
    {
        $product = Product::factory()->make();
        $cartItem = new CartItem($product);
        $this->assertSame($product,$cartItem->product);
    }

    public function test_it_has_a_quantity_of_zero_by_default ()
    {
        $product = Product::factory()->make();
        $cartItem = new CartItem($product);
        $this->assertEquals(0, $cartItem->quantity);
    }
}
