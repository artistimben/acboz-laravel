@extends('layouts.app')

@section('title', $product->name . ' - Boz Tech Bilişim')
@section('description', $product->short_description ?: Str::limit($product->description, 160))

@section('content')
<!-- Breadcrumb -->
<section class="bg-gray-50 py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-4">
                <li>
                    <a href="{{ route('home') }}" class="text-gray-500 hover:text-gray-700">Ana Sayfa</a>
                </li>
                <li>
                    <span class="text-gray-500">/</span>
                </li>
                <li>
                    <a href="{{ route('store.index') }}" class="text-gray-500 hover:text-gray-700">Mağaza</a>
                </li>
                <li>
                    <span class="text-gray-500">/</span>
                </li>
                <li>
                    <a href="{{ route('store.category', $product->category->slug) }}" class="text-gray-500 hover:text-gray-700">{{ $product->category->name }}</a>
                </li>
                <li>
                    <span class="text-gray-500">/</span>
                </li>
                <li>
                    <span class="text-gray-900 font-medium">{{ $product->name }}</span>
                </li>
            </ol>
        </nav>
    </div>
</section>

<!-- Product Detail -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Product Image -->
            <div>
                <div class="aspect-w-4 aspect-h-3 bg-gray-100 rounded-xl overflow-hidden">
                    <img src="{{ $product->image ?: 'https://via.placeholder.com/600x400/4F46E5/FFFFFF?text=' . urlencode($product->name) }}" 
                         alt="{{ $product->name }}" 
                         class="w-full h-full object-cover">
                </div>
                
                @if($product->gallery && count($product->gallery) > 0)
                <div class="grid grid-cols-4 gap-4 mt-4">
                    @foreach($product->gallery as $image)
                    <div class="aspect-w-1 aspect-h-1 bg-gray-100 rounded-lg overflow-hidden">
                        <img src="{{ $image }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Product Info -->
            <div>
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                            {{ $product->category->name }}
                        </span>
                        @if($product->is_featured)
                            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">
                                Öne Çıkan
                            </span>
                        @endif
                    </div>
                    
                    <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $product->name }}</h1>
                    
                    <div class="flex items-center space-x-4 mb-6">
                        @if($product->sale_price)
                            <span class="text-4xl font-bold text-gray-900">₺{{ number_format($product->sale_price, 2) }}</span>
                            <span class="text-2xl text-gray-500 line-through">₺{{ number_format($product->price, 2) }}</span>
                            <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-medium">
                                %{{ $product->discount_percentage }} İndirim
                            </span>
                        @else
                            <span class="text-4xl font-bold text-gray-900">₺{{ number_format($product->price, 2) }}</span>
                        @endif
                    </div>
                </div>

                <div class="mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Açıklama</h3>
                    <p class="text-gray-600 leading-relaxed">{{ $product->description }}</p>
                </div>

                @if($product->features && count($product->features) > 0)
                <div class="mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Özellikler</h3>
                    <ul class="space-y-2">
                        @foreach($product->features as $feature)
                        <li class="flex items-center">
                            <span class="text-green-500 mr-3">✓</span>
                            <span class="text-gray-600">{{ $feature }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="flex flex-col sm:flex-row gap-4 mb-8">
                    @if($product->demo_url)
                    <a href="{{ $product->demo_url }}" target="_blank" 
                       class="flex-1 bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold text-center hover:bg-blue-700 transition-colors">
                        Demo Görüntüle
                    </a>
                    @endif
                    
                    @if($product->documentation_url)
                    <a href="{{ $product->documentation_url }}" target="_blank" 
                       class="flex-1 bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold text-center hover:bg-gray-700 transition-colors">
                        Dokümantasyon
                    </a>
                    @endif
                </div>

                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Satın Alma</h3>
                    <p class="text-gray-600 mb-4">
                        Bu ürün hakkında daha fazla bilgi almak veya satın almak için bizimle iletişime geçin.
                    </p>
                    <a href="#contact" 
                       class="w-full bg-green-600 text-white px-6 py-3 rounded-lg font-semibold text-center hover:bg-green-700 transition-colors">
                        İletişime Geç
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
@if($relatedProducts->count() > 0)
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">İlgili Ürünler</h2>
            <p class="text-xl text-gray-600">Bu kategoriye ait diğer ürünler</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedProducts as $relatedProduct)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                <div class="relative">
                    <img src="{{ $relatedProduct->image ?: 'https://via.placeholder.com/300x200/4F46E5/FFFFFF?text=' . urlencode($relatedProduct->name) }}" 
                         alt="{{ $relatedProduct->name }}" class="w-full h-40 object-cover">
                    @if($relatedProduct->sale_price)
                        <div class="absolute top-2 left-2 bg-red-500 text-white px-2 py-1 rounded text-xs font-medium">
                            %{{ $relatedProduct->discount_percentage }} İndirim
                        </div>
                    @endif
                </div>
                <div class="p-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded text-xs">
                            {{ $relatedProduct->category->name }}
                        </span>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">{{ Str::limit($relatedProduct->name, 30) }}</h3>
                    <p class="text-gray-600 text-sm mb-3">{{ Str::limit($relatedProduct->short_description ?: $relatedProduct->description, 60) }}</p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-1">
                            @if($relatedProduct->sale_price)
                                <span class="text-lg font-bold text-gray-900">₺{{ number_format($relatedProduct->sale_price, 2) }}</span>
                                <span class="text-sm text-gray-500 line-through">₺{{ number_format($relatedProduct->price, 2) }}</span>
                            @else
                                <span class="text-lg font-bold text-gray-900">₺{{ number_format($relatedProduct->price, 2) }}</span>
                            @endif
                        </div>
                        <a href="{{ route('store.product', $relatedProduct->slug) }}" 
                           class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700 transition-colors">
                            Detay
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
