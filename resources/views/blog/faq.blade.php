@extends('layouts.app')

@section('title', 'Sık Sorulan Sorular (SSS) | Boz Tech Bilişim')
@section('description', 'Hazır web siteleri, e-ticaret, fiyatlandırma ve teknik destek hakkında sık sorulan sorular ve cevapları.')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-gray-900 via-slate-800 to-gray-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <div class="inline-flex items-center px-4 py-2 rounded-full bg-blue-500/20 border border-blue-500/30 text-blue-300 text-sm font-medium mb-6">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Sık Sorulan Sorular
            </div>
            <h1 class="text-4xl md:text-5xl font-bold mb-6">
                Merak Ettikleriniz
            </h1>
            <p class="text-xl text-gray-300 mb-8 max-w-3xl mx-auto">
                Hazır web siteleri, e-ticaret çözümleri ve hizmetlerimiz hakkında en çok sorulan sorular
            </p>
        </div>
    </div>
</section>

<!-- FAQ Content -->
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($faqsByCategory->count() > 0)
            @foreach($faqsByCategory as $category => $faqs)
            <div class="mb-16">
                <!-- Category Header -->
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">
                        @if($category == 'genel')
                            <span class="text-emerald-600">📋</span> Genel Sorular
                        @elseif($category == 'teknik')
                            <span class="text-blue-600">⚙️</span> Teknik Sorular
                        @elseif($category == 'fiyatlandirma')
                            <span class="text-purple-600">💰</span> Fiyatlandırma
                        @elseif($category == 'destek')
                            <span class="text-cyan-600">🛟</span> Destek ve Hizmetler
                        @else
                            {{ ucfirst($category) }}
                        @endif
                    </h2>
                    <div class="w-20 h-1 bg-gradient-to-r from-emerald-600 to-blue-600 rounded-full"></div>
                </div>

                <!-- FAQ Items -->
                <div class="space-y-4">
                    @foreach($faqs as $index => $faq)
                    <div class="faq-item border-2 border-gray-100 rounded-2xl overflow-hidden hover:border-emerald-200 transition-colors duration-300">
                        <button class="faq-question w-full text-left p-6 focus:outline-none group"
                                onclick="toggleFaq(this)">
                            <div class="flex items-start justify-between">
                                <div class="flex-1 pr-4">
                                    <h3 class="text-lg font-semibold text-gray-900 group-hover:text-emerald-600 transition-colors">
                                        {{ $faq->question }}
                                    </h3>
                                </div>
                                <div class="flex-shrink-0">
                                    <svg class="faq-icon w-6 h-6 text-emerald-600 transform transition-transform duration-300" 
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </div>
                            </div>
                        </button>
                        <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300">
                            <div class="p-6 pt-0 text-gray-600 leading-relaxed">
                                {{ $faq->answer }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        @else
            <div class="text-center py-16">
                <svg class="w-24 h-24 mx-auto text-gray-300 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Henüz SSS eklenmemiş</h3>
                <p class="text-gray-600 mb-8">Yakında sık sorulan sorular burada yer alacak.</p>
            </div>
        @endif
    </div>
</section>

<!-- Contact CTA -->
<section class="py-16 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="bg-gradient-to-br from-emerald-600 to-blue-600 rounded-3xl p-12 text-white">
            <h2 class="text-3xl font-bold mb-4">Sorunuz Yanıtsız Mı Kaldı?</h2>
            <p class="text-xl mb-8 text-emerald-100">
                7/24 destek ekibimiz size yardımcı olmaya hazır
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#contact" 
                   class="inline-flex items-center justify-center px-8 py-4 bg-white text-emerald-700 font-bold rounded-xl hover:bg-gray-100 transition-colors shadow-xl">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    Bize Ulaşın
                </a>
                <a href="tel:+905551234567" 
                   class="inline-flex items-center justify-center px-8 py-4 border-2 border-white text-white font-bold rounded-xl hover:bg-white/10 transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                    Hemen Arayın
                </a>
            </div>
        </div>
    </div>
</section>

<script>
function toggleFaq(button) {
    const faqItem = button.closest('.faq-item');
    const answer = faqItem.querySelector('.faq-answer');
    const icon = faqItem.querySelector('.faq-icon');
    
    // Toggle active state
    const isOpen = answer.style.maxHeight && answer.style.maxHeight !== '0px';
    
    if (isOpen) {
        answer.style.maxHeight = '0px';
        icon.style.transform = 'rotate(0deg)';
        faqItem.classList.remove('border-emerald-200');
        faqItem.classList.add('border-gray-100');
    } else {
        answer.style.maxHeight = answer.scrollHeight + 'px';
        icon.style.transform = 'rotate(180deg)';
        faqItem.classList.add('border-emerald-200');
        faqItem.classList.remove('border-gray-100');
    }
}
</script>
@endsection
