@extends('layouts.app')

@section('title', 'Blog - Web Geliştirme ve Yazılım İpuçları | Boz Tech Bilişim')
@section('description', 'Web geliştirme, yazılım teknolojileri ve dijital dönüşüm hakkında faydalı blog yazıları. SEO, e-ticaret ve web tasarımı ipuçları.')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-gray-900 via-slate-800 to-gray-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <div class="inline-flex items-center px-4 py-2 rounded-full bg-emerald-500/20 border border-emerald-500/30 text-emerald-300 text-sm font-medium mb-6">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
                Blog ve Rehberler
            </div>
            <h1 class="text-4xl md:text-5xl font-bold mb-6">
                Web Geliştirme ve Yazılım Blog
            </h1>
            <p class="text-xl text-gray-300 mb-8 max-w-3xl mx-auto">
                Modern web teknolojileri, SEO ipuçları ve dijital dönüşüm hakkında faydalı içerikler
            </p>
        </div>
    </div>
</section>

<!-- Featured Post -->
@if($featuredPost)
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-900">Öne Çıkan Yazı</h2>
        </div>
        
        <a href="{{ route('blog.show', $featuredPost->slug) }}" 
           class="group block bg-gradient-to-br from-gray-50 to-white rounded-2xl overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-500 border-2 border-gray-100">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="h-80 lg:h-auto bg-gradient-to-br from-emerald-400 to-blue-600 relative overflow-hidden">
                    @if($featuredPost->featured_image)
                        <img src="{{ asset($featuredPost->featured_image) }}" 
                             alt="{{ $featuredPost->title }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    @else
                        <div class="absolute inset-0 flex items-center justify-center">
                            <svg class="w-24 h-24 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                    @endif
                </div>
                
                <div class="p-8 flex flex-col justify-center">
                    <div class="flex items-center space-x-4 mb-4">
                        <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-sm font-medium">
                            Öne Çıkan
                        </span>
                        <span class="text-gray-500 text-sm">
                            {{ $featuredPost->published_at->format('d M Y') }}
                        </span>
                        @if($featuredPost->reading_time)
                        <span class="text-gray-500 text-sm">
                            {{ $featuredPost->reading_time }} dk okuma
                        </span>
                        @endif
                    </div>
                    
                    <h3 class="text-3xl font-bold text-gray-900 mb-4 group-hover:text-emerald-600 transition-colors">
                        {{ $featuredPost->title }}
                    </h3>
                    
                    <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                        {{ $featuredPost->excerpt }}
                    </p>
                    
                    <div class="flex items-center text-emerald-600 font-semibold">
                        Devamını Oku
                        <svg class="w-5 h-5 ml-2 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </a>
    </div>
</section>
@endif

<!-- Blog Posts Grid -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Tüm Yazılar</h2>
            <p class="text-lg text-gray-600">Web geliştirme, SEO ve teknoloji hakkında en son yazılar</p>
        </div>
        
        @if($posts->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($posts as $post)
            <article class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">
                <a href="{{ route('blog.show', $post->slug) }}" class="group block">
                    <div class="h-48 bg-gradient-to-br from-emerald-400 to-blue-600 relative overflow-hidden">
                        @if($post->featured_image)
                            <img src="{{ asset($post->featured_image) }}" 
                                 alt="{{ $post->title }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        @else
                            <div class="absolute inset-0 flex items-center justify-center">
                                <svg class="w-16 h-16 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                        @endif
                    </div>
                    
                    <div class="p-6">
                        <div class="flex items-center space-x-4 mb-3 text-sm text-gray-500">
                            <span>{{ $post->published_at->format('d M Y') }}</span>
                            @if($post->reading_time)
                            <span>{{ $post->reading_time }} dk</span>
                            @endif
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                {{ $post->views }}
                            </span>
                        </div>
                        
                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-emerald-600 transition-colors line-clamp-2">
                            {{ $post->title }}
                        </h3>
                        
                        <p class="text-gray-600 mb-4 line-clamp-3">
                            {{ $post->excerpt }}
                        </p>
                        
                        <div class="flex items-center text-emerald-600 font-semibold">
                            Devamını Oku
                            <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </div>
                </a>
            </article>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="mt-12">
            {{ $posts->links() }}
        </div>
        @else
        <div class="text-center py-16">
            <svg class="w-24 h-24 mx-auto text-gray-300 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
            </svg>
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Henüz blog yazısı yok</h3>
            <p class="text-gray-600 mb-8">Yakında faydalı içerikler yayınlanacak.</p>
        </div>
        @endif
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-gradient-to-br from-emerald-600 to-blue-600 text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold mb-4">Projenizhakkında Konuşalım</h2>
        <p class="text-xl mb-8 text-emerald-100">
            Blog yazılarından sonra projenizi hayata geçirmeye hazır mısınız?
        </p>
        <a href="{{ route('store.index') }}" 
           class="inline-flex items-center px-8 py-4 bg-white text-emerald-700 font-bold rounded-xl hover:bg-gray-100 transition-colors shadow-xl">
            Hazır Siteleri İncele
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
            </svg>
        </a>
    </div>
</section>
@endsection
