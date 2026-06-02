@extends('shop.layout')

@section('title', $category->name . ' - Dolce Capelli')

@section('content')
<section class="py-16 bg-gradient-to-br from-rosa-50 to-lila-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <span class="text-6xl mb-4 block">{{ $category->icon_emoji }}</span>
            <h1 class="font-display text-4xl md:text-6xl font-bold text-gray-800">{{ $category->name }}</h1>
            <p class="text-gray-500 mt-4 max-w-2xl mx-auto">{{ $category->description }}</p>
        </div>
    </div>
</section>

<section class="py-16 bg-crema">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @foreach($products as $product)
            @php
                $colors = $product->variants->pluck('color')->unique();
                $colorOrder = ['Rosa', 'Verde', 'Morado'];
                $sortedColors = collect($colorOrder)->filter(fn($c) => $colors->contains($c));
                $firstColor = $sortedColors->first() ?? $colors->first();
                $firstVariant = $product->variants->firstWhere('color', $firstColor);
                $productImg = $firstVariant?->product_image ?? ($product->primaryImage?->path ?? '');
                $modelImg = $firstVariant?->model_photo ?? '';
            @endphp
            <div class="product-card bg-white rounded-3xl overflow-hidden shadow-sm group" data-product-id="{{ $product->id }}" data-current-color="{{ $firstColor }}">
                <a href="{{ route('shop.product', $product->slug) }}" class="block">
                    <div class="relative overflow-hidden card-img-container" style="aspect-ratio:4/5; background:linear-gradient(135deg, #fff0f3, #f5f0ff);">
                        @if($productImg)
                        <img src="{{ asset('storage/' . $productImg) }}" alt="{{ $product->name }}" class="img-product w-full h-full object-cover">
                        @else
                        <div class="img-product w-full h-full flex items-center justify-center text-6xl">{{ $category->icon_emoji }}</div>
                        @endif
                        @if($modelImg)
                        <img src="{{ asset('storage/' . $modelImg) }}" alt="{{ $product->name }}" class="img-model w-full h-full object-cover">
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
                    @if($sortedColors->count() > 0)
                    <div class="flex gap-2 mt-3" data-color-selector>
                        @foreach($sortedColors as $color)
                        @php
                            $hex = $product->variants->firstWhere('color', $color)?->color_hex ?? '#ff4d7a';
                        @endphp
                        <button type="button"
                            onclick="changeCardColor(this, '{{ $product->id }}', '{{ $color }}')"
                            data-card-color="{{ $color }}"
                            class="w-7 h-7 rounded-full border-2 transition-all duration-200 hover:scale-110 {{ $loop->first ? 'ring-2 ring-rosa-400 ring-offset-1' : '' }}"
                            style="background-color: {{ $hex }}; border-color: {{ $hex === '#ffffff' ? '#e5e7eb' : 'transparent' }};">
                        </button>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-12">
            {{ $products->links() }}
        </div>
    </div>
</section>

@push('scripts')
<script>
const productData = {};
@foreach($products as $product)
productData[{{ $product->id }}] = {
    @foreach($product->variants as $v)
    '{{ $v->color }}': {
        productImage: '{{ $v->product_image ? asset('storage/' . $v->product_image) : '' }}',
        modelPhoto: '{{ $v->model_photo ? asset('storage/' . $v->model_photo) : '' }}'
    },
    @endforeach
};
@endforeach

function changeCardColor(btn, productId, color) {
    const card = btn.closest('.product-card');
    const data = productData[productId];
    if (!data || !data[color]) return;

    card.dataset.currentColor = color;

    // Update active ring
    card.querySelectorAll('[data-card-color]').forEach(b => {
        b.classList.remove('ring-2', 'ring-rosa-400', 'ring-offset-1');
    });
    btn.classList.add('ring-2', 'ring-rosa-400', 'ring-offset-1');

    // Update images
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
