@extends('layouts.app')

@section('title', 'Boz Tech Bilişim - Hazır Web Siteleri ve Yazılım Çözümleri')
@section('description', 'Profesyonel hazır web siteleri, e-ticaret platformları ve özel yazılım çözümleri. Hemen inceleyin ve işletmenizi dijitalleştirin.')

@section('content')
<!-- Hero Section - Focused CTA -->
<section class="relative bg-gradient-to-br from-gray-900 via-slate-800 to-gray-900 text-white py-20 overflow-hidden">
    <!-- Tech Grid Background -->
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="100" height="100" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"%3E%3Cpath d="M0 0h100v100H0z" fill="none"/%3E%3Cpath d="M50 0v100M0 50h100" stroke="%23334155" stroke-width="0.5" opacity="0.3"/%3E%3C/svg%3E')] opacity-20"></div>
    
    <!-- Animated Tech Elements -->
    <div class="absolute top-10 right-10 w-64 h-64 bg-emerald-500/5 rounded-full blur-3xl animate-pulse"></div>
    <div class="absolute bottom-10 left-10 w-72 h-72 bg-blue-500/5 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Left Column - Main Message -->
            <div>
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm font-medium mb-6">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    Hazır Web Siteleri Mağazamız
                </div>
                
                <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
                    Profesyonel Web Siteniz 
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-blue-500">
                        Hazır Sizi Bekliyor
                    </span>
                </h1>
                
                <p class="text-xl text-gray-300 mb-8 leading-relaxed">
                    <strong class="text-emerald-400">50+ hazır web sitesi</strong> şablonu arasından seçim yapın. 
                    Kurumsal, e-ticaret, blog ve daha fazlası. Anında kullanıma hazır, tamamen özelleştirilebilir.
                </p>
                
                <!-- Primary CTAs -->
                <div class="flex flex-col sm:flex-row gap-4 mb-12">
                    <a href="{{ route('store.index') }}" 
                       class="group relative inline-flex items-center justify-center px-8 py-4 bg-gradient-to-r from-emerald-500 to-blue-600 text-white font-bold text-lg rounded-xl hover:from-emerald-600 hover:to-blue-700 transition-all duration-300 transform hover:scale-105 hover:shadow-2xl hover:shadow-emerald-500/50">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        Mağazayı İncele
                        <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                    
                    <a href="#portfolio" 
                       class="inline-flex items-center justify-center px-8 py-4 border-2 border-gray-600 text-white font-semibold rounded-xl hover:bg-gray-800 hover:border-gray-500 transition-all duration-300">
                        Referansları Gör
                    </a>
                </div>
                
                <!-- Trust Indicators -->
                <div class="grid grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-emerald-400 mb-1">50+</div>
                        <div class="text-sm text-gray-400">Hazır Site</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-400 mb-1">30+</div>
                        <div class="text-sm text-gray-400">Mutlu Müşteri</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-purple-400 mb-1">7/24</div>
                        <div class="text-sm text-gray-400">Destek</div>
                    </div>
                </div>
            </div>
            
            <!-- Right Column - Visual -->
            <div class="relative">
                <!-- Main Card -->
                <div class="relative bg-gradient-to-br from-slate-800 to-gray-900 rounded-2xl p-8 border border-gray-700 shadow-2xl">
                    <div class="absolute -top-6 -right-6 w-32 h-32 bg-emerald-500/20 rounded-full blur-2xl"></div>
                    <div class="absolute -bottom-6 -left-6 w-40 h-40 bg-blue-500/20 rounded-full blur-2xl"></div>
                    
                    <div class="relative z-10">
                        <h3 class="text-2xl font-bold mb-6 text-emerald-400">Kategorilerimiz</h3>
                        <div class="space-y-4">
                            <a href="{{ route('store.category', 'kurumsal-web-siteleri') }}" 
                               class="group flex items-center justify-between p-4 bg-gray-800/50 rounded-xl hover:bg-gray-700/50 transition-all duration-300 border border-gray-700 hover:border-emerald-500/50">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-emerald-500/20 rounded-lg flex items-center justify-center mr-4">
                                        <span class="text-xl">🏢</span>
                                    </div>
                                    <span class="font-semibold">Kurumsal Siteler</span>
                                </div>
                                <svg class="w-5 h-5 text-gray-400 group-hover:text-emerald-400 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                            
                            <a href="{{ route('store.category', 'e-ticaret-siteleri') }}" 
                               class="group flex items-center justify-between p-4 bg-gray-800/50 rounded-xl hover:bg-gray-700/50 transition-all duration-300 border border-gray-700 hover:border-blue-500/50">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-blue-500/20 rounded-lg flex items-center justify-center mr-4">
                                        <span class="text-xl">🛒</span>
                                    </div>
                                    <span class="font-semibold">E-Ticaret Platformları</span>
                                </div>
                                <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-400 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                            
                            <a href="{{ route('store.category', 'blog-haber-siteleri') }}" 
                               class="group flex items-center justify-between p-4 bg-gray-800/50 rounded-xl hover:bg-gray-700/50 transition-all duration-300 border border-gray-700 hover:border-purple-500/50">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-purple-500/20 rounded-lg flex items-center justify-center mr-4">
                                        <span class="text-xl">📝</span>
                                    </div>
                                    <span class="font-semibold">Blog & Haber Siteleri</span>
                                </div>
                                <svg class="w-5 h-5 text-gray-400 group-hover:text-purple-400 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                        
                        <a href="{{ route('store.index') }}" 
                           class="mt-6 block text-center text-emerald-400 hover:text-emerald-300 font-medium transition-colors">
                            Tüm Kategorileri Gör →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <div class="inline-flex items-center px-4 py-2 rounded-full bg-emerald-100 text-emerald-800 text-sm font-medium mb-4">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                Öne Çıkan Hazır Siteler
            </div>
            <h2 class="text-4xl font-bold text-gray-900 mb-4">
                Popüler Web Site Şablonları
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                En çok tercih edilen ve satın alınan hazır web sitelerimiz
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            @foreach(array_slice($portfolio, 0, 3) as $project)
            <div class="group bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">
                <div class="relative overflow-hidden">
                    <img src="{{ $project['image'] }}" alt="{{ $project['title'] }}" 
                         class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute top-4 right-4 bg-emerald-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                        Çok Satan
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm font-medium">
                            {{ $project['category'] }}
                        </span>
                        <div class="flex items-center text-yellow-500">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                            </svg>
                            <span class="ml-1 text-sm font-bold">4.9</span>
                        </div>
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-emerald-600 transition-colors">
                        {{ $project['title'] }}
                    </h3>
                    
                    <p class="text-gray-600 mb-4 line-clamp-2">
                        {{ $project['description'] }}
                    </p>
                    
                    <div class="flex flex-wrap gap-2 mb-4">
                        @foreach(array_slice($project['technologies'], 0, 3) as $tech)
                        <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded text-xs">{{ $tech }}</span>
                        @endforeach
                    </div>
                    
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <div class="text-2xl font-bold text-gray-900">
                            ₺2,500
                        </div>
                        <a href="{{ route('store.index') }}" 
                           class="bg-emerald-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-emerald-700 transition-colors">
                            İncele
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center">
            <a href="{{ route('store.index') }}" 
               class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-emerald-600 to-blue-600 text-white font-bold text-lg rounded-xl hover:from-emerald-700 hover:to-blue-700 transition-all duration-300 transform hover:scale-105 shadow-xl hover:shadow-2xl">
                Tüm Hazır Siteleri Görüntüle (50+)
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- Success Stories / Portfolio -->
<section id="portfolio" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <div class="inline-flex items-center px-4 py-2 rounded-full bg-blue-100 text-blue-800 text-sm font-medium mb-4">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                Referanslarımız
            </div>
            <h2 class="text-4xl font-bold text-gray-900 mb-4">
                Başarı Hikayelerimiz
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Hazır sitelerimizi kullanan mutlu müşterilerimizin projeleri
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($portfolio as $project)
            <div class="bg-gray-50 rounded-xl overflow-hidden hover:shadow-lg transition-all duration-300 border border-gray-200">
                <img src="{{ $project['image'] }}" alt="{{ $project['title'] }}" class="w-full h-40 object-cover">
                <div class="p-4">
                    <h3 class="font-bold text-gray-900 mb-2">{{ $project['title'] }}</h3>
                    <p class="text-sm text-gray-600 mb-3">{{ Str::limit($project['description'], 60) }}</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs bg-emerald-100 text-emerald-700 px-2 py-1 rounded font-medium">
                            {{ $project['category'] }}
                        </span>
                        <span class="text-sm text-gray-500">2 hafta</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-br from-emerald-600 to-blue-700 text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl md:text-5xl font-bold mb-6">
            Web Sitenizi Bugün Başlatın
        </h2>
        <p class="text-xl mb-10 text-emerald-100">
            50+ hazır web sitesi şablonu arasından size en uygun olanı seçin. 
            Anında kullanıma hazır, tamamen özelleştirilebilir.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('store.index') }}" 
               class="inline-flex items-center justify-center px-10 py-5 bg-white text-emerald-700 font-bold text-lg rounded-xl hover:bg-gray-100 transition-all duration-300 transform hover:scale-105 shadow-2xl">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
                Mağazayı İncele
            </a>
            <a href="#contact" 
               class="inline-flex items-center justify-center px-10 py-5 border-2 border-white text-white font-bold text-lg rounded-xl hover:bg-white/10 transition-all duration-300">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
                Bize Ulaşın
            </a>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-20 bg-gray-900 text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold mb-4">İletişime Geçin</h2>
            <p class="text-gray-400">Sorularınız için 7/24 yanınızdayız</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <div class="text-center">
                <div class="w-16 h-16 bg-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div class="font-semibold mb-2">E-posta</div>
                <div class="text-gray-400">info@boztech.com</div>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                </div>
                <div class="font-semibold mb-2">Telefon</div>
                <div class="text-gray-400">+90 (555) 123 45 67</div>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="font-semibold mb-2">Çalışma Saatleri</div>
                <div class="text-gray-400">7/24 Online Destek</div>
            </div>
        </div>
    </div>
</section>
@endsection