<?php

namespace App\Http\Controllers;

use App\Contracts\PaymentContract;
use App\Exceptions\ChargeFailedException;
use App\Models\Order;
use App\Models\Product;
use App\Shopping\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\MessageBag;
use function League\Uri\resolvePathAndQuery;

class OrdersController extends Controller
{

    private $payment;

    public function __construct(PaymentContract $payment)
    {
        $this->payment = $payment;
    }

    public function createOrder(Request $request)
    {
        $payload = request()->all();

        $cart = new Cart();
        $signature = null;
        if (!empty($request->header('stripe-signature'))) {
            $signature = "stripe";
        }

        $eventResult = $this->payment->handleWebHook($payload, $signature);

        //getting Product
        $metadataCartItems = json_decode($eventResult['metadata']['cart_items'], TRUE);

        foreach ($metadataCartItems as $metadataCartItem) {

            $product = Product::find($metadataCartItem['product_id']);
            $cart->add($product, $product->getKey(), $metadataCartItem['quantity']);
        }

        if ($eventResult['status'] === 'succeeded') {

            try {
                $order = Order::create([
                    'email' => $eventResult['metadata']['recipient_email'] ?? null,
                    'total' => $cart->getTotal(),
                    'provider_id' => $eventResult['provider_id']
                ]);
            }
            catch (\Exception $e)
            {
                throw new \Exception($e->getMessage());
            }

            $order->addProducts($cart->items);
            // Destroy the cart
            $cart->destroy();
        }
        return redirect('/orders/' . $order->getKey());
    }

    public function show(Order $order)
    {
        return view('orders.show', ['order' => $order]);
    }
}
