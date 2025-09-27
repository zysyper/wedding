@extends('layouts.app')

@section('title', $catalog->name . ' - Detail Paket Wedding')

@section('content')
    <!-- Breadcrumb -->
    <section class="py-6 bg-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('home') }}"
                            class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-purple-600">
                            <i class="fas fa-home mr-2"></i> Beranda
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <a href="{{ route('catalogs.index') }}"
                                class="ml-1 text-sm font-medium text-gray-700 hover:text-purple-600">
                                Katalog
                            </a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <span class="ml-1 text-sm font-medium text-gray-500">{{ Str::limit($catalog->name, 30) }}</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Image Section -->
                <div class="space-y-4">
                    <div class="aspect-w-4 aspect-h-3 rounded-xl overflow-hidden">
                        @if ($catalog->images)
                            <img src="{{ asset('storage/' . $catalog->images) }}" alt="{{ $catalog->name }}"
                                class="w-full h-96 object-cover rounded-xl shadow-lg" id="main-image">
                        @else
                            <div
                                class="w-full h-96 bg-gradient-to-br from-purple-400 to-purple-600 rounded-xl shadow-lg flex items-center justify-center">
                                <i class="fas fa-image text-white text-6xl"></i>
                            </div>
                        @endif
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex space-x-4">
                        @if ($catalog->images)
                            <button onclick="openImageModal()"
                                class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-lg transition-colors duration-200">
                                <i class="fas fa-expand mr-2"></i> Perbesar Gambar
                            </button>
                        @endif
                        <button onclick="sharePackage()"
                            class="flex-1 bg-blue-100 hover:bg-blue-200 text-blue-800 px-4 py-2 rounded-lg transition-colors duration-200">
                            <i class="fas fa-share-alt mr-2"></i> Share
                        </button>
                    </div>
                </div>

                <!-- Details Section -->
                <div class="space-y-6">
                    <div>
                        <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">{{ $catalog->name }}</h1>
                        <div class="flex items-center space-x-4 text-sm text-gray-600 mb-6">
                            <span><i class="fas fa-calendar-alt mr-1"></i> Ditambahkan
                                {{ $catalog->created_at->diffForHumans() }}</span>
                            <span><i class="fas fa-eye mr-1"></i> Wedding Package</span>
                        </div>
                    </div>

                    <!-- Price -->
                    <div class="bg-purple-50 p-6 rounded-xl border border-purple-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-purple-600 font-medium mb-1">Harga Paket</p>
                                <p class="text-3xl font-bold text-purple-800">
                                    Rp {{ number_format($catalog->price, 0, ',', '.') }}
                                </p>
                                <p class="text-sm text-purple-600 mt-1">*Harga dapat berubah sewaktu-waktu</p>
                            </div>
                            <div class="text-purple-600">
                                <i class="fas fa-gift text-4xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-3">Deskripsi Paket</h3>
                        <div class="prose prose-gray max-w-none">
                            {!! nl2br(e($catalog->description)) !!}
                        </div>
                    </div>


                    <!-- Additional Info -->
                    <div class="bg-gray-50 p-6 rounded-xl">
                        <h4 class="font-semibold text-gray-800 mb-3">Informasi Tambahan</h4>
                        <div class="space-y-2 text-sm text-gray-600">
                            <p><i class="fas fa-check text-green-500 mr-2"></i> Konsultasi gratis sebelum booking</p>
                            <p><i class="fas fa-check text-green-500 mr-2"></i> Tim profesional berpengalaman</p>
                            <p><i class="fas fa-check text-green-500 mr-2"></i> Garansi kepuasan pelanggan</p>
                            <p><i class="fas fa-check text-green-500 mr-2"></i> Fleksibel sesuai kebutuhan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Packages -->
    @if ($relatedCatalogs->count() > 0)
        <section class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-800 mb-4">
                        Paket <span class="text-purple-600">Serupa</span>
                    </h2>
                    <p class="text-xl text-gray-600">
                        Paket wedding lainnya yang mungkin Anda sukai
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($relatedCatalogs as $related)
                        <div
                            class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                            <div class="relative">
                                @if ($related->images)
                                    <img src="{{ asset('storage/' . $related->images) }}" alt="{{ $related->name }}"
                                        class="w-full h-48 object-cover">
                                @else
                                    <div
                                        class="w-full h-48 bg-gradient-to-br from-purple-400 to-purple-600 flex items-center justify-center">
                                        <i class="fas fa-image text-white text-3xl"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="p-6">
                                <h3 class="text-lg font-bold text-gray-800 mb-2">{{ $related->name }}</h3>
                                <p class="text-gray-600 mb-4 text-sm line-clamp-3">
                                    {{ Str::limit(strip_tags($related->description), 80) }}
                                </p>
                                <div class="flex items-center justify-between">
                                    <div class="text-xl font-bold text-purple-600">
                                        Rp {{ number_format($related->price, 0, ',', '.') }}
                                    </div>
                                    <a href="{{ route('catalogs.show', $related) }}"
                                        class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm transition-colors duration-200">
                                        <i class="fas fa-eye mr-1"></i> Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Image Modal -->
    <div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 z-50 hidden items-center justify-center p-4">
        <div class="relative max-w-4xl max-h-full">
            <button onclick="closeImageModal()" class="absolute -top-10 right-0 text-white hover:text-gray-300">
                <i class="fas fa-times text-2xl"></i>
            </button>
            @if ($catalog->images)
                <img src="{{ asset('storage/' . $catalog->images) }}" alt="{{ $catalog->name }}"
                    class="max-w-full max-h-full object-contain rounded-lg">
            @endif
        </div>
    </div>

    <!-- Consultation Modal -->
    <div id="consultationModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-md w-full p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-semibold text-gray-800">Konsultasi Gratis</h3>
                <button onclick="closeConsultationModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form id="consultationForm" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                    <input type="text" id="consultName" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nomor WhatsApp</label>
                    <input type="tel" id="consultPhone" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Pernikahan (Opsional)</label>
                    <input type="date" id="consultDate"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pertanyaan/Catatan</label>
                    <textarea id="consultMessage" rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500"
                        placeholder="Tuliskan pertanyaan atau catatan khusus..."></textarea>
                </div>

                <div class="flex space-x-3 pt-4">
                    <button type="button" onclick="closeConsultationModal()"
                        class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-lg transition-colors duration-200">
                        Batal
                    </button>
                    <button type="submit"
                        class="flex-1 bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                        Kirim Konsultasi
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            function openImageModal() {
                document.getElementById('imageModal').classList.remove('hidden');
                document.getElementById('imageModal').classList.add('flex');
                document.body.style.overflow = 'hidden';
            }

            function closeImageModal() {
                document.getElementById('imageModal').classList.add('hidden');
                document.getElementById('imageModal').classList.remove('flex');
                document.body.style.overflow = 'auto';
            }

            function showConsultationModal() {
                document.getElementById('consultationModal').classList.remove('hidden');
                document.getElementById('consultationModal').classList.add('flex');
                document.body.style.overflow = 'hidden';
            }

            function closeConsultationModal() {
                document.getElementById('consultationModal').classList.add('hidden');
                document.getElementById('consultationModal').classList.remove('flex');
                document.body.style.overflow = 'auto';
                // Reset form
                document.getElementById('consultationForm').reset();
            }

            function orderPackage() {
                const packageName = "{{ $catalog->name }}";
                const packagePrice = "Rp {{ number_format($catalog->price, 0, ',', '.') }}";
                const message =
                    `Halo, saya ingin memesan paket wedding "${packageName}" dengan harga ${packagePrice}. Mohon informasi lebih lanjut untuk proses pemesanan.`;
                const encodedMessage = encodeURIComponent(message);

                @if (isset($settings) && $settings->phone_number1)
                    const phoneNumber = "{{ preg_replace('/[^0-9]/', '', $settings->phone_number1) }}";
                    window.open(`https://wa.me/${phoneNumber}?text=${encodedMessage}`, '_blank');
                @else
                    alert('Nomor WhatsApp belum tersedia. Silakan hubungi kami melalui kontak yang tersedia.');
                @endif
            }

            function sharePackage() {
                if (navigator.share) {
                    navigator.share({
                        title: "{{ $catalog->name }} - JeWePe Wedding",
                        text: "Lihat paket wedding ini: {{ $catalog->name }}",
                        url: window.location.href
                    });
                } else {
                    // Fallback for browsers that don't support Web Share API
                    navigator.clipboard.writeText(window.location.href).then(function() {
                        alert('Link berhasil disalin ke clipboard!');
                    });
                }
            }

            // Handle consultation form submission
            document.getElementById('consultationForm').addEventListener('submit', function(e) {
                e.preventDefault();

                const name = document.getElementById('consultName').value;
                const phone = document.getElementById('consultPhone').value;
                const date = document.getElementById('consultDate').value;
                const message = document.getElementById('consultMessage').value;
                const packageName = "{{ $catalog->name }}";

                let consultMessage =
                    `Halo, saya ${name} ingin berkonsultasi mengenai paket wedding "${packageName}".\n\n`;
                consultMessage += `Nomor WhatsApp: ${phone}\n`;

                if (date) {
                    consultMessage += `Rencana tanggal pernikahan: ${date}\n`;
                }

                if (message) {
                    consultMessage += `\nPertanyaan/Catatan:\n${message}`;
                }

                const encodedMessage = encodeURIComponent(consultMessage);

                @if (isset($settings) && $settings->phone_number1)
                    const phoneNumber = "{{ preg_replace('/[^0-9]/', '', $settings->phone_number1) }}";
                    window.open(`https://wa.me/${phoneNumber}?text=${encodedMessage}`, '_blank');
                    closeConsultationModal();
                @else
                    alert('Nomor WhatsApp belum tersedia. Silakan hubungi kami melalui kontak yang tersedia.');
                @endif
            });

            // Close modals when clicking outside
            document.getElementById('imageModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeImageModal();
                }
            });

            document.getElementById('consultationModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeConsultationModal();
                }
            });

            // Handle escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeImageModal();
                    closeConsultationModal();
                }
            });
        </script>

        <style>
            .line-clamp-3 {
                display: -webkit-box;
                -webkit-line-clamp: 3;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            .prose {
                line-height: 1.6;
            }

            .prose p {
                margin-bottom: 1rem;
            }

            /* Modal animations */
            #imageModal,
            #consultationModal {
                backdrop-filter: blur(4px);
            }

            #imageModal.flex,
            #consultationModal.flex {
                animation: modalFadeIn 0.3s ease-out;
            }

            @keyframes modalFadeIn {
                from {
                    opacity: 0;
                    transform: scale(0.95);
                }

                to {
                    opacity: 1;
                    transform: scale(1);
                }
            }

            /* Responsive image container */
            .aspect-w-4 {
                position: relative;
                width: 100%;
            }

            .aspect-w-4.aspect-h-3 {
                padding-bottom: 75%;
                /* 4:3 Aspect Ratio */
            }

            .aspect-w-4 img {
                position: absolute;
                height: 100%;
                width: 100%;
                top: 0;
                right: 0;
                bottom: 0;
                left: 0;
            }
        </style>
    @endpush

@endsection
