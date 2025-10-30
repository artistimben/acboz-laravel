@extends('admin.layouts.app')

@section('title', 'Yeni SSS Ekle')
@section('page-title', 'Yeni Sık Sorulan Soru Ekle')

@section('content')
<div class="max-w-3xl">
    <form action="{{ route('admin.faqs.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="space-y-6">
                <div>
                    <label for="question" class="block text-sm font-medium text-gray-700 mb-2">
                        Soru <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="question" name="question" value="{{ old('question') }}" required
                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <div>
                    <label for="answer" class="block text-sm font-medium text-gray-700 mb-2">
                        Cevap <span class="text-red-500">*</span>
                    </label>
                    <textarea id="answer" name="answer" rows="6" required
                              class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('answer') }}</textarea>
                </div>

                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                    <input type="text" id="category" name="category" value="{{ old('category') }}"
                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Örn: Genel, Teknik, Ödeme">
                </div>

                <div>
                    <label class="flex items-center space-x-3">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                               class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <span class="text-sm font-medium text-gray-700">Aktif</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('admin.faqs.index') }}" class="text-gray-600 hover:text-gray-900 font-medium">← Geri Dön</a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                SSS Ekle
            </button>
        </div>
    </form>
</div>
@endsection

