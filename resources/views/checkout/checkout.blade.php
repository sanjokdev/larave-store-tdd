@extends('layouts.app')

@section('content')
    <script src="https://js.stripe.com/v3/"></script>

    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h4>STRIPE CHECKOUT</h4>
                <h4> Total of <strong>${{ $cart->totalPrice() }}</strong></h4>
            </div>
        </div>
        <div class="row">
            <div class="col-md-8">
                <form id="payment-form">
                    <div id="payment-element">

                    </div>
                    <button id="submit">Pay</button>
                    <div id="error-message"></div>
                </form>
            </div>
            <div class="col-md-4">
                <div class="panel-body">
                    @foreach($cart->items as $item)
                        <div class="row">
                            <div class="col-md-2">
                                <img class="img-responsive" src="https://placehold.co/100x70">
                            </div>
                            <div class="col-md-4">
                                <h4 class="product-name"><strong>{{ $item->product->name }} x {{ $item->quantity }}</strong></h4>
                            </div>
                            <div class="col-md-6">
                                <div class="col-md-10 text-right">
                                    <h6>$<strong>{{ $item->product->getPrice() }}</strong></h6>
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-link btn-xs">
                                        Remove
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="panel">
                    <div class="row">
                        <div class="col-md-12">
                            <h3>Total: <strong>${{ $cart->totalPrice() }}</strong></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        const stripe = Stripe("{{ config('services.stripe.key') }}"); // Replace with your publishable key
        //const elements = stripe.elements();
        initialize();

        async function initialize() {
            // 1. Get a PaymentIntent from the backend
            const response = await fetch("/checkoutPay", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
            });


            const result = await response.json();

            const clientSecret = result.data.client_secret

            // 2. Initialize the Payment Element
            const elements = stripe.elements({clientSecret});
            const paymentElement = elements.create("payment");
            paymentElement.mount("#payment-element");

            // Handle form submission
            const form = document.getElementById("payment-form");
            form.addEventListener("submit", async (event) => {
                event.preventDefault();
                document.getElementById("submit").disabled = true;

                const {error} = await stripe.confirmPayment({
                    elements,
                    confirmParams: {
                        // Must match a route on your site
                        // redirect: "if_required"
                        return_url: "{{route('example.return')}}",
                    },
                });

                if (error) {
                    const errorMsg = document.getElementById("error-message");
                    errorMsg.textContent = error.message;
                    document.getElementById("submit").disabled = false;
                }
            });
        }
    </script>
@endsection
