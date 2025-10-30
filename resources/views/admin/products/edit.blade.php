@extends('admin.layouts.app')

@section('title', 'Ürün Düzenle')
@section('page-title', 'Ürün Düzenle')

@section('content')
<div class="max-w-4xl">
    <form action="{{ route('admin.products.update', $product) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Ürün Bilgileri</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Ürün Adı <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required
                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <select id="category_id" name="category_id" required
                            class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                        Fiyat (₺) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" step="0.01" required
                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <div>
                    <label for="sale_price" class="block text-sm font-medium text-gray-700 mb-2">İndirimli Fiyat (₺)</label>
                    <input type="number" id="sale_price" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" step="0.01"
                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <div class="md:col-span-2">
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-2">Ürün Görseli URL</label>
                    <input type="text" id="image" name="image" value="{{ old('image', $product->image) }}"
                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="https://örnek.com/gorsel.jpg">
                    <p class="mt-1 text-xs text-gray-500">Örnek görseller için: https://placehold.co/600x400 veya https://via.placeholder.com/600x400</p>
                    @if($product->image)
                        <div class="mt-3">
                            <p class="text-xs text-gray-600 mb-2">Mevcut görsel:</p>
                            <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-48 h-32 object-cover rounded-lg border border-gray-200">
                        </div>
                    @endif
                </div>

                <div>
                    <label for="demo_url" class="block text-sm font-medium text-gray-700 mb-2">Demo URL</label>
                    <input type="url" id="demo_url" name="demo_url" value="{{ old('demo_url', $product->demo_url) }}"
                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="https://demo.ornek.com">
                </div>

                <div>
                    <label for="documentation_url" class="block text-sm font-medium text-gray-700 mb-2">Dokümantasyon URL</label>
                    <input type="url" id="documentation_url" name="documentation_url" value="{{ old('documentation_url', $product->documentation_url) }}"
                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="https://docs.ornek.com">
                </div>

                <div class="md:col-span-2">
                    <label for="short_description" class="block text-sm font-medium text-gray-700 mb-2">Kısa Açıklama</label>
                    <textarea id="short_description" name="short_description" rows="2"
                              class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Ürünün kısa tanıtım metni (liste görünümünde gösterilir)">{{ old('short_description', $product->short_description) }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Detaylı Açıklama</label>
                    <textarea id="description" name="description" rows="6"
                              class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Ürün hakkında detaylı bilgi, özellikler ve açıklamalar...">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>
        </div>

        <!-- Özellikler Bölümü -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Ürün Özellikleri</h3>
            <p class="text-sm text-gray-600 mb-4">Her satıra bir özellik yazın. Her özellik mağazada liste olarak görüntülenecek.</p>
            
            <div id="features-container" class="space-y-3">
                @if(old('features') || $product->features)
                    @foreach(old('features', $product->features ?? []) as $feature)
                        @if($feature)
                            <div class="flex items-center space-x-2">
                                <input type="text" 
                                       name="features[]" 
                                       value="{{ $feature }}"
                                       class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <button type="button" 
                                        onclick="this.parentElement.remove()"
                                        class="text-red-600 hover:text-red-700 p-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        @endif
                    @endforeach
                @else
                    <div class="flex items-center space-x-2">
                        <input type="text" 
                               name="features[]" 
                               class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Örn: Responsive tasarım">
                    </div>
                @endif
            </div>

            <button type="button" 
                    onclick="addFeatureField()"
                    class="mt-4 text-sm text-blue-600 hover:text-blue-700 font-medium flex items-center space-x-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>Özellik Ekle</span>
            </button>
        </div>

        <!-- İstatistikler -->
        <div class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-xl shadow-sm border border-blue-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Ürün İstatistikleri</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Görüntülenme</p>
                    <p class="text-2xl font-bold text-blue-600">{{ number_format($product->views) }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Oluşturulma</p>
                    <p class="text-sm font-medium text-gray-900">{{ $product->created_at->format('d.m.Y H:i') }}</p>
                </div>
            </div>
        </div>

        <!-- Durum ve Ayarlar -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Durum ve Görünürlük</h3>
            
            <div class="space-y-4">
                <label class="flex items-start space-x-3">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                           class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500 mt-0.5">
                    <div>
                        <span class="text-sm font-medium text-gray-700">Öne Çıkan Ürün</span>
                        <p class="text-xs text-gray-500 mt-1">Ana sayfada ve mağaza başında gösterilir</p>
                    </div>
                </label>

                <label class="flex items-start space-x-3">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                           class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500 mt-0.5">
                    <div>
                        <span class="text-sm font-medium text-gray-700">Ürün Aktif</span>
                        <p class="text-xs text-gray-500 mt-1">Pasif ürünler mağazada görünmez</p>
                    </div>
                </label>

                <div>
                    <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">Sıralama</label>
                    <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $product->sort_order) }}"
                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="0">
                    <p class="mt-1 text-xs text-gray-500">Düşük sayı önce gösterilir (0, 1, 2...)</p>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('admin.products.index') }}" class="text-gray-600 hover:text-gray-900 font-medium">← Geri Dön</a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                Değişiklikleri Kaydet
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
function addFeatureField() {
    const container = document.getElementById('features-container');
    const newField = document.createElement('div');
    newField.className = 'flex items-center space-x-2';
    newField.innerHTML = `
        <input type="text" 
               name="features[]" 
               class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
               placeholder="Yeni özellik...">
        <button type="button" 
                onclick="this.parentElement.remove()"
                class="text-red-600 hover:text-red-700 p-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    `;
    container.appendChild(newField);
}
</script>
@endpush
@endsection
