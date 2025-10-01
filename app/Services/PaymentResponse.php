<?php


namespace App\Services;


class PaymentResponse
{
    public $amount;
    public $provider;
    public $payment_id;
    public $client_secret;
    public $redirect_url;
    public function __construct(
        $amount,
        $provider,
        $payment_id,
        $client_secret,
        $redirect_url
    )
    {
        $this->amount = $amount;
        $this->provider = $provider;
        $this->payment_id = $payment_id;
        $this->client_secret = $client_secret;
        $this->redirect_url = $redirect_url;
    }
}
