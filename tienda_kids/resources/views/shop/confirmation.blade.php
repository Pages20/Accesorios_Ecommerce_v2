@extends('shop.layout')

@section('title', 'Ordine Confermato - Dolce Capelli')

@section('content')
<section class="py-20 bg-gradient-to-br from-rosa-50 to-lila-50 min-h-screen">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="bg-white rounded-3xl shadow-xl p-10">
            <div class="w-20 h-20 mx-auto bg-green-100 rounded-full flex items-center justify-center mb-6">
                <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <h1 class="font-display text-4xl font-bold text-gray-800 mb-2">Grazie! 🎉</h1>
            <p class="text-gray-500 text-lg mb-8">Il tuo ordine è stato confermato con successo.</p>

            <div class="bg-crema rounded-2xl p-6 mb-8">
                <p class="text-sm text-gray-500 mb-1">Numero Ordine</p>
                <p class="text-2xl font-bold text-rosa-500 font-mono">{{ $order->order_number }}</p>
            </div>

            <div class="text-left space-y-3 mb-8">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Email conferma</span>
                    <span class="font-medium">{{ $order->customer_email }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Spedizione a</span>
                    <span class="font-medium">{{ $order->shipping_city }}, {{ $order->shipping_country }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Metodo di pagamento</span>
                    <span class="font-medium">{{ match($order->payment_method) { 'stripe' => 'Carta', 'paypal' => 'PayPal', 'bank_transfer' => 'Bonifico', default => $order->payment_method } }}</span>
                </div>
                <div class="flex justify-between text-lg font-bold border-t border-gray-200 pt-3">
                    <span>Totale</span>
                    <span class="text-rosa-500">€{{ number_format($order->total, 2) }}</span>
                </div>
            </div>

            @if($order->payment_method === 'bank_transfer')
            <div class="bg-lila-50 rounded-xl p-4 mb-6 text-left">
                <h4 class="font-semibold text-lila-700 mb-2">🏦 Dettagli Bonifico Bancario</h4>
                <p class="text-sm text-lila-600">Intestato a: Dolce Capelli Srl</p>
                <p class="text-sm text-lila-600">IBAN: IT00 X000 0000 0000 0000 0000 000</p>
                <p class="text-sm text-lila-600">Causale: {{ $order->order_number }}</p>
            </div>
            @endif

            <a href="{{ route('shop') }}" class="btn-primary text-white px-8 py-3 rounded-full font-semibold inline-flex items-center gap-2">
                Torna allo Shop
            </a>
        </div>
    </div>
</section>
@endsection
