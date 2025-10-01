<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use function Illuminate\Database\Eloquent\Factories\factoryForModel;

class ProductDetailTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_it_can_display_the_product_details(): void
    {
        $product = Product::factory()->create();
        $response = $this->get('/products/'.$product->getKey());
        $response
            ->assertSuccessful()
            ->assertSee($product->name)
            ->assertSee($product->description)
            ->assertSee($product->getPrice());
    }
}
