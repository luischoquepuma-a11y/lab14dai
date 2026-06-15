<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Product;
use App\Models\Order;

class StoreController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('index', compact('products'));
    }

    public function checkout(Product $product)
    {
        return view('checkout', compact('product'));
    }

    private function notifyTelegram(Order $order, Product $product)
    {
        $token = config('services.telegram.token');
        $chatId = config('services.telegram.chat_id');

        $mensaje = "Nuevo pedido\n" .
            "Cliente: {$order->customer_name}\n" .
            "Producto: {$product->name}\n" .
            "Total: S/ {$order->total}\n" .
            "Estado: {$order->status}";

        Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
            'chat_id' => $chatId,
            'text' => $mensaje,
        ]);
    }

    public function processCheckout(Request $request, Product $product)
    {
        $response = Http::asForm()
            ->withBasicAuth(config('services.stripe.secret'), '')
            ->post('https://api.stripe.com/v1/payment_intents', [
                'amount' => intval($product->price * 100),
                'currency' => 'usd',
                'payment_method_types[]' => 'card',
                'payment_method' => $request->payment_method_id,
                'confirm' => 'true',
                'return_url' => route('home'),
            ]);

        $stripeData = $response->json();

        if ($response->successful() && $stripeData['status'] === 'succeeded') {
            $order = Order::create([
                'product_id' => $product->id,
                'customer_name' => $request->customer_name,
                'total' => $product->price,
                'status' => 'paid',
                'stripe_payment_id' => $stripeData['id'],
            ]);

            try {
                $this->notifyTelegram($order, $product);
            } catch (\Exception $e) {
                return redirect('/')->with('success', 'Compra exitosa. Notificación no enviada.');
            }

            return redirect('/')->with('success', 'Compra exitosa. Pedido procesado correctamente.');
        }

        if ($response->successful() && $stripeData['status'] === 'requires_action') {
            return back()->withErrors([
                '3ds' => 'Autenticación 3D Secure requerida: el banco emisor necesita verificación adicional.',
            ]);
        }

        if ($stripeData['error']['code'] === 'card_declined') {
            return back()->withErrors([
                'declined' => 'Tarjeta rechazada por el banco emisor. Prueba con 4242 4242 4242 4242.',
            ]);
        }

        $errorMsg = $stripeData['error']['message'] ?? 'Error al procesar el pago.';
        return back()->withErrors(['generic' => $errorMsg]);
    }
}
