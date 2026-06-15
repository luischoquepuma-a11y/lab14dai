<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - {{ $product->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://js.stripe.com/v3/"></script>
</head>
<body class="bg-gray-100">
    <div class="max-w-lg mx-auto p-6">
        <h1 class="text-2xl font-bold mb-6">Checkout</h1>

        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-xl font-semibold">{{ $product->name }}</h2>
            <p class="text-2xl font-bold text-blue-600 mt-2">S/ {{ number_format($product->price, 2) }}</p>
        </div>

        <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded mb-4 text-sm">
            <strong>Tarjetas de prueba Stripe:</strong><br>
            <span class="text-green-700">&#10003; 4242 4242 4242 4242</span> — Pago exitoso<br>
            <span class="text-yellow-700">&#9888; 4000 0025 0000 3155</span> — Requiere 3D Secure (autenticación adicional)<br>
            <span class="text-red-700">&#10007; 4000 0000 0000 3220</span> — Tarjeta rechazada (fondos insuficientes)<br>
            Cualquier fecha futura, CVC de 3 dígitos
        </div>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="payment-form" action="{{ route('checkout.process', $product) }}" method="POST" class="bg-white rounded-lg shadow-md p-6">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Nombre completo</label>
                <input type="text" id="customer_name" name="customer_name" required
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-blue-500">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Datos de la tarjeta</label>
                <div id="card-element"
                     class="border border-gray-300 rounded px-3 py-3 focus:outline-none focus:border-blue-500">
                </div>
                <div id="card-errors" class="text-red-600 text-sm mt-2"></div>
            </div>

            <button id="submit-btn" type="submit"
                    class="w-full bg-blue-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-600 disabled:opacity-50">
                Pagar S/ {{ number_format($product->price, 2) }}
            </button>
        </form>
    </div>

    <script>
        const stripe = Stripe('{{ config('services.stripe.key') }}');
        const elements = stripe.elements();
        const cardElement = elements.create('card', { disableLink: true });
        cardElement.mount('#card-element');

        const form = document.getElementById('payment-form');
        const submitBtn = document.getElementById('submit-btn');
        const cardErrors = document.getElementById('card-errors');
        const customerNameInput = document.getElementById('customer_name');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            submitBtn.disabled = true;
            submitBtn.textContent = 'Procesando...';

            const { error, paymentMethod } = await stripe.createPaymentMethod({
                type: 'card',
                card: cardElement,
                billing_details: {
                    name: customerNameInput.value,
                },
            });

            if (error) {
                cardErrors.textContent = error.message;
                submitBtn.disabled = false;
                submitBtn.textContent = 'Pagar S/ {{ number_format($product->price, 2) }}';
                return;
            }

            const hiddenInput = document.createElement('input');
            hiddenInput.setAttribute('type', 'hidden');
            hiddenInput.setAttribute('name', 'payment_method_id');
            hiddenInput.setAttribute('value', paymentMethod.id);
            form.appendChild(hiddenInput);

            form.submit();
        });
    </script>
</body>
</html>
