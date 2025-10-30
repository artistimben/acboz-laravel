@extends('admin.layouts.app')

@section('title', 'Müşteri Düzenle')
@section('page-title', 'Müşteri Düzenle')

@section('content')
<div class="max-w-3xl">
    <form action="{{ route('admin.customers.update', $customer) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Müşteri Bilgileri</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Ad Soyad -->
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Ad Soyad <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="{{ old('name', $customer->name) }}"
                           required
                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors">
                </div>

                <!-- E-posta -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        E-posta <span class="text-red-500">*</span>
                    </label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="{{ old('email', $customer->email) }}"
                           required
                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors">
                </div>

                <!-- Telefon -->
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                        Telefon
                    </label>
                    <input type="text" 
                           id="phone" 
                           name="phone" 
                           value="{{ old('phone', $customer->phone) }}"
                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors">
                </div>

                <!-- Şirket -->
                <div>
                    <label for="company" class="block text-sm font-medium text-gray-700 mb-2">
                        Şirket
                    </label>
                    <input type="text" 
                           id="company" 
                           name="company" 
                           value="{{ old('company', $customer->company) }}"
                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors">
                </div>

                <!-- Şehir -->
                <div>
                    <label for="city" class="block text-sm font-medium text-gray-700 mb-2">
                        Şehir
                    </label>
                    <input type="text" 
                           id="city" 
                           name="city" 
                           value="{{ old('city', $customer->city) }}"
                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors">
                </div>

                <!-- Ülke -->
                <div>
                    <label for="country" class="block text-sm font-medium text-gray-700 mb-2">
                        Ülke
                    </label>
                    <input type="text" 
                           id="country" 
                           name="country" 
                           value="{{ old('country', $customer->country) }}"
                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors">
                </div>

                <!-- Adres -->
                <div class="md:col-span-2">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                        Adres
                    </label>
                    <textarea id="address" 
                              name="address" 
                              rows="3"
                              class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors">{{ old('address', $customer->address) }}</textarea>
                </div>

                <!-- Notlar -->
                <div class="md:col-span-2">
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                        Notlar
                    </label>
                    <textarea id="notes" 
                              name="notes" 
                              rows="3"
                              class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors">{{ old('notes', $customer->notes) }}</textarea>
                </div>

                <!-- Durum -->
                <div class="md:col-span-2">
                    <label class="flex items-center space-x-3">
                        <input type="checkbox" 
                               name="is_active" 
                               value="1"
                               {{ old('is_active', $customer->is_active) ? 'checked' : '' }}
                               class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <span class="text-sm font-medium text-gray-700">Müşteri aktif</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Butonlar -->
        <div class="flex items-center justify-between">
            <a href="{{ route('admin.customers.index') }}" class="text-gray-600 hover:text-gray-900 font-medium">
                ← Geri Dön
            </a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                Değişiklikleri Kaydet
            </button>
        </div>
    </form>
</div>
@endsection

