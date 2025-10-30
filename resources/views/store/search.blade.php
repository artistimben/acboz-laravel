@extends('layouts.app')

@section('title', 'Ürün Arama - Boz Tech Bilişim')
@section('description', 'Mağazamızda ürün arayın ve ihtiyacınıza uygun çözümleri bulun')

@section('content')
<!-- Search Header -->
<section class="bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">
                Ürün 
                <span class="text-yellow-400">Arama</span>
            </h1>
            <p class="text-xl md:text-2xl mb-8 text-blue-100 max-w-3xl mx-auto">
                İhtiyacınıza uygun ürünleri bulun
            </p>
        </div>
    </div>
</section>

<!-- Search Form -->
<section class="py-8 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <form action="{{ route('store.search') }}" method="GET" class="bg-white rounded-xl shadow-lg p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="q" class="block text-sm font-medium text-gray-700 mb-2">Arama Terimi</label>
                    <input type="text" id="q" name="q" value="{{ $query }}" 
                           placeholder="Ürün adı veya açıklama..." 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                    <select id="category" name="category" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Tüm Kategoriler</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $categoryId == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" 
                            class="w-full bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                        Ara
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- Search Results -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($query || $categoryId)
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">
                    @if($query && $categoryId)
                        "{{ $query }}" için {{ $products->total() }} sonuç bulundu
                    @elseif($query)
                        "{{ $query }}" için {{ $products->total() }} sonuç bulundu
                    @elseif($categoryId)
                        {{ $categories->where('id', $categoryId)->first()->name }} kategorisinde {{ $products->total() }} ürün bulundu
                    @endif
                </h2>
            </div>
        @endif

        @if($products->count() > 0)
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
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Arama sonucu bulunamadı</h3>
                <p class="text-gray-600 mb-8">
                    @if($query)
                        "{{ $query }}" için arama sonucu bulunamadı. Farklı anahtar kelimeler deneyin.
                    @else
                        Bu kategoride ürün bulunamadı.
                    @endif
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('store.index') }}" 
                       class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                        Tüm Ürünleri Görüntüle
                    </a>
                    <button onclick="document.getElementById('q').focus()" 
                            class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition-colors">
                        Yeni Arama Yap
                    </button>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
