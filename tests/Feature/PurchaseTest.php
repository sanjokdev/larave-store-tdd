<?php

namespace Tests\Feature;

use App\Contracts\PaymentContract;
use App\Models\Order;
use App\Models\Product;
use App\Services\FakePayment;
use App\Shopping\Cart;
use Faker\Provider\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PurchaseTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_it_can_create_orders_after_purchase(): void
    {
        $product = Product::factory()->create();
        $cart = new Cart();
        $cart->add($product, $product->getKey());
        $payment = new FakePayment();
        $this->app->instance(PaymentContract::class, $payment);

        $this->post('/orders',[
           'stripeEmail' => 'test@test.com',
           'stripeToken' => $payment->getTestToken()
        ]);

        $order = Order::where('email','test@test.com')->first();
        $this->assertNotNull($order);
        $this->assertEquals($cart->items->count(), $order->products->count());
    }

    public function test_it_shows_order_details_after_purchase()
    {
        //Arrange
        $products = Product::factory(3)->create();
        $cart = new Cart();
        foreach ($products as $product) {
            $cart->add($product,$product->getKey());
        }
        $payment = new FakePayment();

        //ACT
        $this->app->instance(PaymentContract::class, $payment);
        $response = $this->post('/orders', [
           'stripeEmail' => 'test@test.com',
           'stripeToken' => $payment->getTestToken()
        ]);

        $order = Order::where('email','test@test.com')->first();

        //ASSERT
        $response->assertRedirect('/orders/'.$order->getKey());
        $response = $this->get('/orders/'.$order->getKey());

        foreach ($products as $product) {
            $response
                ->assertSee($product->name)
                ->assertSee($product->getPrice());
        }

        $response->assertSee($order->totalPrice());

    }

    public function test_it_charges_customer_on_purchases()
    {
        //Arrange
        $product = Product::factory()->create();
        $cart = new Cart();
        $cart->add($product,$product->getKey());
        $payment = new FakePayment();
        $this->app->instance(PaymentContract::class,$payment);

        //ACT
        $this->post('/orders', [
           'stripeEmail' => 'test@test.com',
           'stripeToken' => $payment->getTestToken()
        ]);

        //ASSERT
        $this->assertEquals($cart->getTotal(),$payment->totalCharged());
    }

    public function test_it_does_not_create_an_order_if_the_purchase_fails()
    {
        //ARRANGE
        $product = Product::factory()->create();
        $cart = new Cart();
        $cart->add($product,$product->getKey());
        $payment = new FakePayment();
        $this->app->instance(PaymentContract::class, $payment);

        //ACT
        $response = $this->post('/orders',[
           'stripeEmail' => 'test@test.com',
           'stripeToken' => 'invalid-token'
        ]);

        //ASSERT
        $response->assertSessionHasErrors('payment_token');
        $order = Order::where('email','test@test.com')->first();
        $this->assertNull($order);
    }

    public function test_it_destroys_the_cart_after_purchase()
    {
        //ARRANGE
        $products = Product::factory(3)->create();
        $cart = new Cart();
        foreach ($products as $product) {
            $cart->add($product, $product->getKey());
        }
        $payment = new FakePayment();
        $this->app->instance(PaymentContract::class,$payment);

        $this->post('/orders', [
            'stripeEmail' => 'test@test.com',
            'stripeToken' => $payment->getTestToken()
        ]);

        $cart = new Cart();
        $this->assertTrue($cart->items->isEmpty());
    }
}
