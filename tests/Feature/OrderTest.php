<?php

namespace Tests\Feature;

use App\Contracts\PaymentContract;
use App\Models\Order;
use App\Models\Product;
use App\Services\FakePayment;
use App\Shopping\Cart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_create_order_after_payment_is_determined_to_be_successful_at_webhook()
    {
        //Arrange
        $product = Product::factory()->create();
        $payment = new FakePayment();
        $this->app->instance(PaymentContract::class, $payment);
        $payloadarray = [
            'id' => '123id',
            'amount' => $product->price,
            'cart_items' => [
                $product->id => [
                    "product_id" => $product->id,
                    "quantity" => 1,
                    "price" => $product->price
                ]
            ]

        ];

        //ACT
        $this->post('/api/create-order',[
            'payload' => json_encode($payloadarray),
        ]);
        $order = Order::where('email','test@test.com')->first();

        //ASSERT
        $this->assertNotNull($order);
        $this->assertEquals(count($payloadarray['cart_items']), $order->products->count());
    }

    public function test_it_shows_order_details_after_successful_payment()
    {
        //Arrange
        $product = Product::factory()->create();
        $payment = new FakePayment();
        $this->app->instance(PaymentContract::class, $payment);
        $payloadarray = [
            'id' => '123id',
            'amount' => $product->price,
            'cart_items' => [
                $product->id => [
                    "product_id" => $product->id,
                    "quantity" => 1,
                    "price" => $product->price
                ]
            ]
        ];

        //ACT
        $this->post('/api/create-order',[
            'payload' => json_encode($payloadarray),
        ]);
        $order = Order::where('email','test@test.com')->first();
        $response = $this->get('/orders/'.$order->getKey());

        //ASSERT
        $response->assertSee($product->name)->assertSee($product->getPrice());
    }

}
