<?php


namespace App\Shopping;


class Cart
{
    public $items;
    public $recipient_email;
    public function __construct() {
        $this->items = collect();

        if(session()->has('cart')) {


            $this->items = session('cart')->items;
            $this->recipient_email = session('cart')->recipient_email ?? null;

        }
    }

    public function add($product, $key, $quantity = 1)
    {
        $cartItem = $this->items->get($key);
        if (!$cartItem) {
            $cartItem = new CartItem($product, $quantity);
        }

        $this->items->put($key, $cartItem);
        session()->put('cart', $this);
    }

    public function addRecipientEmail($email)
    {
        $this->recipient_email = $email;
        session()->put('cart', $this);
    }

    public function totalPrice()
    {
        $totalPrice = $this->items->reduce(function ($total, $cartItem) {
            return $total + ($cartItem->product->price * $cartItem->quantity);
        });

        return number_format($totalPrice / 100, 2);
    }

    public function getTotal()
    {
        return  $this->items->reduce(function ($total, $cartItem) {
            return $total + ($cartItem->product->price * $cartItem->quantity);
        });

    }

    public function hasItem($key)
    {
        return $this->items->has($key);
    }

    public function destroy()
    {
        $this->items = collect();
        session()->forget('cart');
    }

//    public function convertToStrip
}
