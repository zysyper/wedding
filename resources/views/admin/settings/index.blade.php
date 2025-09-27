@extends('layouts.admin')

@section('title', 'Kelola Profil')
@section('header', 'Kelola Profil Perusahaan')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow p-6">
            <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Informasi Dasar -->
                    <div class="md:col-span-2">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Dasar</h3>
                    </div>

                    <div>
                        <label for="website_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Website</label>
                        <input type="text" name="website_name" id="website_name"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            value="{{ old('website_name', $setting->website_name) }}" required>
                        @error('website_name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="logo" class="block text-sm font-medium text-gray-700 mb-2">Logo</label>
                        @if ($setting->logo)
                            <div class="mb-2">
                                <img src="{{ Storage::url($setting->logo) }}" alt="Logo"
                                    class="w-20 h-20 object-contain">
                            </div>
                        @endif
                        <input type="file" name="logo" id="logo" accept="image/*"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        @error('logo')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kontak -->
                    <div class="md:col-span-2">
                        <h3 class="text-lg font-medium text-gray-900 mb-4 mt-8">Informasi Kontak</h3>
                    </div>

                    <div>
                        <label for="phone_number1" class="block text-sm font-medium text-gray-700 mb-2">Telepon
                            Utama</label>
                        <input type="text" name="phone_number1" id="phone_number1"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            value="{{ old('phone_number1', $setting->phone_number1) }}" required>
                        @error('phone_number1')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone_number2" class="block text-sm font-medium text-gray-700 mb-2">Telepon
                            Kedua</label>
                        <input type="text" name="phone_number2" id="phone_number2"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            value="{{ old('phone_number2', $setting->phone_number2) }}">
                        @error('phone_number2')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email1" class="block text-sm font-medium text-gray-700 mb-2">Email Utama</label>
                        <input type="email" name="email1" id="email1"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            value="{{ old('email1', $setting->email1) }}" required>
                        @error('email1')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email2" class="block text-sm font-medium text-gray-700 mb-2">Email Kedua</label>
                        <input type="email" name="email2" id="email2"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            value="{{ old('email2', $setting->email2) }}">
                        @error('email2')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                        <textarea name="address" id="address" rows="3"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            required>{{ old('address', $setting->address) }}</textarea>
                        @error('address')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="maps" class="block text-sm font-medium text-gray-700 mb-2">Link Google Maps</label>
                        <input type="url" name="maps" id="maps"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            value="{{ old('maps', $setting->maps) }}">
                        @error('maps')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Jam Operasional -->
                    <div class="md:col-span-2">
                        <h3 class="text-lg font-medium text-gray-900 mb-4 mt-8">Jam Operasional</h3>
                    </div>

                    <div>
                        <label for="header_business_hour" class="block text-sm font-medium text-gray-700 mb-2">Jam
                            Operasional Header</label>
                        <input type="text" name="header_business_hour" id="header_business_hour"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            value="{{ old('header_business_hour', $setting->header_business_hour) }}" required>
                        @error('header_business_hour')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="time_business_hour" class="block text-sm font-medium text-gray-700 mb-2">Jam Operasional
                            Detail</label>
                        <textarea name="time_business_hour" id="time_business_hour" rows="4"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            required>{{ old('time_business_hour', $setting->time_business_hour) }}</textarea>
                        @error('time_business_hour')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Social Media -->
                    <div class="md:col-span-2">
                        <h3 class="text-lg font-medium text-gray-900 mb-4 mt-8">Media Sosial</h3>
                    </div>

                    <div>
                        <label for="facebook_url" class="block text-sm font-medium text-gray-700 mb-2">Facebook URL</label>
                        <input type="url" name="facebook_url" id="facebook_url"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            value="{{ old('facebook_url', $setting->facebook_url) }}">
                        @error('facebook_url')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="instagram_url" class="block text-sm font-medium text-gray-700 mb-2">Instagram
                            URL</label>
                        <input type="url" name="instagram_url" id="instagram_url"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            value="{{ old('instagram_url', $setting->instagram_url) }}">
                        @error('instagram_url')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="youtube_url" class="block text-sm font-medium text-gray-700 mb-2">YouTube URL</label>
                        <input type="url" name="youtube_url" id="youtube_url"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            value="{{ old('youtube_url', $setting->youtube_url) }}">
                        @error('youtube_url')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end mt-8">
                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-md text-sm font-medium">
                        <i class="fas fa-save mr-2"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
