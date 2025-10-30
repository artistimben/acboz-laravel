@extends('layouts.app')

@section('title', 'Mağaza - Hazır Web Siteleri | Boz Tech Bilişim')
@section('description', 'Profesyonel hazır web siteleri, e-ticaret platformları ve özel yazılım çözümleri. 50+ şablon arasından seçim yapın.')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-gray-900 via-slate-800 to-gray-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <div class="inline-flex items-center px-4 py-2 rounded-full bg-emerald-500/20 border border-emerald-500/30 text-emerald-300 text-sm font-medium mb-6">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                50+ Profesyonel Hazır Web Sitesi
            </div>
            <h1 class="text-4xl md:text-5xl font-bold mb-6">
                Hazır Web Siteleri Mağazamız
            </h1>
            <p class="text-xl text-gray-300 mb-8 max-w-3xl mx-auto">
                Anında kullanıma hazır, tamamen özelleştirilebilir profesyonel web siteleri. 
                Kurulum, eğitim ve 7/24 destek dahil.
            </p>
        </div>
    </div>
</section>

<!-- Search Section -->
<section class="py-8 bg-gray-50 border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form action="{{ route('store.search') }}" method="GET" class="max-w-2xl mx-auto">
            <div class="relative">
                <input type="text" name="q" value="{{ request('q') }}" 
                       placeholder="Hangi tür web sitesi arıyorsunuz?" 
                       class="w-full px-6 py-4 pr-32 border-2 border-gray-300 rounded-2xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-lg">
                <button type="submit" 
                        class="absolute right-2 top-2 bg-emerald-600 text-white px-8 py-2 rounded-xl hover:bg-emerald-700 transition-colors font-semibold">
                    Ara
                </button>
            </div>
        </form>
    </div>
</section>

<!-- Categories Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Kategoriler</h2>
            <p class="text-lg text-gray-600">İhtiyacınıza uygun kategoriden seçim yapın</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($categories as $category)
            <a href="{{ route('store.category', $category->slug) }}" 
               class="group relative bg-gradient-to-br from-gray-50 to-white rounded-2xl overflow-hidden hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border-2 border-gray-100 hover:border-emerald-200">
                <!-- Image Placeholder -->
                <div class="h-48 bg-gradient-to-br {{ $loop->index % 4 == 0 ? 'from-emerald-400 to-emerald-600' : ($loop->index % 4 == 1 ? 'from-blue-400 to-blue-600' : ($loop->index % 4 == 2 ? 'from-purple-400 to-purple-600' : 'from-pink-400 to-pink-600')) }} relative overflow-hidden">
                    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.1"%3E%3Ccircle cx="30" cy="30" r="2"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50"></div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        @if($category->icon)
                            <span class="text-6xl">{{ $category->icon }}</span>
                        @else
                            <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center">
                                <span class="text-white text-3xl font-bold">{{ substr($category->name, 0, 1) }}</span>
                            </div>
                        @endif
                    </div>
                </div>
                
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-emerald-600 transition-colors">
                        {{ $category->name }}
                    </h3>
                    <p class="text-gray-600 mb-4">{{ $category->description }}</p>
                    <div class="flex items-center justify-between">
                        <span class="text-emerald-600 font-semibold">
                            {{ $category->products->count() }} Ürün
                        </span>
                        <svg class="w-6 h-6 text-gray-400 group-hover:text-emerald-600 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Products -->
@if($featuredProducts->count() > 0)
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <div class="inline-flex items-center px-4 py-2 rounded-full bg-yellow-100 text-yellow-800 text-sm font-medium mb-4">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                Öne Çıkan Ürünler
            </div>
            <h2 class="text-3xl font-bold text-gray-900 mb-4">En Popüler Web Siteleri</h2>
            <p class="text-lg text-gray-600">En çok tercih edilen ve satın alınan hazır web sitelerimiz</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($featuredProducts as $product)
            <div class="group bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
                <!-- Product Image -->
                <div class="relative h-56 overflow-hidden">
                    <img src="{{ $product->image ?: 'https://via.placeholder.com/400x300/10B981/FFFFFF?text=' . urlencode($product->name) }}" 
                         alt="{{ $product->name }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    
                    <!-- Badges -->
                    <div class="absolute top-4 left-4 right-4 flex justify-between">
                        @if($product->sale_price)
                        <div class="bg-red-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                            %{{ $product->discount_percentage }} İndirim
                        </div>
                        @endif
                        @if($product->is_featured)
                        <div class="bg-yellow-500 text-white px-3 py-1 rounded-full text-sm font-bold ml-auto">
                            Öne Çıkan
                        </div>
                        @endif
                    </div>
                    
                    <!-- Quick View Button -->
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                        <a href="{{ route('store.product', $product->slug) }}" 
                           class="bg-white text-gray-900 px-6 py-3 rounded-xl font-semibold hover:bg-gray-100 transition-colors shadow-xl">
                            Detaylı İncele →
                        </a>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-sm font-medium">
                            {{ $product->category->name }}
                        </span>
                        <div class="flex items-center text-yellow-500">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                            </svg>
                            <span class="ml-1 text-sm font-bold text-gray-700">4.9</span>
                        </div>
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-emerald-600 transition-colors">
                        {{ $product->name }}
                    </h3>
                    <p class="text-gray-600 mb-4 line-clamp-2">
                        {{ Str::limit($product->short_description ?: $product->description, 80) }}
                    </p>
                    
                    <!-- Features -->
                    @if($product->features && count($product->features) > 0)
                    <div class="flex flex-wrap gap-2 mb-4">
                        @foreach(array_slice($product->features, 0, 3) as $feature)
                        <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded text-xs">{{ $feature }}</span>
                        @endforeach
                    </div>
                    @endif
                    
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <div>
                            @if($product->sale_price)
                                <div class="text-2xl font-bold text-gray-900">₺{{ number_format($product->sale_price, 2) }}</div>
                                <div class="text-sm text-gray-500 line-through">₺{{ number_format($product->price, 2) }}</div>
                            @else
                                <div class="text-2xl font-bold text-gray-900">₺{{ number_format($product->price, 2) }}</div>
                            @endif
                        </div>
                        <a href="{{ route('store.product', $product->slug) }}" 
                           class="bg-emerald-600 text-white px-6 py-2 rounded-xl hover:bg-emerald-700 transition-colors font-semibold">
                            İncele
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Latest Products -->
@if($latestProducts->count() > 0)
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Yeni Eklenen Siteler</h2>
            <p class="text-lg text-gray-600">En son eklenen hazır web sitelerimiz</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($latestProducts as $product)
            <div class="bg-white rounded-xl overflow-hidden border-2 border-gray-100 hover:border-emerald-200 hover:shadow-xl transition-all duration-300">
                <div class="relative h-40 overflow-hidden">
                    <img src="{{ $product->image ?: 'https://via.placeholder.com/300x200/10B981/FFFFFF?text=' . urlencode($product->name) }}" 
                         alt="{{ $product->name }}" 
                         class="w-full h-full object-cover">
                    @if($product->sale_price)
                    <div class="absolute top-2 left-2 bg-red-500 text-white px-2 py-1 rounded-lg text-xs font-bold">
                        %{{ $product->discount_percentage }}
                    </div>
                    @endif
                </div>
                
                <div class="p-4">
                    <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded text-xs font-medium">
                        {{ $product->category->name }}
                    </span>
                    <h3 class="font-bold text-gray-900 mt-2 mb-2">{{ Str::limit($product->name, 30) }}</h3>
                    <div class="flex items-center justify-between">
                        <div class="text-lg font-bold text-gray-900">
                            @if($product->sale_price)
                                ₺{{ number_format($product->sale_price, 2) }}
                            @else
                                ₺{{ number_format($product->price, 2) }}
                            @endif
                        </div>
                        <a href="{{ route('store.product', $product->slug) }}" 
                           class="text-emerald-600 hover:text-emerald-700 font-semibold text-sm">
                            Detay →
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA Section -->
<section class="py-16 bg-gradient-to-br from-emerald-600 to-blue-600 text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold mb-4">Size Özel Web Sitesi Mi Arıyorsunuz?</h2>
        <p class="text-xl mb-8 text-emerald-100">
            Hazır şablonlar dışında özel tasarım ve geliştirme hizmetleri de sunuyoruz
        </p>
        <a href="#contact" 
           class="inline-flex items-center px-8 py-4 bg-white text-emerald-700 font-bold rounded-xl hover:bg-gray-100 transition-colors shadow-xl">
            Özel Teklif Al
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
            </svg>
        </a>
    </div>
</section>
@endsection