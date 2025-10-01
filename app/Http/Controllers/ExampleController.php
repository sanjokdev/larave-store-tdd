<?php

namespace App\Http\Controllers;

use App\Services\StripePayment;
use App\Shopping\Cart;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Checkout\Session;
use Stripe\StripeClient;

class ExampleController extends Controller
{

    public function test()
    {
        $a = null;
        $b = $a ?? "fuckoff";
        dd($b);

        dump("logged i think");

//        dd(session());
    }

    public function examplereturn()
    {
        dump($_REQUEST);
        dump($_SERVER);
        dd("this is example Return");
    }


    public function paymentIntentTest(StripePayment $payment)
    {

        $cart = new Cart();
        $result = $payment->chargeNew($cart->getTotal());

        return response()->json([
            'data' => $result
        ]);
    }

    public function testform()
    {
        return view('example.examplecheckout');
    }

    public function getPaymentIntent()
    {

    }
}
