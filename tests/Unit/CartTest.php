<?php

namespace Tests\Unit;

use App\Models\Product;
use App\Shopping\Cart;
use App\Shopping\CartItem;
use PHPUnit\Framework\TestCase;

class CartTest extends TestCase
{

    public function test_it_can_add_items_to_the_cart ()
    {

        $product = Product::factory()->make();
        $cart = new Cart();
        $cart->add($product,'product-key',1);
        $this->assertSame(1,$cart->items->count());
    }
}
