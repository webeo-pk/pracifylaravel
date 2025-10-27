<!DOCTYPE html>
<html>
<head>
    <title>Checkout - {{ $course->title }}</title>
    <script src="https://js.stripe.com/v3/"></script>
    <style>
        /* ... keep existing styles ... */
    </style>
</head>
<body>
    <h1>{{ $course->title }}</h1>
    <p>Price: ${{ number_format($course->price, 2) }}</p>

    <div class="card-element" id="card-element"></div>
    <div id="card-errors" role="alert"></div>
    <button id="submit-button">Pay Now</button>

    <script>
        const stripe = Stripe('{{ $stripeKey }}');
        const elements = stripe.elements();
        const cardElement = elements.create('card');
        cardElement.mount('#card-element');

        const submitButton = document.getElementById('submit-button');

        submitButton.addEventListener('click', async (e) => {
            e.preventDefault();
            submitButton.disabled = true;
            document.getElementById('card-errors').textContent = '';

            const { paymentMethod, error } = await stripe.createPaymentMethod({
                type: 'card',
                card: cardElement
            });

            if (error) {
                document.getElementById('card-errors').textContent = error.message;
                submitButton.disabled = false;
                return;
            }

            try {
                const response = await fetch('{{ route("checkout.process") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        payment_method_id: paymentMethod.id,
                        course_id: '{{ $course->id }}'
                    })
                });

                const data = await response.json();

                if (data.error) {
                    throw new Error(data.error);
                }

                if (data.requires_action) {
                    const { error: confirmError } = await stripe.confirmCardPayment(
                        data.payment_intent_client_secret
                    );

                    if (confirmError) {
                        throw confirmError;
                    }
                }

                // Redirect to dashboard on success
                window.location.href = data.redirect;

            } catch (error) {
                document.getElementById('card-errors').textContent = error.message;
                submitButton.disabled = false;
            }
        });
    </script>
</body>
</html>
