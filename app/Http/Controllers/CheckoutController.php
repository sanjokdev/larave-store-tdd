<?php

namespace App\Http\Controllers;

use App\Contracts\PaymentContract;
use App\Shopping\Cart;
use Illuminate\Http\Request;
use Stripe\Checkout\Session;
use Stripe\Stripe;

class CheckoutController extends Controller
{
    public function checkout()
    {
        $cart = new Cart();

        return view('checkout.checkout',
            [
                'cart' => $cart
            ]);
    }

    //This is the javascript async request
    public function checkoutPay(PaymentContract $payment)
    {
        $cart = new Cart();

        $result = $payment->chargeNew($cart->getTotal(), $cart->recipient_email);
        return response()->json([
            'data' => $result
        ]);
    }

    public function index()
    {
        return view('checkout.checkout');
    }

    public function createSession(Request $request)
    {
        //Might not need this.
        Stripe::setApiKey(config('services.stripe.secret'));

        $session = Session::create([
            'ui_mode' => 'embedded',
            'line_items' => [
                [
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => ['name' => "sanjok_test_product",],
                        'unit_amount' => 5000, // convert dollars to cents
                    ],
                    'quantity' => 1,
                ],
                [
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => ['name' => "another_product_aaa",],
                        'unit_amount' => 3000, // convert dollars to cents
                    ],
                    'quantity' => 2,
                ],
            ],
            'mode' => 'payment',
            'return_url' => route('checkout.return') . '?session_id={CHECKOUT_SESSION_ID}',

        ]);

        return response()->json([
            'clientSecret' => $session->client_secret
        ]);
    }

    public function checkoutReturn(Request $request)
    {
        (new Cart())->destroy();
        return "Checkout completed. Session ID: ";
    }
}
