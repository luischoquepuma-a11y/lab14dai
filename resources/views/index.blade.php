<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Tecsup</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="max-w-4xl mx-auto p-6">
        <h1 class="text-3xl font-bold mb-6 text-center">Tienda Tecsup</h1>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($products as $product)
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold mb-2">{{ $product->name }}</h2>
                    <p class="text-2xl font-bold text-blue-600 mb-4">S/ {{ number_format($product->price, 2) }}</p>
                    <a href="{{ route('checkout', $product) }}"
                       class="inline-block bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">
                        Comprar
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
