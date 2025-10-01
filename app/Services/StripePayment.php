<?php


namespace App\Services;


use App\Contracts\PaymentContract;
use App\Shopping\Cart;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Stripe\Stripe;
use Stripe\StripeClient;

class StripePayment implements PaymentContract
{
    public function charge($amount, $token)
    {

//        $stripe = new \Stripe\StripeClient($token);
//        $charge = $stripe->charges->create(array(
//            "amount" => $amount,
//            "currency" => "usd",
//            "source" => $token,
//        ),
//            ['api_key' => config('services.stripe.secret') ]
//        );
//        dump($_POST);
//        dump($token);
//        dd($charge);
    }

    //Payment Intent
    public function chargeNew($amount, $email = null)
    {
        \Stripe\Stripe::setApiKey(config('services.stripe.secret'));
        $metaArray = $this->buildMetadataArray();
        $paymentIntent = \Stripe\PaymentIntent::create([
            'amount' => $amount,
            'currency' => 'usd',
            'automatic_payment_methods' => ['enabled' => true],
            'metadata' =>
                [
                    'cart_items' => $metaArray->toJson(),
                    'recipient_email' => $email ?? null
                ]
        ]);
        return new PaymentResponse($amount,$this->getPaymentProvider(),$paymentIntent->id, $paymentIntent->client_secret, route('checkout.return'));
    }

    private function buildMetadataArray()
    {
        $cart = new Cart();
        $newArray = $cart->items->map(function ($item){

            return $testarray[$item->product->id] = [
                'product_id' => $item->product->id,
                'quantity' => $item->quantity,
                'price' => $item->product->price
            ];
        });
        return $newArray;
    }

    public function getPaymentProvider()
    {
        return "Stripe";
    }

    public function handleWebHook($payload, $signature = NULL)
    {
        $payload = $payload['data']['object'];
        $stripe = new StripeClient(config('services.stripe.secret'));
        try {
            $paymentIntent = $stripe->paymentIntents->retrieve($payload['id'])->toArray();
        } catch (\Exception $e)
        {
            throw new \Exception($e->getMessage());
        }

        if($paymentIntent['status'] == 'succeeded')
        {
            return [
                'status' => $paymentIntent['status'],
                'provider_id' => $this->getPaymentProvider()."_".$paymentIntent['id'],
                'amount' => number_format($paymentIntent['amount'] / 100, 2),
                'metadata' => $paymentIntent['metadata']
            ];
        }
    }
}
