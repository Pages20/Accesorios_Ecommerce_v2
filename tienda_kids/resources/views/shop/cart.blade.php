@extends('shop.layout')

@section('title', 'Carrello - Dolce Capelli')

@section('content')
<section class="py-12 bg-gradient-to-br from-rosa-50 to-lila-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-display text-4xl font-bold text-gray-800 text-center mb-8">🛒 Il Tuo Carrello</h1>

        @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 text-center">
            {{ session('success') }}
        </div>
        @endif

        @if(count($items) > 0)
        <div class="bg-white rounded-3xl shadow-lg overflow-hidden">
            @foreach($items as $item)
            <div class="p-6 border-b border-gray-100 last:border-b-0">
                <div class="flex gap-4">
                    <div class="w-24 h-24 rounded-xl overflow-hidden flex-shrink-0" style="background:linear-gradient(135deg, #fff0f3, #f5f0ff);">
                        @if($item['product']->primaryImage)
                        <img src="{{ asset('storage/' . $item['product']->primaryImage->path) }}" class="w-full h-full object-cover">
                        @else
                        <div class="w-full h-full flex items-center justify-center text-3xl">{{ $item['product']->category->icon_emoji }}</div>
                        @endif
                    </div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-800">{{ $item['product']->name }}</h3>
                        @if(count($item['customizations']) > 0)
                        <div class="mt-1 text-sm text-lila-600">
                            @foreach($item['customizations'] as $key => $val)
                            @if(is_array($val) && isset($val['value']))
                            <span class="inline-block bg-lila-50 px-2 py-0.5 rounded mr-1">{{ $val['value'] }}</span>
                            @endif
                            @endforeach
                        </div>
                        @endif
                        <div class="flex items-center justify-between mt-3">
                            <form action="{{ route('cart.update', $item['product']->id) }}" method="POST" class="flex items-center border border-gray-200 rounded-full">
                                @csrf
                                <button type="submit" name="quantity" value="{{ max(1, $item['quantity'] - 1) }}" class="px-3 py-1 text-gray-600 hover:text-rosa-500">-</button>
                                <span class="px-3 font-semibold text-sm">{{ $item['quantity'] }}</span>
                                <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}" class="px-3 py-1 text-gray-600 hover:text-rosa-500">+</button>
                            </form>
                            <div class="text-right">
                                <span class="font-bold text-rosa-500">€{{ number_format($item['total'], 2) }}</span>
                                <form action="{{ route('cart.remove', $item['product']->id) }}" method="POST" class="mt-1">
                                    @csrf
                                    <button type="submit" class="text-xs text-gray-400 hover:text-red-500">Rimuovi</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Summary -->
        <div class="mt-8 bg-white rounded-3xl shadow-lg p-6">
            <div class="space-y-3">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotale</span>
                    <span>€{{ number_format($total, 2) }}</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Spedizione</span>
                    <span class="{{ $total >= 25 ? 'text-green-500 font-semibold' : '' }}">{{ $total >= 25 ? 'GRATUITA' : '€4.90' }}</span>
                </div>
                @if($total < 25)
                <div class="bg-rosa-50 text-rosa-600 text-sm p-3 rounded-xl text-center">
                    Aggiungi €{{ number_format(25 - $total, 2) }} per la spedizione gratuita! 🚚
                </div>
                @endif
                <div class="border-t border-gray-200 pt-3 flex justify-between text-xl font-bold">
                    <span>Totale</span>
                    <span class="text-rosa-500">€{{ number_format($total + ($total >= 25 ? 0 : 4.90), 2) }}</span>
                </div>
            </div>
            <a href="{{ route('checkout') }}" class="btn-primary text-white px-8 py-4 rounded-full font-semibold text-lg w-full flex items-center justify-center gap-3 mt-6">
                Procedi al Checkout
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        @else
        <div class="bg-white rounded-3xl shadow-lg p-12 text-center">
            <span class="text-6xl block mb-4">🛒</span>
            <h2 class="font-display text-2xl font-bold text-gray-800 mb-2">Il carrello è vuoto</h2>
            <p class="text-gray-500 mb-6">Scopri la nostra collezione e trova l'accessorio perfetto!</p>
            <a href="{{ route('shop') }}" class="btn-primary text-white px-8 py-3 rounded-full font-semibold inline-flex items-center gap-2">
                Scopri i Prodotti
            </a>
        </div>
        @endif
    </div>
</section>
@endsection
