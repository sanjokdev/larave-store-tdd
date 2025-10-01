<?php


namespace App\Services;


use App\Contracts\PaymentContract;
use App\Exceptions\ChargeFailedException;

class FakePayment implements PaymentContract
{

    private $total;

    public function getTestToken() {
        return 'test_token';
    }

    public function charge($totalAmount, $token)
    {
        if($token !== $this->getTestToken()) {
            throw new ChargeFailedException();
        }

        $this->total = $totalAmount;
    }

    public function totalCharged()
    {
        return $this->total;
    }

    public function chargeNew($amount, $email)
    {
        return new PaymentResponse($amount,"fakepayment","test123_id", null, null);
    }

    public function getPaymentProvider()
    {
        return "fakepayment";
    }

    public function MockPaymentResponse($amount,$provider,$payment_id,$clientSecret, $redirectUrl) {
        return new PaymentResponse($amount,$provider,$payment_id,$clientSecret, $redirectUrl);
    }

    public function handleWebHook($payload, $signature)
    {

        //"{"2":{"product_id":2,"quantity":"2","price":2059},"4":{"product_id":4,"quantity":"1","price":1805}}"

        $payload = json_decode($payload["payload"],true);

        $metaData = [
            'cart_items' => json_encode($payload['cart_items']),
            "recipient_email" => "test@test.com"
        ];

        return [
            'status' => "succeeded",
            'provider_id' => $this->getPaymentProvider()."_".$payload['id'],
            'amount' => number_format($payload["amount"] / 100, 2),
            'metadata' => $metaData
        ];
    }
}
