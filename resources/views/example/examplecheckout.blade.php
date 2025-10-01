<script src="https://js.stripe.com/v3/"></script>
<style>
    .container {
        max-width: 400px;
        margin: 50px auto;
        padding: 20px;
        border: 1px solid #ddd;
        border-radius: 10px;
    }
    #card-element {
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        margin-bottom: 20px;
    }
    #submit {
        background: #6772e5;
        color: white;
        padding: 10px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }
    #submit:disabled {
        background: #aaa;
    }
</style>
<div class="container">
    <h2>Checkout TESTING SANJU</h2>
    <form id="payment-form" >
        <div id="payment-element">

        </div>
        <button id="submit">Pay</button>
        <div id="error-message"></div>
    </form>
</div>
<script>
    const stripe = Stripe("{{ config('services.stripe.key') }}"); // Replace with your publishable key
    //const elements = stripe.elements();
    initialize();

    async function initialize() {
        // 1. Get a PaymentIntent from the backend
        const response = await fetch("/stripe-paymentintent", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            }
        });
        console.log(response);
        const { clientSecret } = await response.json();

        // 2. Initialize the Payment Element
        const elements = stripe.elements({ clientSecret });
        const paymentElement = elements.create("payment");
        paymentElement.mount("#payment-element");

        // Handle form submission
        const form = document.getElementById("payment-form");
        form.addEventListener("submit", async (event) => {
            event.preventDefault();
            document.getElementById("submit").disabled = true;

            const { error } = await stripe.confirmPayment({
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
