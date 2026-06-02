@extends('shop.layout')

@section('title', $product->name . ' - Dolce Capelli')

@section('content')
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-500 mb-8">
            <a href="{{ route('shop') }}" class="hover:text-rosa-500">Home</a> /
            <a href="{{ route('shop.category', $product->category->slug) }}" class="hover:text-rosa-500">{{ $product->category->name }}</a> /
            <span class="text-gray-800">{{ $product->name }}</span>
        </nav>

        <div class="flex gap-3">

            <!-- LEFT: Thumbnails (product + model) -->
            <div class="w-28 flex-shrink-0">
                <div class="space-y-2" id="thumbnailList">
                    <!-- Product images first -->
                    @forelse($product->images as $img)
                    <button onclick="changeMainImage(this, '{{ asset('storage/' . $img->path) }}')" class="thumb-btn w-full rounded-xl overflow-hidden border-2 transition-all duration-300 {{ $loop->first ? 'border-rosa-500 opacity-100' : 'border-transparent opacity-40 hover:opacity-70' }}" style="aspect-ratio:1/1; height:100px;">
                        <img src="{{ asset('storage/' . $img->path) }}" class="w-full h-full object-cover">
                    </button>
                    @empty
                    <div class="rounded-xl overflow-hidden border border-rosa-100 opacity-30" style="aspect-ratio:1/1; height:100px; background:linear-gradient(135deg, #fff0f3, #f5f0ff);">
                        <div class="w-full h-full flex items-center justify-center"><span class="text-2xl">{{ $product->category->icon_emoji }}</span></div>
                    </div>
                    @endforelse

                    <!-- Model photos below -->
                    @foreach($product->modelPhotos as $photo)
                    <button onclick="changeMainImage(this, '{{ asset('storage/' . $photo->path) }}')" class="thumb-btn w-full rounded-xl overflow-hidden border-2 transition-all duration-300 border-transparent opacity-40 hover:opacity-70" style="aspect-ratio:3/4; height:100px;">
                        <img src="{{ asset('storage/' . $photo->path) }}" class="w-full h-full object-cover">
                    </button>
                    @endforeach
                </div>
            </div>

            <!-- CENTER: Main Image -->
            <div class="flex-1 max-w-[600px]">
                <div id="mainImageContainer" class="rounded-3xl overflow-hidden shadow-lg mb-4 img-zoom-container relative" style="aspect-ratio:1/1; background:linear-gradient(135deg, #fff0f3, #f5f0ff);">
                    <img id="mainImage" src="{{ $product->images->count() > 0 ? asset('storage/' . $product->images->first()->path) : 'https://placehold.co/600x600/fff0f3/ff4d7a?text=' . urlencode($product->name) }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition-opacity duration-300">
                    @if($product->is_new)
                    <span class="absolute top-4 left-4 bg-gradient-to-r from-rosa-500 to-lila-500 text-white text-xs font-bold px-3 py-1.5 rounded-full">NUOVO</span>
                    @endif
                    @if($product->compare_price)
                    <span class="absolute top-4 right-4 bg-red-500 text-white text-xs font-bold px-3 py-1.5 rounded-full">-{{ round((1 - $product->price / $product->compare_price) * 100) }}%</span>
                    @endif
                </div>
            </div>

            <!-- RIGHT: Product Info -->
            <div class="w-80 flex-shrink-0 pl-8">
                <div class="sticky top-4 max-h-[600px] overflow-y-auto px-3 pr-4 scrollbar-thin">
                <!-- Header Section -->
                <div class="pb-5 border-b border-rosa-100">
                    <h1 class="font-display text-3xl font-bold text-gray-800">{{ $product->name }}</h1>

                    <div class="flex items-center gap-3 mt-3">
                        <span id="priceDisplay" class="text-3xl font-bold text-rosa-500">€{{ number_format($product->price, 2) }}</span>
                        @if($product->compare_price)
                        <span class="text-lg text-gray-400 line-through">€{{ number_format($product->compare_price, 2) }}</span>
                        <span class="bg-red-100 text-red-600 text-xs font-bold px-2 py-0.5 rounded-full">-{{ round((1 - $product->price / $product->compare_price) * 100) }}%</span>
                        @endif
                    </div>

                    <div class="flex items-center gap-2 mt-2">
                        <div class="flex text-yellow-400">★★★★★</div>
                        <span class="text-sm text-gray-500">(24 recensioni)</span>
                    </div>

                    <p class="text-gray-600 mt-4 leading-relaxed text-sm">{{ $product->description }}</p>
                </div>

                @php
                    $variants = $product->variants;
                    $colorOrder = ['Rosa', 'Verde', 'Morado'];
                    $allColors = $variants->pluck('color')->unique();
                    $colors = collect($colorOrder)->filter(fn($c) => $allColors->contains($c));
                    $materials = $variants->pluck('style')->unique()->filter();
                    $defaultVariant = $variants->firstWhere('is_default', true) ?? $variants->first();
                @endphp

                <!-- Selectors Section -->
                <div class="py-5 px-1 border-b border-rosa-100">
                    <!-- COLOR SELECTOR (circles with tooltip) -->
                    @if($colors->count() > 0)
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Colore: <span class="font-normal text-gray-500">{{ $defaultVariant?->color ?? 'Rosa' }}</span>
                        </label>
                        <div class="flex gap-2" id="colorSelector">
                            @foreach($colors as $color)
                            @php
                                $hex = $variants->firstWhere('color', $color)?->color_hex ?? '#ff4d7a';
                                $isActive = ($defaultVariant?->color ?? 'Rosa') === $color;
                            @endphp
                            <button type="button"
                                onclick="selectColor('{{ $color }}')"
                                data-color="{{ $color }}"
                                data-tooltip="{{ $color }}"
                                class="color-circle tooltip w-9 h-9 rounded-full border-2 transition-all duration-200 hover:scale-110 {{ $isActive ? 'ring-2 ring-rosa-400 ring-offset-2 scale-110' : '' }}"
                                style="background-color: {{ $hex }}; border-color: {{ $hex === '#ffffff' ? '#e5e7eb' : 'transparent' }};">
                            </button>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- MATERIAL SELECTOR (pills with tooltip) -->
                    @if($materials->count() > 1)
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Materiale: <span class="font-normal text-gray-500">{{ $defaultVariant?->style ?? $materials->first() }}</span>
                        </label>
                        <div class="flex gap-2 flex-wrap" id="materialSelector">
                            @foreach($materials as $material)
                            @php
                                $isActive = ($defaultVariant?->style ?? $materials->first()) === $material;
                            @endphp
                            <button type="button"
                                onclick="selectMaterial('{{ $material }}')"
                                data-material="{{ $material }}"
                                data-tooltip="{{ $material }}"
                                class="material-btn tooltip px-5 py-2.5 rounded-full text-sm font-medium border-2 transition-all duration-200 hover:scale-105 {{ $isActive ? 'border-rosa-500 bg-rosa-50 text-rosa-600 shadow-sm' : 'border-gray-200 text-gray-500 hover:border-rosa-300' }}">
                                {{ $material }}
                            </button>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Stock & Cart Section -->
                <div class="py-3 border-b border-rosa-100">
                    <!-- Stock -->
                    <div id="stockInfo" class="flex items-center gap-2 text-sm {{ ($defaultVariant?->stock ?? 0) > 10 ? 'text-green-600' : 'text-orange-500' }}">
                        <span class="w-2 h-2 rounded-full {{ ($defaultVariant?->stock ?? 0) > 10 ? 'bg-green-500' : 'bg-orange-500' }}"></span>
                        <span id="stockText">{{ ($defaultVariant?->stock ?? 0) > 10 ? 'Disponibile' : 'Ultimi pezzi!' }}</span>
                    </div>

                    <!-- ADD TO CART -->
                    <form action="{{ route('cart.add', $product->id) }}" method="POST" id="addToCartForm" class="mt-3">
                        @csrf
                        <input type="hidden" name="quantity" value="1" id="quantityInput">
                        <input type="hidden" name="variant_id" id="selectedVariantId" value="{{ $defaultVariant?->id }}">

                        <button type="submit" class="btn-primary text-white px-6 py-3.5 rounded-full font-semibold w-full flex items-center justify-center gap-2 text-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            Aggiungi al Carrello
                        </button>
                    </form>
                </div>

                <!-- Trust Section -->
                <div class="py-3">
                    <div class="space-y-3 text-sm text-gray-600">
                        <div class="flex items-center gap-3 p-2 rounded-lg bg-rosa-50/50"><span class="text-lg">🚚</span> <span>Spedizione gratuita sopra €25</span></div>
                        <div class="flex items-center gap-3 p-2 rounded-lg bg-rosa-50/50"><span class="text-lg">🔄</span> <span>Reso gratuito 30 giorni</span></div>
                        <div class="flex items-center gap-3 p-2 rounded-lg bg-rosa-50/50"><span class="text-lg">🇮🇹</span> <span>Fatto a mano in Italia</span></div>
                        <div class="flex items-center gap-3 p-2 rounded-lg bg-rosa-50/50"><span class="text-lg">💝</span> <span>100% Artigianale</span></div>
                    </div>
                </div>
            </div>
            </div>
        </div>

        @if($related->count() > 0)
        <section class="mt-20">
            <h2 class="font-display text-3xl font-bold text-gray-800 mb-8 text-center">Potrebbe Piacer Anche</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($related as $rel)
                @php
                    $rColors = $rel->variants->pluck('color')->unique();
                    $rColorOrder = ['Rosa', 'Verde', 'Morado'];
                    $rSortedColors = collect($rColorOrder)->filter(fn($c) => $rColors->contains($c));
                    $rFirstColor = $rSortedColors->first() ?? $rColors->first();
                    $rFirstVariant = $rel->variants->firstWhere('color', $rFirstColor);
                    $rProductImg = $rFirstVariant?->product_image ?? ($rel->primaryImage?->path ?? '');
                    $rModelImg = $rFirstVariant?->model_photo ?? '';
                @endphp
                <div class="product-card bg-white rounded-3xl overflow-hidden shadow-sm group" data-product-id="{{ $rel->id }}" data-current-color="{{ $rFirstColor }}">
                    <a href="{{ route('shop.product', $rel->slug) }}" class="block">
                        <div class="relative overflow-hidden card-img-container" style="aspect-ratio:4/5; background:linear-gradient(135deg, #fff0f3, #f5f0ff);">
                            @if($rProductImg)
                            <img src="{{ asset('storage/' . $rProductImg) }}" alt="{{ $rel->name }}" class="img-product w-full h-full object-cover">
                            @else
                            <div class="img-product w-full h-full flex items-center justify-center text-6xl">{{ $rel->category->icon_emoji }}</div>
                            @endif
                            @if($rModelImg)
                            <img src="{{ asset('storage/' . $rModelImg) }}" alt="{{ $rel->name }}" class="img-model w-full h-full object-cover">
                            @endif
                        </div>
                    </a>
                    <div class="p-5">
                        <h4 class="font-semibold text-gray-800">{{ $rel->name }}</h4>
                        <span class="text-lg font-bold text-rosa-500 mt-1 block">€{{ number_format($rel->price, 2) }}</span>
                        @if($rSortedColors->count() > 0)
                        <div class="flex gap-2 mt-3" data-color-selector>
                            @foreach($rSortedColors as $color)
                            @php
                                $rHex = $rel->variants->firstWhere('color', $color)?->color_hex ?? '#ff4d7a';
                            @endphp
                            <button type="button"
                                onclick="changeCardColor(this, '{{ $rel->id }}', '{{ $color }}')"
                                data-card-color="{{ $color }}"
                                class="w-7 h-7 rounded-full border-2 transition-all duration-200 hover:scale-110 {{ $loop->first ? 'ring-2 ring-rosa-400 ring-offset-1' : '' }}"
                                style="background-color: {{ $rHex }}; border-color: {{ $rHex === '#ffffff' ? '#e5e7eb' : 'transparent' }};">
                            </button>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @endif
    </div>
</section>

@push('scripts')
<script>
const basePrice = {{ $product->price }};
const variants = [
    @foreach($product->variants as $v)
    { id: {{ $v->id }}, color: '{{ $v->color }}', material: '{{ $v->style }}', priceExtra: {{ $v->price_extra }}, stock: {{ $v->stock }}, productImage: '{{ $v->product_image ? asset('storage/' . $v->product_image) : '' }}', modelPhoto: '{{ $v->model_photo ? asset('storage/' . $v->model_photo) : '' }}' },
    @endforeach
];

let currentColor = '{{ $defaultVariant?->color ?? 'Rosa' }}';
let currentMaterial = '{{ $defaultVariant?->style ?? '' }}';

function changeMainImage(btn, src) {
    const img = document.getElementById('mainImage');
    img.style.opacity = '0';
    setTimeout(() => { img.src = src; img.style.opacity = '1'; }, 150);
    document.querySelectorAll('.thumb-btn').forEach(b => {
        b.classList.remove('border-rosa-500', 'opacity-100');
        b.classList.add('border-transparent', 'opacity-40');
    });
    btn.classList.remove('border-transparent', 'opacity-40');
    btn.classList.add('border-rosa-500', 'opacity-100');
}

function selectColor(color) {
    currentColor = color;
    document.querySelector('#colorSelector').previousElementSibling.querySelector('span').textContent = color;
    updateVariant();

    document.querySelectorAll('.color-circle').forEach(btn => {
        if (btn.dataset.color === color) {
            btn.classList.add('ring-2', 'ring-rosa-400', 'ring-offset-2', 'scale-110');
        } else {
            btn.classList.remove('ring-2', 'ring-rosa-400', 'ring-offset-2', 'scale-110');
        }
    });
}

function selectMaterial(material) {
    currentMaterial = material;
    document.querySelector('#materialSelector').previousElementSibling.querySelector('span').textContent = material;
    updateVariant();

    document.querySelectorAll('.material-btn').forEach(btn => {
        if (btn.dataset.material === material) {
            btn.classList.add('border-rosa-500', 'bg-rosa-50', 'text-rosa-600', 'shadow-sm');
            btn.classList.remove('border-gray-200', 'text-gray-500');
        } else {
            btn.classList.remove('border-rosa-500', 'bg-rosa-50', 'text-rosa-600', 'shadow-sm');
            btn.classList.add('border-gray-200', 'text-gray-500');
        }
    });
}

function updateVariant() {
    let match = null;
    for (const v of variants) {
        if (v.color === currentColor && v.material === currentMaterial) { match = v; break; }
    }
    if (!match) {
        for (const v of variants) {
            if (v.color === currentColor) { match = v; break; }
        }
    }
    if (!match) match = variants[0];

    document.getElementById('selectedVariantId').value = match.id;
    document.getElementById('priceDisplay').textContent = '€' + (basePrice + match.priceExtra).toFixed(2);

    // Get images: exact color + material match, or just color
    const variantImages = [];
    
    // First try exact match
    variants.forEach(v => {
        if (v.color === currentColor && v.material === currentMaterial) {
            if (v.productImage) variantImages.push(v.productImage);
            if (v.modelPhoto) variantImages.push(v.modelPhoto);
        }
    });

    // If no images, show images for this color (first variant with images)
    if (variantImages.length === 0) {
        for (const v of variants) {
            if (v.color === currentColor && (v.productImage || v.modelPhoto)) {
                if (v.productImage) variantImages.push(v.productImage);
                if (v.modelPhoto) variantImages.push(v.modelPhoto);
                break;
            }
        }
    }

    // Update thumbnails
    const container = document.getElementById('thumbnailList');
    if (variantImages.length > 0) {
        let html = '';
        variantImages.forEach((src, idx) => {
            const isProduct = src.includes('products/');
            const height = isProduct ? '100px' : '100px';
            const aspect = isProduct ? '1/1' : '3/4';
            html += '<button onclick="changeMainImage(this, \'' + src + '\')" class="thumb-btn w-full rounded-xl overflow-hidden border-2 transition-all duration-300 ' + (idx === 0 ? 'border-rosa-500 opacity-100' : 'border-transparent opacity-40 hover:opacity-70') + '" style="aspect-ratio:' + aspect + '; height:' + height + ';">';
            html += '<img src="' + src + '" class="w-full h-full object-cover">';
            html += '</button>';
        });
        container.innerHTML = html;

        // Change main image to first variant image
        const img = document.getElementById('mainImage');
        img.style.opacity = '0';
        setTimeout(() => { img.src = variantImages[0]; img.style.opacity = '1'; }, 150);
    }

    if (match.stock > 10) {
        document.getElementById('stockInfo').className = 'flex items-center gap-2 mt-5 text-sm text-green-600';
        document.querySelector('#stockInfo span:first-child').className = 'w-2 h-2 rounded-full bg-green-500';
        document.getElementById('stockText').textContent = 'Disponibile';
    } else {
        document.getElementById('stockInfo').className = 'flex items-center gap-2 mt-5 text-sm text-orange-500';
        document.querySelector('#stockInfo span:first-child').className = 'w-2 h-2 rounded-full bg-orange-500';
        document.getElementById('stockText').textContent = 'Ultimi pezzi!';
    }
}

// Related products card color change
const relatedProductData = {};
@foreach($related as $rel)
relatedProductData[{{ $rel->id }}] = {
    @foreach($rel->variants as $v)
    '{{ $v->color }}': {
        productImage: '{{ $v->product_image ? asset('storage/' . $v->product_image) : '' }}',
        modelPhoto: '{{ $v->model_photo ? asset('storage/' . $v->model_photo) : '' }}'
    },
    @endforeach
};
@endforeach

function changeCardColor(btn, productId, color) {
    const card = btn.closest('.product-card');
    const data = relatedProductData[productId];
    if (!data || !data[color]) return;

    card.dataset.currentColor = color;
    card.querySelectorAll('[data-card-color]').forEach(b => {
        b.classList.remove('ring-2', 'ring-rosa-400', 'ring-offset-1');
    });
    btn.classList.add('ring-2', 'ring-rosa-400', 'ring-offset-1');

    const container = card.querySelector('.card-img-container');
    const productImg = container.querySelector('.img-product');
    const modelImg = container.querySelector('.img-model');

    if (data[color].productImage && productImg) productImg.src = data[color].productImage;
    if (data[color].modelPhoto && modelImg) {
        modelImg.src = data[color].modelPhoto;
        modelImg.style.display = 'block';
    } else if (modelImg) modelImg.style.display = 'none';
}
</script>
@endpush
@endsection
