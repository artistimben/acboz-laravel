@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- İstatistik Kartları -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Müşteriler -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Toplam Müşteri</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['customers'] }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
            </div>
            <a href="{{ route('admin.customers.index') }}" class="mt-4 text-sm text-blue-600 hover:text-blue-700 font-medium">
                Müşterileri Görüntüle →
            </a>
        </div>

        <!-- Ürünler -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Toplam Ürün</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['products'] }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
            </div>
            <a href="{{ route('admin.products.index') }}" class="mt-4 text-sm text-purple-600 hover:text-purple-700 font-medium">
                Ürünleri Görüntüle →
            </a>
        </div>

        <!-- Kategoriler -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Toplam Kategori</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['categories'] }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                </div>
            </div>
            <a href="{{ route('admin.categories.index') }}" class="mt-4 text-sm text-green-600 hover:text-green-700 font-medium">
                Kategorileri Görüntüle →
            </a>
        </div>

        <!-- Blog Yazıları -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Toplam Blog Yazısı</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['blog_posts'] }}</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                    </svg>
                </div>
            </div>
            <a href="{{ route('admin.blog.index') }}" class="mt-4 text-sm text-yellow-600 hover:text-yellow-700 font-medium">
                Blog Yazılarını Görüntüle →
            </a>
        </div>

        <!-- SSS -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Toplam SSS</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['faqs'] }}</p>
                </div>
                <div class="w-12 h-12 bg-pink-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <a href="{{ route('admin.faqs.index') }}" class="mt-4 text-sm text-pink-600 hover:text-pink-700 font-medium">
                SSS'leri Görüntüle →
            </a>
        </div>

        <!-- Toplam Görüntülenme -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Toplam Görüntülenme</p>
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['total_views']) }}</p>
                </div>
                <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                </div>
            </div>
            <p class="mt-4 text-sm text-gray-500">Blog yazılarının toplam görüntülenme sayısı</p>
        </div>
    </div>

    <!-- Son Kayıtlar -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Son Müşteriler -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-lg font-bold text-gray-900">Son Müşteriler</h2>
            </div>
            <div class="p-6">
                @if($recentCustomers->count() > 0)
                    <div class="space-y-4">
                        @foreach($recentCustomers as $customer)
                            <div class="flex items-center justify-between pb-4 border-b border-gray-100 last:border-0 last:pb-0">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $customer->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $customer->email }}</p>
                                </div>
                                <span class="text-xs text-gray-500">{{ $customer->created_at->diffForHumans() }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">Henüz müşteri kaydı bulunmuyor</p>
                @endif
            </div>
        </div>

        <!-- En Çok Okunan Yazılar -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-lg font-bold text-gray-900">En Çok Okunan Yazılar</h2>
            </div>
            <div class="p-6">
                @if($popularPosts->count() > 0)
                    <div class="space-y-4">
                        @foreach($popularPosts as $post)
                            <div class="flex items-center justify-between pb-4 border-b border-gray-100 last:border-0 last:pb-0">
                                <div class="flex-1 mr-4">
                                    <p class="font-medium text-gray-900">{{ $post->title }}</p>
                                    <p class="text-sm text-gray-500 mt-1">{{ $post->views }} görüntülenme</p>
                                </div>
                                <a href="{{ route('admin.blog.edit', $post) }}" class="text-blue-600 hover:text-blue-700">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">Henüz blog yazısı bulunmuyor</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

