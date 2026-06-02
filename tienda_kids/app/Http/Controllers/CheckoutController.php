<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('shop')->with('error', 'Il carrello è vuoto.');
        }

        $items = [];
        $subtotal = 0;

        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if ($product) {
                $unitPrice = $product->price + ($item['customization_price'] ?? 0);
                $itemTotal = $unitPrice * $item['quantity'];
                $subtotal += $itemTotal;
                $items[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'unit_price' => $unitPrice,
                    'customizations' => $item['customizations'] ?? [],
                    'total' => $itemTotal,
                ];
            }
        }

        $shipping = $subtotal >= 25 ? 0 : 4.90;
        $tax = $subtotal * 0.22;
        $total = $subtotal + $shipping;

        return view('shop.checkout', compact('items', 'subtotal', 'shipping', 'tax', 'total'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'nullable|string|max:50',
            'shipping_address' => 'required|string',
            'shipping_city' => 'required|string|max:255',
            'shipping_postal_code' => 'required|string|max:20',
            'shipping_country' => 'required|string|max:2',
            'payment_method' => 'required|in:stripe,paypal,bank_transfer',
        ]);

        $cart = session()->get('cart', []);
        $subtotal = 0;
        $orderItems = [];

        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if ($product) {
                $unitPrice = $product->price + ($item['customization_price'] ?? 0);
                $itemTotal = $unitPrice * $item['quantity'];
                $subtotal += $itemTotal;
                $orderItems[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'unit_price' => $unitPrice,
                    'customizations' => $item['customizations'] ?? [],
                    'total' => $itemTotal,
                ];
            }
        }

        $shipping = $subtotal >= 25 ? 0 : 4.90;
        $tax = $subtotal * 0.22;
        $total = $subtotal + $shipping;

        $order = Order::create([
            'order_number' => 'DC-' . strtoupper(Str::random(8)),
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'],
            'shipping_address' => $validated['shipping_address'],
            'shipping_city' => $validated['shipping_city'],
            'shipping_postal_code' => $validated['shipping_postal_code'],
            'shipping_country' => $validated['shipping_country'],
            'payment_method' => $validated['payment_method'],
            'payment_status' => $validated['payment_method'] === 'bank_transfer' ? 'pending' : 'pending',
            'status' => 'pending',
            'subtotal' => $subtotal,
            'shipping_cost' => $shipping,
            'tax' => $tax,
            'total' => $total,
        ]);

        foreach ($orderItems as $orderItem) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $orderItem['product']->id,
                'product_name' => $orderItem['product']->name,
                'quantity' => $orderItem['quantity'],
                'unit_price' => $orderItem['unit_price'],
                'customizations' => $orderItem['customizations'],
                'total' => $orderItem['total'],
            ]);
        }

        session()->forget('cart');

        return view('shop.confirmation', compact('order'));
    }
}
