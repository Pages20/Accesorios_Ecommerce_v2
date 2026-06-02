@extends('shop.layout')

@section('title', 'Checkout - Dolce Capelli')

@section('content')
<section class="py-12 bg-gradient-to-br from-rosa-50 to-lila-50 min-h-screen">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-display text-4xl font-bold text-gray-800 text-center mb-8">🛍️ Checkout</h1>

        <form action="{{ route('checkout.store') }}" method="POST" class="grid lg:grid-cols-3 gap-8">
            @csrf

            <!-- Shipping Info -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-3xl shadow-lg p-6">
                    <h2 class="font-display text-xl font-bold text-gray-800 mb-4">📍 Indirizzo di Spedizione</h2>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Nome Completo *</label>
                            <input type="text" name="customer_name" required class="w-full px-4 py-3 rounded-xl border border-gray-200" placeholder="Maria Rossi">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Email *</label>
                            <input type="email" name="customer_email" required class="w-full px-4 py-3 rounded-xl border border-gray-200" placeholder="maria@email.com">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Telefono</label>
                            <input type="tel" name="customer_phone" class="w-full px-4 py-3 rounded-xl border border-gray-200" placeholder="+39 02 1234 5678">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">CAP *</label>
                            <input type="text" name="shipping_postal_code" required class="w-full px-4 py-3 rounded-xl border border-gray-200" placeholder="20121">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Indirizzo *</label>
                            <input type="text" name="shipping_address" required class="w-full px-4 py-3 rounded-xl border border-gray-200" placeholder="Via Roma 1">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Città *</label>
                            <input type="text" name="shipping_city" required class="w-full px-4 py-3 rounded-xl border border-gray-200" placeholder="Milano">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Paese *</label>
                            <select name="shipping_country" required class="w-full px-4 py-3 rounded-xl border border-gray-200">
                                <option value="IT" selected>🇮🇹 Italia</option>
                                <option value="SM">🇸🇲 San Marino</option>
                                <option value="VA">🇻🇦 Vaticano</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="bg-white rounded-3xl shadow-lg p-6">
                    <h2 class="font-display text-xl font-bold text-gray-800 mb-4">💳 Metodo di Pagamento</h2>
                    <div class="grid md:grid-cols-3 gap-4">
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="stripe" checked class="hidden peer">
                            <div class="p-4 rounded-xl border-2 border-gray-200 peer-checked:border-rosa-500 peer-checked:bg-rosa-50 text-center transition-all">
                                <span class="text-3xl block mb-2">💳</span>
                                <span class="font-semibold text-sm">Carta</span>
                                <p class="text-xs text-gray-500 mt-1">Stripe</p>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="paypal" class="hidden peer">
                            <div class="p-4 rounded-xl border-2 border-gray-200 peer-checked:border-rosa-500 peer-checked:bg-rosa-50 text-center transition-all">
                                <span class="text-3xl block mb-2">🅿️</span>
                                <span class="font-semibold text-sm">PayPal</span>
                                <p class="text-xs text-gray-500 mt-1">Sicuro</p>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="bank_transfer" class="hidden peer">
                            <div class="p-4 rounded-xl border-2 border-gray-200 peer-checked:border-rosa-500 peer-checked:bg-rosa-50 text-center transition-all">
                                <span class="text-3xl block mb-2">🏦</span>
                                <span class="font-semibold text-sm">Bonifico</span>
                                <p class="text-xs text-gray-500 mt-1">Bancario</p>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-3xl shadow-lg p-6 sticky top-24">
                    <h2 class="font-display text-xl font-bold text-gray-800 mb-4">📋 Riepilogo</h2>

                    <div class="space-y-3 mb-4 max-h-48 overflow-y-auto">
                        @foreach($items as $item)
                        <div class="flex gap-3">
                            <div class="w-12 h-12 rounded-lg overflow-hidden flex-shrink-0" style="background:linear-gradient(135deg, #fff0f3, #f5f0ff);">
                                @if($item['product']->primaryImage)
                                <img src="{{ asset('storage/' . $item['product']->primaryImage->path) }}" class="w-full h-full object-cover">
                                @else
                                <div class="w-full h-full flex items-center justify-center text-lg">{{ $item['product']->category->icon_emoji }}</div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-800 truncate">{{ $item['product']->name }}</p>
                                <p class="text-xs text-gray-500">x{{ $item['quantity'] }}</p>
                            </div>
                            <span class="text-sm font-semibold">€{{ number_format($item['total'], 2) }}</span>
                        </div>
                        @endforeach
                    </div>

                    <div class="border-t border-gray-200 pt-3 space-y-2">
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Subtotale</span>
                            <span>€{{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Spedizione</span>
                            <span class="{{ $shipping === 0 ? 'text-green-500 font-semibold' : '' }}">{{ $shipping === 0 ? 'GRATUITA' : '€' . number_format($shipping, 2) }}</span>
                        </div>
                        <div class="border-t border-gray-200 pt-2 flex justify-between text-lg font-bold">
                            <span>Totale</span>
                            <span class="text-rosa-500">€{{ number_format($total, 2) }}</span>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary text-white px-8 py-4 rounded-full font-semibold text-lg w-full mt-6">
                        Conferma Ordine
                    </button>

                    <p class="text-xs text-gray-400 text-center mt-3">
                        🔒 Pagamento sicuro e crittografato
                    </p>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection
