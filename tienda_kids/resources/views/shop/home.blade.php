@extends('shop.layout')

@section('title', 'Dolce Capelli - Accessori Artigianali per Capelli Bambini')

@section('content')
<!-- Hero Section -->
<section class="hero-gradient min-h-screen flex items-center relative overflow-hidden">
    <div class="absolute top-20 left-10 w-32 h-32 bg-rosa-200 rounded-full opacity-20 blur-2xl floating-element"></div>
    <div class="absolute bottom-20 right-10 w-48 h-48 bg-lila-200 rounded-full opacity-20 blur-2xl floating-element"></div>
    <div class="absolute top-40 right-40 w-24 h-24 bg-rosa-300 rounded-full opacity-10 blur-xl floating-element"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10 py-20">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="animate-fade-in-up">
                <div class="inline-flex items-center gap-2 px-5 py-2.5 bg-white/80 backdrop-blur rounded-full text-rosa-600 text-sm font-semibold mb-8 shadow-sm border border-rosa-100">
                    <span class="w-2 h-2 bg-rosa-500 rounded-full animate-pulse"></span>
                    ✨ Fatto a mano con amore in Italia
                </div>
                <h1 class="font-display text-5xl md:text-7xl lg:text-8xl font-bold text-gray-800 leading-[1.1] mb-8">
                    Accessori per <br>
                    <span class="gradient-text">Capelli</span> delle<br>
                    Tue <span class="gradient-text">Bambine</span>
                </h1>
                <p class="text-lg text-gray-600 mb-10 leading-relaxed max-w-lg">
                    Accessori artigianali progettati con cura per le bambine più speciali. Materiali morbidi, sicuri e pieni di stile italiano.
                </p>
                <div class="flex flex-wrap gap-4 mb-12">
                    <a href="#productos" class="btn-primary text-white px-10 py-4 rounded-full font-semibold text-lg inline-flex items-center gap-3 shadow-xl">
                        Scopri la Collezione
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <a href="#nosotros" class="btn-secondary px-10 py-4 rounded-full font-semibold text-lg">
                        La Nostra Storia
                    </a>
                </div>
                <div class="flex items-center gap-10">
                    <div class="text-center">
                        <p class="text-4xl font-bold text-rosa-500">500+</p>
                        <p class="text-sm text-gray-500 mt-1">Mamme Felici</p>
                    </div>
                    <div class="w-px h-14 bg-gradient-to-b from-rosa-200 to-lila-200"></div>
                    <div class="text-center">
                        <p class="text-4xl font-bold text-lila-500">50+</p>
                        <p class="text-sm text-gray-500 mt-1">Design Unici</p>
                    </div>
                    <div class="w-px h-14 bg-gradient-to-b from-rosa-200 to-lila-200"></div>
                    <div class="text-center">
                        <p class="text-4xl font-bold text-rosa-500">100%</p>
                        <p class="text-sm text-gray-500 mt-1">Artigianale</p>
                    </div>
                </div>
            </div>
            <div class="relative">
                <div class="absolute inset-0 bg-gradient-to-br from-rosa-300 to-lila-300 rounded-[3rem] opacity-20 blur-3xl transform scale-110"></div>
                <div class="relative z-10">
                    <div class="w-full max-w-lg mx-auto rounded-[2.5rem] shadow-2xl bg-gradient-to-br from-rosa-100 to-lila-100 flex items-center justify-center" style="aspect-ratio:1/1;">
                        <span class="text-9xl">🎀</span>
                    </div>
                    <div class="absolute top-6 -left-6 z-20 glass rounded-2xl px-5 py-3.5 shadow-xl animate-pulse-soft">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-rosa-100 rounded-full flex items-center justify-center">
                                <span class="text-lg">🌸</span>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-800">100% Sicuro</p>
                                <p class="text-xs text-gray-500">Per bebè 0-6 anni</p>
                            </div>
                        </div>
                    </div>
                    <div class="absolute bottom-20 -right-6 z-20 glass rounded-2xl px-5 py-3.5 shadow-xl animate-pulse-soft" style="animation-delay:1s;">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-lila-100 rounded-full flex items-center justify-center">
                                <span class="text-lg">🇮🇹</span>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-800">Qualità artigianale</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Trust Badges -->
<section class="py-8 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap justify-center items-center gap-8 md:gap-16 opacity-60">
            <span class="text-sm font-semibold text-gray-400 tracking-wider">SPEDIZIONE GRATUITA</span>
            <span class="text-gray-300">|</span>
            <span class="text-sm font-semibold text-gray-400 tracking-wider">RESO GRATUITO 30 GIORNI</span>
            <span class="text-gray-300">|</span>
            <span class="text-sm font-semibold text-gray-400 tracking-wider">PAGAMENTO SICURO</span>
            <span class="text-gray-300">|</span>
            <span class="text-sm font-semibold text-gray-400 tracking-wider">ASSISTENZA 24/7</span>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section id="categorias" class="py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-20 animate-on-scroll">
            <span class="text-rosa-500 font-semibold tracking-widest uppercase text-sm">Le Nostre Categorie</span>
            <h2 class="font-display text-4xl md:text-6xl font-bold text-gray-800 mt-4 mb-5">Trova lo Stile Perfetto</h2>
            <p class="text-gray-500 max-w-2xl mx-auto text-lg">Ogni categoria è pensata per il comfort e la bellezza delle tue piccole</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($categories as $cat)
            <a href="{{ route('shop.category', $cat->slug) }}" class="category-card bg-gradient-to-br from-rosa-50 to-rosa-100 rounded-3xl p-8 text-center group animate-on-scroll delay-{{ $loop->index + 1 }}">
                <div class="cat-icon w-24 h-24 mx-auto bg-white rounded-2xl shadow-lg flex items-center justify-center mb-5 text-5xl">{{ $cat->icon_emoji }}</div>
                <h3 class="font-display text-xl font-bold text-gray-800">{{ $cat->name }}</h3>
                <p class="text-sm text-gray-500 mt-1">{{ $cat->products_count }} prodotti</p>
                <div class="mt-3 text-rosa-500 font-semibold text-sm opacity-0 group-hover:opacity-100 transition-opacity">Scopri →</div>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Products Section -->
<section id="productos" class="py-28 bg-crema">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-on-scroll">
            <span class="text-lila-500 font-semibold tracking-widest uppercase text-sm">La Nostra Collezione</span>
            <h2 class="font-display text-4xl md:text-6xl font-bold text-gray-800 mt-4 mb-5">Prodotti Artigianali</h2>
            <p class="text-gray-500 max-w-2xl mx-auto text-lg">Ogni pezzo è realizzato a mano con i migliori materiali</p>
        </div>

        <!-- Featured Products -->
        <h3 class="font-display text-2xl font-bold text-gray-800 mb-8 text-center">⭐ In Evidenza</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-16">
            @foreach($featured as $product)
            @php
                $fColors = $product->variants->pluck('color')->unique();
                $fColorOrder = ['Rosa', 'Verde', 'Morado'];
                $fSortedColors = collect($fColorOrder)->filter(fn($c) => $fColors->contains($c));
                $fFirstColor = $fSortedColors->first() ?? $fColors->first();
                $fFirstVariant = $product->variants->firstWhere('color', $fFirstColor);
                $fProductImg = $fFirstVariant?->product_image ?? ($product->primaryImage?->path ?? '');
                $fModelImg = $fFirstVariant?->model_photo ?? '';
            @endphp
            <div class="product-card bg-white rounded-3xl overflow-hidden shadow-sm group" data-product-id="{{ $product->id }}" data-current-color="{{ $fFirstColor }}">
                <a href="{{ route('shop.product', $product->slug) }}" class="block">
                    <div class="relative overflow-hidden card-img-container" style="aspect-ratio:4/5; background:linear-gradient(135deg, #fff0f3, #f5f0ff);">
                        @if($fProductImg)
                        <img src="{{ asset('storage/' . $fProductImg) }}" alt="{{ $product->name }}" class="img-product w-full h-full object-cover">
                        @else
                        <div class="img-product w-full h-full flex items-center justify-center text-6xl">🎀</div>
                        @endif
                        @if($fModelImg)
                        <img src="{{ asset('storage/' . $fModelImg) }}" alt="{{ $product->name }}" class="img-model w-full h-full object-cover">
                        @endif
                        @if($product->is_new)
                        <span class="absolute top-3 left-3 bg-gradient-to-r from-rosa-500 to-lila-500 text-white text-xs font-bold px-3 py-1 rounded-full">NUOVO</span>
                        @endif
                        @if($product->compare_price)
                        <span class="absolute top-3 right-3 bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full">-{{ round((1 - $product->price / $product->compare_price) * 100) }}%</span>
                        @endif
                    </div>
                </a>
                <div class="p-5">
                    <h4 class="font-semibold text-gray-800">{{ $product->name }}</h4>
                    <div class="flex items-center gap-2 mt-2">
                        <span class="text-lg font-bold text-rosa-500">€{{ number_format($product->price, 2) }}</span>
                        @if($product->compare_price)
                        <span class="text-sm text-gray-400 line-through">€{{ number_format($product->compare_price, 2) }}</span>
                        @endif
                    </div>
                    @if($fSortedColors->count() > 0)
                    <div class="flex gap-2 mt-3" data-color-selector>
                        @foreach($fSortedColors as $color)
                        @php
                            $fHex = $product->variants->firstWhere('color', $color)?->color_hex ?? '#ff4d7a';
                        @endphp
                        <button type="button"
                            onclick="changeCardColor(this, '{{ $product->id }}', '{{ $color }}')"
                            data-card-color="{{ $color }}"
                            class="w-7 h-7 rounded-full border-2 transition-all duration-200 hover:scale-110 {{ $loop->first ? 'ring-2 ring-rosa-400 ring-offset-1' : '' }}"
                            style="background-color: {{ $fHex }}; border-color: {{ $fHex === '#ffffff' ? '#e5e7eb' : 'transparent' }};">
                        </button>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-4 gap-8">
            <div class="text-center p-8 rounded-3xl hover:bg-rosa-50 transition-colors animate-on-scroll delay-1">
                <div class="w-16 h-16 mx-auto bg-rosa-100 rounded-2xl flex items-center justify-center mb-5">
                    <svg class="w-8 h-8 text-rosa-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <h3 class="font-display text-lg font-bold text-gray-800 mb-2">100% Artigianale</h3>
                <p class="text-sm text-gray-500">Ogni accessorio fatto a mano con dedizione</p>
            </div>
            <div class="text-center p-8 rounded-3xl hover:bg-lila-50 transition-colors animate-on-scroll delay-2">
                <div class="w-16 h-16 mx-auto bg-lila-100 rounded-2xl flex items-center justify-center mb-5">
                    <svg class="w-8 h-8 text-lila-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h3 class="font-display text-lg font-bold text-gray-800 mb-2">Sicuro per Bebè</h3>
                <p class="text-sm text-gray-500">Materiali ipoallergenici certificati</p>
            </div>
            <div class="text-center p-8 rounded-3xl hover:bg-rosa-50 transition-colors animate-on-scroll delay-3">
                <div class="w-16 h-16 mx-auto bg-rosa-100 rounded-2xl flex items-center justify-center mb-5">
                    <svg class="w-8 h-8 text-rosa-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <h3 class="font-display text-lg font-bold text-gray-800 mb-2">Spedizione Gratuita</h3>
                <p class="text-sm text-gray-500">Per ordini superiori a €25 in Italia</p>
            </div>
            <div class="text-center p-8 rounded-3xl hover:bg-lila-50 transition-colors animate-on-scroll delay-4">
                <div class="w-16 h-16 mx-auto bg-lila-100 rounded-2xl flex items-center justify-center mb-5">
                    <svg class="w-8 h-8 text-lila-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                </div>
                <h3 class="font-display text-lg font-bold text-gray-800 mb-2">Pagamento Sicuro</h3>
                <p class="text-sm text-gray-500">Stripe, PayPal, Bonifico Bancario</p>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="nosotros" class="py-28 bg-gradient-to-br from-rosa-50 via-white to-lila-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="relative animate-on-scroll">
                <div class="absolute -inset-4 bg-gradient-to-br from-rosa-200 to-lila-200 rounded-[2rem] opacity-30 blur-2xl"></div>
                <div class="relative rounded-[2rem] shadow-2xl w-full bg-gradient-to-br from-rosa-100 to-lila-100 flex items-center justify-center" style="aspect-ratio:4/3;">
                    <span class="text-9xl">🇮🇹</span>
                </div>
                <div class="absolute -bottom-6 -right-6 bg-gradient-to-br from-rosa-500 to-lila-500 rounded-2xl p-6 text-white shadow-xl animate-pulse-soft">
                    <p class="text-3xl font-bold">3+</p>
                    <p class="text-sm opacity-90">Anni di esperienza</p>
                </div>
            </div>
            <div class="animate-on-scroll delay-2">
                <span class="text-rosa-500 font-semibold tracking-widest uppercase text-sm">La Nostra Storia</span>
                <h2 class="font-display text-4xl md:text-5xl font-bold text-gray-800 mt-4 mb-8">Fatto con <span class="gradient-text">Amore</span> dall'Italia</h2>
                <p class="text-gray-600 mb-6 leading-relaxed text-lg">
                    Dolce Capelli nasce dall'amore di una mamma italiana che voleva creare accessori unici e sicuri per la sua bambina. Ogni pezzo è realizzato a mano nel nostro laboratorio a Milano, utilizzando materiali di prima qualità.
                </p>
                <p class="text-gray-600 mb-8 leading-relaxed">
                    La nostra missione è far sentire ogni bambina speciale con accessori che combinano eleganza, comfort e sicurezza. Lavoriamo con tessuti organici e componenti privi di nichel.
                </p>
                <div class="space-y-4 mb-8">
                    <div class="flex items-center gap-4 p-3 rounded-xl hover:bg-white/60 transition-colors">
                        <div class="w-8 h-8 bg-rosa-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-rosa-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        </div>
                        <span class="text-gray-700 font-medium">Materiali organici e certificati</span>
                    </div>
                    <div class="flex items-center gap-4 p-3 rounded-xl hover:bg-white/60 transition-colors">
                        <div class="w-8 h-8 bg-lila-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-lila-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        </div>
                        <span class="text-gray-700 font-medium">Design esclusivi fatti a mano</span>
                    </div>
                    <div class="flex items-center gap-4 p-3 rounded-xl hover:bg-white/60 transition-colors">
                        <div class="w-8 h-8 bg-rosa-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-rosa-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        </div>
                        <span class="text-gray-700 font-medium">Sicuro per pelli sensibili</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contacto" class="py-28 bg-gradient-to-br from-rosa-50 via-white to-lila-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-20 animate-on-scroll">
            <span class="text-rosa-500 font-semibold tracking-widest uppercase text-sm">Contattaci</span>
            <h2 class="font-display text-4xl md:text-6xl font-bold text-gray-800 mt-4 mb-5">Hai Qualche Domanda?</h2>
            <p class="text-gray-500 max-w-2xl mx-auto text-lg">Siamo qui per aiutarti. Scrivici e ti risponderemo il prima possibile.</p>
        </div>
        <div class="grid md:grid-cols-2 gap-12 max-w-5xl mx-auto">
            <div class="space-y-8 animate-on-scroll">
                <div class="flex items-start gap-4 p-4 rounded-2xl hover:bg-white/60 transition-colors">
                    <div class="w-14 h-14 bg-rosa-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-7 h-7 text-rosa-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-800 text-lg">Email</h4>
                        <p class="text-gray-500">info@dolcecapelli.it</p>
                    </div>
                </div>
                <div class="flex items-start gap-4 p-4 rounded-2xl hover:bg-white/60 transition-colors">
                    <div class="w-14 h-14 bg-lila-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-7 h-7 text-lila-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-800 text-lg">Telefono</h4>
                        <p class="text-gray-500">+39 02 1234 5678</p>
                    </div>
                </div>
                <div class="flex items-start gap-4 p-4 rounded-2xl hover:bg-white/60 transition-colors">
                    <div class="w-14 h-14 bg-rosa-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-7 h-7 text-rosa-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-800 text-lg">Indirizzo</h4>
                        <p class="text-gray-500">Via Montenapoleone 8, Milano, Italia</p>
                    </div>
                </div>
            </div>
            <div class="animate-on-scroll delay-2">
                <form class="bg-white rounded-3xl p-8 shadow-lg">
                    <div class="space-y-4">
                        <input type="text" placeholder="Il tuo nome" class="w-full px-4 py-3 rounded-xl border border-gray-200">
                        <input type="email" placeholder="La tua email" class="w-full px-4 py-3 rounded-xl border border-gray-200">
                        <textarea rows="4" placeholder="Il tuo messaggio" class="w-full px-4 py-3 rounded-xl border border-gray-200"></textarea>
                        <button type="submit" class="btn-primary text-white px-8 py-3 rounded-full font-semibold w-full">Invia Messaggio</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
const productData = {};
@foreach(array_merge($featured->toArray(), $newProducts->toArray()) as $product)
@if(!isset($productData[$product['id']]))
productData[{{ $product['id'] }}] = {
    @foreach(collect($product['variants'] ?? []) as $v)
    '{{ $v['color'] }}': {
        productImage: '{{ $v['product_image'] ? asset('storage/' . $v['product_image']) : '' }}',
        modelPhoto: '{{ $v['model_photo'] ? asset('storage/' . $v['model_photo']) : '' }}'
    },
    @endforeach
};
@endif
@endforeach

function changeCardColor(btn, productId, color) {
    const card = btn.closest('.product-card');
    const data = productData[productId];
    if (!data || !data[color]) return;

    card.dataset.currentColor = color;

    card.querySelectorAll('[data-card-color]').forEach(b => {
        b.classList.remove('ring-2', 'ring-rosa-400', 'ring-offset-1');
    });
    btn.classList.add('ring-2', 'ring-rosa-400', 'ring-offset-1');

    const container = card.querySelector('.card-img-container');
    const productImg = container.querySelector('.img-product');
    const modelImg = container.querySelector('.img-model');

    if (data[color].productImage && productImg) {
        productImg.src = data[color].productImage;
    }
    if (data[color].modelPhoto && modelImg) {
        modelImg.src = data[color].modelPhoto;
        modelImg.style.display = 'block';
    } else if (modelImg) {
        modelImg.style.display = 'none';
    }
}
</script>
@endpush
@endsection
