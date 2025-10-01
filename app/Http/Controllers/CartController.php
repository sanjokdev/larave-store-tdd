<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Shopping\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = new Cart();
        return view('cart.index', [ 'cart' => $cart ]);
    }

    public function update(Product $product)
    {
        $cart = new Cart();
        $cart->add($product, $product->getKey(), request('quantity'));
        return redirect('/cart');
    }

    public function addEmail()
    {
        $cart = new Cart();
        $cart->addRecipientEmail(request('recipient_email'));
        return redirect('/products');
    }
}
