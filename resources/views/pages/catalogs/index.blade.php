@extends('layouts.app')

@section('title', 'Katalog Paket Wedding - JeWePe')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-br from-purple-900 via-purple-800 to-purple-600 py-20 overflow-hidden">
        <div class="absolute inset-0 bg-black opacity-20"></div>
        <div class="absolute inset-0">
            <div class="absolute top-10 left-10 w-32 h-32 bg-purple-300 rounded-full opacity-10 animate-pulse"></div>
            <div class="absolute bottom-20 right-20 w-48 h-48 bg-purple-400 rounded-full opacity-10 animate-bounce"></div>
            <div class="absolute top-1/2 left-1/4 w-20 h-20 bg-pink-300 rounded-full opacity-10 animate-pulse"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
            <h1 class="text-4xl md:text-6xl font-bold mb-6 animate-fade-in-up">
                Katalog Paket <span class="text-purple-300">Wedding</span>
            </h1>
            <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto leading-relaxed animate-fade-in-up-delay">
                Temukan paket wedding impian Anda dari koleksi eksklusif kami dengan berbagai pilihan harga dan fasilitas
            </p>

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12 max-w-4xl mx-auto">
                <div class="bg-white bg-opacity-10 backdrop-blur-sm rounded-xl p-6 animate-fade-in-up-delay-2">
                    <div class="text-3xl font-bold mb-2">{{ $catalogs->total() }}+</div>
                    <div class="text-purple-200">Paket Tersedia</div>
                </div>

                <div class="bg-white bg-opacity-10 backdrop-blur-sm rounded-xl p-6 animate-fade-in-up-delay-4">
                    <div class="text-3xl font-bold mb-2">24/7</div>
                    <div class="text-purple-200">Konsultasi</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Results Summary -->
    <section class="py-6 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="flex items-center space-x-4 text-gray-600 mb-4 md:mb-0">
                    <div class="flex items-center">
                        <i class="fas fa-list mr-2"></i>
                        <span class="font-medium">{{ $catalogs->total() }} paket ditemukan</span>
                    </div>
                    @if ($catalogs->count() > 0)
                        <div class="hidden md:block text-gray-400">|</div>
                        <div class="flex items-center">
                            <i class="fas fa-eye mr-2"></i>
                            <span>Menampilkan {{ $catalogs->firstItem() ?? 0 }}-{{ $catalogs->lastItem() ?? 0 }}</span>
                        </div>
                    @endif
                </div>

                <!-- Active Filters Display -->
                @if (request()->anyFilled(['search', 'price_range', 'min_price', 'max_price']))
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-sm text-gray-500">Filter aktif:</span>

                        @if (request('search'))
                            <span
                                class="inline-flex items-center bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm">
                                <i class="fas fa-search mr-1"></i>
                                "{{ request('search') }}"
                                <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}"
                                    class="ml-2 hover:text-purple-600">
                                    <i class="fas fa-times"></i>
                                </a>
                            </span>
                        @endif

                        @if (request('price_range') || request('min_price'))
                            <span class="inline-flex items-center bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">
                                <i class="fas fa-money-bill-wave mr-1"></i>
                                Harga:
                                @if (request('price_range') && request('price_range') != 'custom')
                                    {{ str_replace('-', ' - ', number_format(explode('-', request('price_range'))[0] / 1000000, 0) . 'M-' . number_format(explode('-', request('price_range'))[1] / 1000000, 0) . 'M') }}
                                @elseif(request('min_price') || request('max_price'))
                                    {{ request('min_price') ? number_format(request('min_price') / 1000000, 1) . 'M' : '0' }}
                                    -
                                    {{ request('max_price') ? number_format(request('max_price') / 1000000, 1) . 'M' : '∞' }}
                                @endif
                                <a href="{{ request()->fullUrlWithQuery(['price_range' => null, 'min_price' => null, 'max_price' => null]) }}"
                                    class="ml-2 hover:text-blue-600">
                                    <i class="fas fa-times"></i>
                                </a>
                            </span>
                        @endif

                        <a href="{{ route('catalogs.index') }}"
                            class="text-sm text-gray-500 hover:text-purple-600 underline">
                            Reset semua
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Catalog Grid -->
    <section class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($catalogs->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                    @foreach ($catalogs as $index => $catalog)
                        <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-3 group animate-fade-in-up"
                            style="animation-delay: {{ $index * 0.1 }}s">

                            <!-- Image Container -->
                            <div class="relative overflow-hidden h-64">
                                @if ($catalog->images)
                                    <img src="{{ asset('storage/' . $catalog->images) }}" alt="{{ $catalog->name }}"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                        loading="lazy">
                                @else
                                    <div
                                        class="w-full h-full bg-gradient-to-br from-purple-400 via-purple-500 to-purple-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-500">
                                        <i class="fas fa-image text-white text-4xl opacity-80"></i>
                                    </div>
                                @endif

                                <!-- Gradient Overlay -->
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                </div>

                                <!-- Floating Action Buttons -->
                                <div
                                    class="absolute top-4 right-4 space-y-2 opacity-0 group-hover:opacity-100 transition-all duration-300 transform translate-x-4 group-hover:translate-x-0">
                                    <button onclick="quickView('{{ $catalog->id }}')"
                                        class="bg-white/90 hover:bg-white text-purple-600 p-2 rounded-full shadow-lg hover:shadow-xl transition-all duration-200 backdrop-blur-sm"
                                        title="Quick View">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button onclick="addToWishlist('{{ $catalog->id }}')"
                                        class="bg-white/90 hover:bg-white text-red-500 p-2 rounded-full shadow-lg hover:shadow-xl transition-all duration-200 backdrop-blur-sm"
                                        title="Add to Wishlist">
                                        <i class="fas fa-heart"></i>
                                    </button>
                                </div>

                                <!-- Price Badge -->
                                <div class="absolute bottom-4 left-4">

                                </div>
                            </div>

                            <!-- Content -->
                            <div class="p-6">
                                <div class="flex items-start justify-between mb-3">
                                    <h3 class="text-lg font-bold text-gray-800 line-clamp-2 flex-1 mr-2">
                                        {{ $catalog->name }}</h3>
                                    @if ($catalog->is_featured ?? false)
                                        <span
                                            class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full font-medium whitespace-nowrap">
                                            <i class="fas fa-star mr-1"></i> Featured
                                        </span>
                                    @endif
                                </div>

                                <p class="text-gray-600 mb-4 text-sm line-clamp-3 leading-relaxed">
                                    {{ Str::limit(strip_tags($catalog->description), 100) }}
                                </p>

                                <!-- Package Highlights -->
                                <div class="mb-4">
                                    <div class="flex flex-wrap gap-1">
                                        <span class="bg-purple-50 text-purple-600 text-xs px-2 py-1 rounded-full">
                                            <i class="fas fa-camera mr-1"></i> Photo
                                        </span>
                                        <span class="bg-purple-50 text-purple-600 text-xs px-2 py-1 rounded-full">
                                            <i class="fas fa-utensils mr-1"></i> Catering
                                        </span>
                                        <span class="bg-purple-50 text-purple-600 text-xs px-2 py-1 rounded-full">
                                            <i class="fas fa-music mr-1"></i> Music
                                        </span>
                                    </div>
                                </div>

                                <!-- Price and Actions -->
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-2xl font-bold text-purple-600">
                                            Rp {{ number_format($catalog->price, 0, ',', '.') }}
                                        </div>
                                        <div class="text-xs text-gray-500">Mulai dari</div>
                                    </div>
                                    <div class="flex space-x-2">
                                        <a href="{{ route('catalogs.show', $catalog) }}"
                                            class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 transform hover:scale-105">
                                            <i class="fas fa-eye mr-1"></i> Detail
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Enhanced Pagination -->
                <div class="mt-16">
                    <div class="bg-white rounded-2xl shadow-lg p-8">
                        <div class="flex flex-col md:flex-row items-center justify-between">
                            <div class="text-gray-600 mb-4 md:mb-0">
                                Halaman {{ $catalogs->currentPage() }} dari {{ $catalogs->lastPage() }}
                                ({{ $catalogs->total() }} total paket)
                            </div>

                            <div class="flex items-center space-x-2">
                                {{ $catalogs->appends(request()->query())->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <!-- Enhanced Empty State -->
                <div class="text-center py-20">
                    <div class="max-w-md mx-auto">
                        <div class="mb-8">
                            <i class="fas fa-search text-8xl text-gray-300 mb-4"></i>
                        </div>
                        <h3 class="text-3xl font-bold text-gray-600 mb-4">
                            @if (request('search'))
                                Tidak Ada Hasil Ditemukan
                            @else
                                Belum Ada Paket Tersedia
                            @endif
                        </h3>
                        <p class="text-gray-500 mb-8 text-lg leading-relaxed">
                            @if (request('search'))
                                Tidak ada paket yang cocok dengan pencarian "<strong>{{ request('search') }}</strong>".
                                <br>Coba gunakan kata kunci yang berbeda atau ubah filter Anda.
                            @else
                                Paket wedding sedang dalam proses persiapan.
                                <br>Silakan kembali lagi nanti atau hubungi kami untuk informasi lebih lanjut.
                            @endif
                        </p>

                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            @if (request()->anyFilled(['search', 'min_price', 'max_price', 'price_range']))
                                <a href="{{ route('catalogs.index') }}"
                                    class="bg-purple-600 hover:bg-purple-700 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-200 transform hover:scale-105">
                                    <i class="fas fa-refresh mr-2"></i> Reset Filter & Cari Lagi
                                </a>
                            @endif

                            @if (isset($settings) && $settings->phone_number1)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings->phone_number1) }}?text={{ urlencode('Halo, saya ingin menanyakan tentang paket wedding yang tersedia.') }}"
                                    target="_blank"
                                    class="bg-green-500 hover:bg-green-600 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-200 transform hover:scale-105">
                                    <i class="fab fa-whatsapp mr-2"></i> Hubungi Kami
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>



    @push('scripts')
        <script>
            // Price range handling
            function updatePriceInputs(select) {
                const customRangeDiv = document.getElementById('custom-price-range');
                const minPriceInput = document.getElementById('min_price');
                const maxPriceInput = document.getElementById('max_price');

                if (select.value === 'custom') {
                    customRangeDiv.style.display = 'block';
                    minPriceInput.value = '';
                    maxPriceInput.value = '';
                } else {
                    customRangeDiv.style.display = 'none';

                    if (select.value) {
                        const [min, max] = select.value.split('-');
                        minPriceInput.value = min;
                        maxPriceInput.value = max;
                    } else {
                        minPriceInput.value = '';
                        maxPriceInput.value = '';
                    }
                }
            }

            // Handle custom price range inputs
            document.getElementById('custom_min_price').addEventListener('input', function() {
                document.getElementById('min_price').value = this.value;
            });

            document.getElementById('custom_max_price').addEventListener('input', function() {
                document.getElementById('max_price').value = this.value;
            });

            // Quick view functionality
            function quickView(catalogId) {
                // You can implement a quick view modal here
                console.log('Quick view for catalog:', catalogId);
                // For now, redirect to detail page
                window.location.href = `/catalogs/${catalogId}`;
            }

            // Wishlist functionality
            function addToWishlist(catalogId) {
                // Implement wishlist functionality here
                console.log('Added to wishlist:', catalogId);

                // Show temporary notification
                const notification = document.createElement('div');
                notification.className =
                    'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300';
                notification.innerHTML = '<i class="fas fa-heart mr-2"></i> Ditambahkan ke wishlist!';
                document.body.appendChild(notification);

                setTimeout(() => {
                    notification.classList.remove('translate-x-full');
                }, 100);

                setTimeout(() => {
                    notification.classList.add('translate-x-full');
                    setTimeout(() => {
                        document.body.removeChild(notification);
                    }, 300);
                }, 3000);
            }

            // Custom package modal functions
            function showCustomPackageModal() {
                document.getElementById('customPackageModal').classList.remove('hidden');
                document.getElementById('customPackageModal').classList.add('flex');
                document.body.style.overflow = 'hidden';
            }

            function closeCustomPackageModal() {
                document.getElementById('customPackageModal').classList.add('hidden');
                document.getElementById('customPackageModal').classList.remove('flex');
                document.body.style.overflow = 'auto';
                document.getElementById('customPackageForm').reset();
            }

            // Handle custom package form submission
            document.getElementById('customPackageForm').addEventListener('submit', function(e) {
                e.preventDefault();

                const name = document.getElementById('customName').value;
                const phone = document.getElementById('customPhone').value;
                const weddingDate = document.getElementById('customWeddingDate').value;
                const budget = document.getElementById('customBudget').value;
                const guests = document.getElementById('customGuests').value;
                const requirements = document.getElementById('customRequirements').value;

                // Get selected services
                const services = [];
                document.querySelectorAll('input[type="checkbox"]:checked').forEach(checkbox => {
                    services.push(checkbox.value);
                });

                let message = `Halo, saya ${name} ingin membuat paket wedding custom.\n\n`;
                message += `📱 Nomor WhatsApp: ${phone}\n`;

                if (weddingDate) {
                    message += `📅 Tanggal Pernikahan: ${weddingDate}\n`;
                }

                if (budget) {
                    message += `💰 Estimasi Budget: ${budget}\n`;
                }

                if (guests) {
                    message += `👥 Jumlah Tamu: ${guests}\n`;
                }

                if (services.length > 0) {
                    message += `\n🎯 Layanan yang Diinginkan:\n`;
                    services.forEach(service => {
                        message += `• ${service}\n`;
                    });
                }

                if (requirements) {
                    message += `\n📝 Detail Kebutuhan:\n${requirements}`;
                }

                const encodedMessage = encodeURIComponent(message);

                @if (isset($settings) && $settings->phone_number1)
                    const phoneNumber = "{{ preg_replace('/[^0-9]/', '', $settings->phone_number1) }}";
                    window.open(`https://wa.me/${phoneNumber}?text=${encodedMessage}`, '_blank');
                    closeCustomPackageModal();
                @else
                    alert('Nomor WhatsApp belum tersedia. Silakan hubungi kami melalui kontak yang tersedia.');
                @endif
            });

            // Close modals when clicking outside
            document.getElementById('customPackageModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeCustomPackageModal();
                }
            });

            // Handle escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeCustomPackageModal();
                }
            });

            // Auto-submit form on filter change (optional)
            document.querySelectorAll('select[name="sort_by"], select[name="sort_order"]').forEach(select => {
                select.addEventListener('change', function() {
                    // Uncomment the next line if you want auto-submit on sort change
                    // document.getElementById('filterForm').submit();
                });
            });

            // Smooth scroll for sticky filter
            let lastScrollY = window.scrollY;
            const filterSection = document.querySelector('.sticky');

            window.addEventListener('scroll', () => {
                const currentScrollY = window.scrollY;

                if (currentScrollY > lastScrollY && currentScrollY > 200) {
                    // Scrolling down
                    filterSection?.classList.add('transform', '-translate-y-full', 'transition-transform',
                        'duration-300');
                } else {
                    // Scrolling up
                    filterSection?.classList.remove('transform', '-translate-y-full');
                }

                lastScrollY = currentScrollY;
            });

            // Initialize on page load
            document.addEventListener('DOMContentLoaded', function() {
                // Set current price range if exists
                const priceRangeSelect = document.querySelector('select[name="price_range"]');
                if (priceRangeSelect && priceRangeSelect.value) {
                    updatePriceInputs(priceRangeSelect);
                }

                // Add loading states to buttons
                document.querySelectorAll('button[type="submit"]').forEach(button => {
                    button.addEventListener('click', function() {
                        const originalText = this.innerHTML;
                        this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
                        this.disabled = true;

                        setTimeout(() => {
                            this.innerHTML = originalText;
                            this.disabled = false;
                        }, 2000);
                    });
                });
            });
        </script>

        <style>
            /* Animations */
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .animate-fade-in-up {
                animation: fadeInUp 0.6s ease-out forwards;
                opacity: 0;
            }

            .animate-fade-in-up-delay {
                animation: fadeInUp 0.6s ease-out 0.2s forwards;
                opacity: 0;
            }

            .animate-fade-in-up-delay-2 {
                animation: fadeInUp 0.6s ease-out 0.4s forwards;
                opacity: 0;
            }

            .animate-fade-in-up-delay-3 {
                animation: fadeInUp 0.6s ease-out 0.6s forwards;
                opacity: 0;
            }

            .animate-fade-in-up-delay-4 {
                animation: fadeInUp 0.6s ease-out 0.8s forwards;
                opacity: 0;
            }

            /* Line clamp utilities */
            .line-clamp-2 {
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            .line-clamp-3 {
                display: -webkit-box;
                -webkit-line-clamp: 3;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            /* Custom scrollbar for modal */
            .max-h-90vh {
                max-height: 90vh;
            }

            .max-h-90vh::-webkit-scrollbar {
                width: 6px;
            }

            .max-h-90vh::-webkit-scrollbar-track {
                background: #f1f1f1;
                border-radius: 3px;
            }

            .max-h-90vh::-webkit-scrollbar-thumb {
                background: #c1c1c1;
                border-radius: 3px;
            }

            .max-h-90vh::-webkit-scrollbar-thumb:hover {
                background: #a8a8a8;
            }

            /* Enhanced pagination styling */
            .pagination {
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 0.5rem;
            }

            .pagination a,
            .pagination span {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                min-width: 2.5rem;
                height: 2.5rem;
                padding: 0.5rem;
                text-decoration: none;
                border: 2px solid #e5e7eb;
                border-radius: 0.75rem;
                font-weight: 500;
                transition: all 0.3s ease;
            }

            .pagination a:hover {
                background-color: #7c3aed;
                color: white;
                border-color: #7c3aed;
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3);
            }

            .pagination .active span {
                background-color: #7c3aed;
                color: white;
                border-color: #7c3aed;
                box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3);
            }

            .pagination .disabled span {
                color: #9ca3af;
                cursor: not-allowed;
                opacity: 0.5;
            }

            /* Floating elements animation */
            @keyframes float {

                0%,
                100% {
                    transform: translateY(0px);
                }

                50% {
                    transform: translateY(-20px);
                }
            }

            .animate-bounce {
                animation: float 3s ease-in-out infinite;
            }

            /* Gradient text */
            .gradient-text {
                background: linear-gradient(45deg, #7c3aed, #a855f7);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            /* Card hover effects */
            .group:hover .group-hover\:scale-110 {
                transform: scale(1.1);
            }

            /* Loading button styles */
            button:disabled {
                opacity: 0.7;
                cursor: not-allowed;
            }

            /* Enhanced select styling */
            select {
                background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
                background-position: right 0.5rem center;
                background-repeat: no-repeat;
                background-size: 1.5em 1.5em;
                padding-right: 2.5rem;
            }

            /* Responsive improvements */
            @media (max-width: 768px) {
                .animate-fade-in-up {
                    animation-delay: 0s;
                }

                .animate-fade-in-up-delay,
                .animate-fade-in-up-delay-2,
                .animate-fade-in-up-delay-3,
                .animate-fade-in-up-delay-4 {
                    animation-delay: 0.1s;
                }
            }
        </style>
    @endpush

@endsection
