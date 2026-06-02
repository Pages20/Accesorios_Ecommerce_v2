<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $items = [];
        $total = 0;

        foreach ($cart as $id => $item) {
            $product = Product::with('primaryImage')->find($id);
            if ($product) {
                $itemTotal = ($product->price + ($item['customization_price'] ?? 0)) * $item['quantity'];
                $total += $itemTotal;
                $items[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'customizations' => $item['customizations'] ?? [],
                    'customization_price' => $item['customization_price'] ?? 0,
                    'total' => $itemTotal,
                ];
            }
        }

        return view('shop.cart', compact('items', 'total'));
    }

    public function add(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        $cart = session()->get('cart', []);

        $customizations = $request->input('customizations', []);
        $customizationPrice = 0;

        foreach ($customizations as $custom) {
            $customizationPrice += $custom['price_extra'] ?? 0;
        }

        $key = $productId;

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $request->input('quantity', 1);
        } else {
            $cart[$key] = [
                'quantity' => $request->input('quantity', 1),
                'customizations' => $customizations,
                'customization_price' => $customizationPrice,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart')->with('success', 'Prodotto aggiunto al carrello!');
    }

    public function remove($productId)
    {
        $cart = session()->get('cart', []);
        unset($cart[$productId]);
        session()->put('cart', $cart);

        return redirect()->route('cart')->with('success', 'Prodotto rimosso dal carrello.');
    }

    public function update(Request $request, $productId)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = max(1, $request->input('quantity', 1));
            session()->put('cart', $cart);
        }

        return redirect()->route('cart');
    }

    public function count()
    {
        $cart = session()->get('cart', []);
        $count = 0;
        foreach ($cart as $item) {
            $count += $item['quantity'];
        }
        return response()->json(['count' => $count]);
    }
}
