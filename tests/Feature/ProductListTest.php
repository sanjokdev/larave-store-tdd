<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProductListTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_it_can_display_the_list_of_products(): void
    {
        $products = Product::factory(3)->create();
        $response = $this->get('/products');
        $response->dump();
        foreach ($products as $product) {

            $response
                ->assertSee($product->name)
                ->assertSee($product->getPrice());
        }
    }
}
