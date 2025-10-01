<?php


namespace App\Contracts;


interface PaymentContract
{
    public function charge($amount, $token);
    public function chargeNew($amount, $email);
    public function getPaymentProvider();
    public function handleWebHook($payload, $signature);
}
