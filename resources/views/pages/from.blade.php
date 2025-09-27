@extends('layouts.app')

@section('title', 'Form Pemesanan')

@section('content')
    <!-- Page Header -->
    <section class="bg-gradient-to-r from-purple-600 to-purple-800 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center text-white">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                    Form <span class="text-purple-200">Pemesanan</span>
                </h1>
                <p class="text-xl opacity-90 max-w-2xl mx-auto">
                    Isi form di bawah untuk memesan paket wedding impian Anda
                </p>
            </div>
        </div>
    </section>

    <!-- Order Form -->
    <section class="py-12 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Selected Package Info (if any) -->
            @if ($selectedCatalog)
                <div class="bg-white rounded-xl shadow-lg p-6 mb-8 border-l-4 border-purple-600">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">Paket Terpilih:</h3>
                            <p class="text-2xl font-bold text-purple-600">{{ $selectedCatalog->name }}</p>
                            <p class="text-xl text-gray-600">Rp {{ number_format($selectedCatalog->price, 0, ',', '.') }}
                            </p>
                        </div>
                        @if ($selectedCatalog->images)
                            <img src="{{ asset('storage/catalogs/' . $selectedCatalog->images) }}"
                                alt="{{ $selectedCatalog->name }}" class="w-24 h-24 object-cover rounded-lg">
                        @endif
                    </div>
                    <p class="text-sm text-gray-500 mt-2">
                        <i class="fas fa-info-circle mr-1"></i>
                        Anda dapat mengubah paket yang dipilih pada form di bawah
                    </p>
                </div>
            @endif

            <!-- Order Form -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-purple-600 text-white">
                    <h2 class="text-xl font-semibold flex items-center">
                        <i class="fas fa-clipboard-list mr-2"></i>
                        Detail Pemesanan
                    </h2>
                </div>

                <form method="POST" action="{{ route('order.store') }}" class="p-8">
                    @csrf

                    <!-- Package Selection -->
                    <div class="mb-8">
                        <label for="catalog_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Pilih Paket Wedding <span class="text-red-500">*</span>
                        </label>
                        <select name="catalog_id" id="catalog_id" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('catalog_id') border-red-500 @enderror">
                            <option value="">-- Pilih Paket Wedding --</option>
                            @foreach ($catalogs as $catalog)
                                <option value="{{ $catalog->catalog_id }}" data-price="{{ $catalog->price }}"
                                    {{ ($selectedCatalog && $selectedCatalog->catalog_id == $catalog->catalog_id) || old('catalog_id') == $catalog->catalog_id ? 'selected' : '' }}>
                                    {{ $catalog->name }} - Rp {{ number_format($catalog->price, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                        @error('catalog_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <!-- Price Display -->
                        <div id="price-display" class="mt-3 p-3 bg-purple-50 rounded-lg hidden">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-700">Harga Paket:</span>
                                <span class="text-xl font-bold text-purple-600" id="selected-price">-</span>
                            </div>
                        </div>
                    </div>

                    <!-- Customer Information -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-user mr-2 text-purple-600"></i>
                            Informasi Pemesan
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Customer Name -->
                            <div>
                                <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="customer_name" id="customer_name"
                                    value="{{ old('customer_name') }}" required placeholder="Masukkan nama lengkap"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('customer_name') border-red-500 @enderror">
                                @error('customer_name')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Customer Email -->
                            <div>
                                <label for="customer_email" class="block text-sm font-medium text-gray-700 mb-2">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <input type="email" name="customer_email" id="customer_email"
                                    value="{{ old('customer_email') }}" required placeholder="contoh@email.com"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('customer_email') border-red-500 @enderror">
                                @error('customer_email')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Customer Phone -->
                            <div>
                                <label for="customer_phone" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nomor Telepon <span class="text-red-500">*</span>
                                </label>
                                <input type="tel" name="customer_phone" id="customer_phone"
                                    value="{{ old('customer_phone') }}" required placeholder="08xxxxxxxxxx"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('customer_phone') border-red-500 @enderror">
                                @error('customer_phone')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Wedding Date -->
                            <div>
                                <label for="wedding_date" class="block text-sm font-medium text-gray-700 mb-2">
                                    Tanggal Pernikahan <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="wedding_date" id="wedding_date"
                                    value="{{ old('wedding_date') }}" required
                                    min="{{ date('Y-m-d', strtotime('+1 month')) }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('wedding_date') border-red-500 @enderror">
                                @error('wedding_date')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Minimal 1 bulan dari sekarang
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-clipboard mr-2 text-purple-600"></i>
                            Informasi Tambahan
                        </h3>

                        <div class="space-y-6">


                            <!-- Venue Preference -->
                            <div>
                                <label for="venue_preference" class="block text-sm font-medium text-gray-700 mb-2">
                                    Preferensi Venue
                                </label>
                                <select name="venue_preference" id="venue_preference"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                    <option value="">-- Pilih Venue --</option>
                                    <option value="indoor" {{ old('venue_preference') == 'indoor' ? 'selected' : '' }}>
                                        Indoor (Gedung/Hotel)</option>
                                    <option value="outdoor" {{ old('venue_preference') == 'outdoor' ? 'selected' : '' }}>
                                        Outdoor (Taman/Pantai)</option>
                                    <option value="home" {{ old('venue_preference') == 'home' ? 'selected' : '' }}>Rumah
                                    </option>
                                    <option value="flexible"
                                        {{ old('venue_preference') == 'flexible' ? 'selected' : '' }}>Fleksibel</option>
                                </select>
                            </div>

                            <!-- Special Requests -->
                            <div>
                                <label for="special_requests" class="block text-sm font-medium text-gray-700 mb-2">
                                    Permintaan Khusus atau Catatan
                                </label>
                                <textarea name="special_requests" id="special_requests" rows="4"
                                    placeholder="Ceritakan visi pernikahan impian Anda, tema yang diinginkan, atau permintaan khusus lainnya..."
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 resize-none">{{ old('special_requests') }}</textarea>
                                <p class="mt-1 text-xs text-gray-500">
                                    Informasi ini akan membantu kami memberikan layanan yang lebih personal
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Terms and Conditions -->
                    <div class="mb-8">
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-file-contract mr-2 text-purple-600"></i>
                                Syarat dan Ketentuan
                            </h3>
                            <ul class="text-sm text-gray-600 space-y-2 mb-4">
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                    <span>Pemesanan ini bersifat <strong>request</strong> dan akan dikonfirmasi oleh admin
                                        kami</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                    <span>Konfirmasi pemesanan akan dikirim melalui email dalam maksimal 2x24 jam</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                    <span>Harga dapat berubah sesuai dengan customization dan kebutuhan khusus</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                    <span>DP minimal 30% dari total harga untuk mengonfirmasi pemesanan</span>
                                </li>
                            </ul>

                            <div class="flex items-start">
                                <input type="checkbox" name="agree_terms" id="agree_terms" value="1" required
                                    class="mt-1 h-4 w-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
                                <label for="agree_terms" class="ml-2 text-sm text-gray-700">
                                    Saya setuju dengan <a href="#"
                                        class="text-purple-600 hover:text-purple-700 underline">syarat dan ketentuan</a>
                                    yang berlaku <span class="text-red-500">*</span>
                                </label>
                            </div>
                            @error('agree_terms')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex flex-col sm:flex-row gap-4 justify-end">
                        <a href="{{ route('catalogs') }}"
                            class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 text-center">
                            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Katalog
                        </a>
                        <button type="submit"
                            class="px-8 py-3 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-semibold transition-colors duration-200 flex items-center justify-center">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Kirim Pemesanan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Help Section -->
            <div class="mt-8 bg-blue-50 border border-blue-200 rounded-xl p-6">
                <div class="flex items-start space-x-3">
                    <div class="bg-blue-100 p-2 rounded-full">
                        <i class="fas fa-question-circle text-blue-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-blue-800 mb-2">Butuh Bantuan?</h3>
                        <p class="text-blue-700 mb-3">
                            Tim konsultan kami siap membantu Anda memilih paket yang tepat dan menjawab pertanyaan seputar
                            pernikahan.
                        </p>
                        <div class="flex flex-wrap gap-3">
                            @if (isset($settings) && $settings->phone_number1)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings->phone_number1) }}"
                                    target="_blank"
                                    class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm transition-colors">
                                    <i class="fab fa-whatsapp mr-1"></i> WhatsApp
                                </a>
                            @endif
                            @if (isset($settings) && $settings->email1)
                                <a href="mailto:{{ $settings->email1 }}"
                                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm transition-colors">
                                    <i class="fas fa-envelope mr-1"></i> Email
                                </a>
                            @endif
                            @if (isset($settings) && $settings->phone_number1)
                                <a href="tel:{{ $settings->phone_number1 }}"
                                    class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm transition-colors">
                                    <i class="fas fa-phone mr-1"></i> Telepon
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const catalogSelect = document.getElementById('catalog_id');
                const priceDisplay = document.getElementById('price-display');
                const selectedPrice = document.getElementById('selected-price');

                catalogSelect.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    if (selectedOption.value) {
                        const price = selectedOption.getAttribute('data-price');
                        if (price) {
                            selectedPrice.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(price);
                            priceDisplay.classList.remove('hidden');
                        }
                    } else {
                        priceDisplay.classList.add('hidden');
                    }
                });

                // Trigger change event if there's a pre-selected option
                if (catalogSelect.value) {
                    catalogSelect.dispatchEvent(new Event('change'));
                }

                // Form validation
                const form = document.querySelector('form');
                form.addEventListener('submit', function(e) {
                    const agreeTerms = document.getElementById('agree_terms');
                    if (!agreeTerms.checked) {
                        e.preventDefault();
                        alert('Anda harus menyetujui syarat dan ketentuan terlebih dahulu.');
                        agreeTerms.focus();
                        return false;
                    }
                });

                // Phone number formatting
                const phoneInput = document.getElementById('customer_phone');
                phoneInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, ''); // Remove non-digits

                    // Add country code if not present
                    if (value.startsWith('8')) {
                        value = '0' + value;
                    }

                    e.target.value = value;
                });
            });
        </script>

        <style>
            /* Custom styles for better form appearance */
            .form-input:focus {
                border-color: #8B5CF6;
                box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
            }

            /* Loading state for submit button */
            .btn-loading {
                opacity: 0.6;
                cursor: not-allowed;
            }

            /* Better checkbox styling */
            input[type="checkbox"]:checked {
                background-color: #8B5CF6;
                border-color: #8B5CF6;
            }
        </style>
    @endpush

@endsection
