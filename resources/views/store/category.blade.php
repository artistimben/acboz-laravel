@extends('layouts.app')

@section('title', $category->name . ' - Boz Tech Bilişim')
@section('description', $category->description)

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
                    <span class="text-gray-900 font-medium">{{ $category->name }}</span>
                </li>
            </ol>
        </nav>
    </div>
</section>

<!-- Category Header -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <div class="mb-6">
                @if($category->icon)
                    <div class="text-6xl mb-4">{{ $category->icon }}</div>
                @else
                    <div class="w-20 h-20 bg-blue-600 rounded-lg mx-auto mb-4 flex items-center justify-center">
                        <span class="text-white text-3xl font-bold">{{ substr($category->name, 0, 1) }}</span>
                    </div>
                @endif
            </div>
            <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $category->name }}</h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">{{ $category->description }}</p>
        </div>
    </div>
</section>

<!-- Products Grid -->
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($products->count() > 0)
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl font-bold text-gray-900">{{ $products->total() }} Ürün Bulundu</h2>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-600">Sırala:</span>
                        <select class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="name">İsim</option>
                            <option value="price">Fiyat</option>
                            <option value="created_at">Tarih</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($products as $product)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="relative">
                        <img src="{{ $product->image ?: 'https://via.placeholder.com/400x300/4F46E5/FFFFFF?text=' . urlencode($product->name) }}" 
                             alt="{{ $product->name }}" class="w-full h-48 object-cover">
                        @if($product->sale_price)
                            <div class="absolute top-4 left-4 bg-red-500 text-white px-2 py-1 rounded text-sm font-medium">
                                %{{ $product->discount_percentage }} İndirim
                            </div>
                        @endif
                        @if($product->is_featured)
                            <div class="absolute top-4 right-4 bg-yellow-500 text-white px-2 py-1 rounded text-sm font-medium">
                                Öne Çıkan
                            </div>
                        @endif
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                                {{ $product->category->name }}
                            </span>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-3">{{ $product->name }}</h3>
                        <p class="text-gray-600 mb-4">{{ Str::limit($product->short_description ?: $product->description, 100) }}</p>
                        
                        @if($product->features && count($product->features) > 0)
                        <div class="mb-4">
                            <div class="flex flex-wrap gap-2">
                                @foreach(array_slice($product->features, 0, 3) as $feature)
                                <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded text-xs">{{ $feature }}</span>
                                @endforeach
                                @if(count($product->features) > 3)
                                <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded text-xs">+{{ count($product->features) - 3 }} daha</span>
                                @endif
                            </div>
                        </div>
                        @endif
                        
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                @if($product->sale_price)
                                    <span class="text-2xl font-bold text-gray-900">₺{{ number_format($product->sale_price, 2) }}</span>
                                    <span class="text-lg text-gray-500 line-through">₺{{ number_format($product->price, 2) }}</span>
                                @else
                                    <span class="text-2xl font-bold text-gray-900">₺{{ number_format($product->price, 2) }}</span>
                                @endif
                            </div>
                            <a href="{{ route('store.product', $product->slug) }}" 
                               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                Detay
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $products->links() }}
            </div>
        @else
            <div class="text-center py-16">
                <div class="text-6xl mb-4">🔍</div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Bu kategoride ürün bulunamadı</h3>
                <p class="text-gray-600 mb-8">Bu kategoriye henüz ürün eklenmemiş.</p>
                <a href="{{ route('store.index') }}" 
                   class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                    Tüm Ürünleri Görüntüle
                </a>
            </div>
        @endif
    </div>
</section>
@endsection
