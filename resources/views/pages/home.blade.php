@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <!-- Hero Section -->
    <section class="hero-bg min-h-screen flex items-center">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="text-center text-white">
                <h1 class="text-4xl md:text-6xl font-bold mb-6 animate-fade-in">
                    Wujudkan Pernikahan
                    <span class="text-purple-300">Impian Anda</span>
                </h1>
                <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto leading-relaxed">
                    Dengan pengalaman bertahun-tahun, kami siap membantu mewujudkan hari spesial Anda
                    dengan pelayanan terbaik dan paket wedding yang sesuai dengan impian Anda.
                </p>
                <div class="space-x-4">
                    <a href=""
                        class="bg-purple-600 hover:bg-purple-700 text-white px-8 py-4 rounded-lg text-lg font-semibold transition-all duration-300 inline-block transform hover:scale-105">
                        <i class="fas fa-eye mr-2"></i> Lihat Paket
                    </a>
                    <a href=""
                        class="bg-transparent border-2 border-white hover:bg-white hover:text-purple-600 text-white px-8 py-4 rounded-lg text-lg font-semibold transition-all duration-300 inline-block transform hover:scale-105">
                        <i class="fas fa-calendar-check mr-2"></i> Pesan Sekarang
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="p-6">
                    <div class="text-4xl font-bold text-purple-600 mb-2">
                        <i class="fas fa-heart"></i> 500+
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Pasangan Bahagia</h3>
                    <p class="text-gray-600">Telah mempercayakan hari spesial mereka kepada kami</p>
                </div>
                <div class="p-6">
                    <div class="text-4xl font-bold text-purple-600 mb-2">
                        <i class="fas fa-star"></i> 5.0
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Rating Kepuasan</h3>
                    <p class="text-gray-600">Berdasarkan testimoni dari pelanggan kami</p>
                </div>
                <div class="p-6">
                    <div class="text-4xl font-bold text-purple-600 mb-2">
                        <i class="fas fa-clock"></i> 5+
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Tahun Pengalaman</h3>
                    <p class="text-gray-600">Dalam mengorganisir pernikahan impian</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Packages -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                    Paket Wedding <span class="text-purple-600">Unggulan</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Pilihan paket terbaik dengan fasilitas lengkap untuk hari spesial Anda
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($featuredCatalogs as $catalog)
                    <div
                        class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                        <div class="relative">
                            @if ($catalog->images)
                                <img src="{{ asset('storage/' . $catalog->images) }}" alt="{{ $catalog->name }}"
                                    class="w-full h-64 object-cover">
                            @else
                                <div
                                    class="w-full h-64 bg-gradient-to-br from-purple-400 to-purple-600 flex items-center justify-center">
                                    <i class="fas fa-image text-white text-4xl"></i>
                                </div>
                            @endif
                            <div class="absolute top-4 right-4">
                                <span class="bg-purple-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                    <i class="fas fa-star mr-1"></i> Unggulan
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $catalog->name }}</h3>
                            <p class="text-gray-600 mb-4 line-clamp-3">
                                {{ Str::limit(strip_tags($catalog->description), 100) }}
                            </p>
                            <div class="flex items-center justify-between">
                                <div class="text-2xl font-bold text-purple-600">
                                    Rp {{ number_format($catalog->price, 0, ',', '.') }}
                                </div>
                                <a href=""
                                    class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                                    <i class="fas fa-eye mr-1"></i> Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-8">
                        <i class="fas fa-box-open text-4xl text-gray-400 mb-4"></i>
                        <p class="text-gray-500 text-lg">Belum ada paket unggulan tersedia</p>
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-12">
                <a href=""
                    class="bg-purple-600 hover:bg-purple-700 text-white px-8 py-3 rounded-lg text-lg font-semibold transition-colors duration-200 inline-block">
                    <i class="fas fa-gift mr-2"></i> Lihat Semua Paket
                </a>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                    Mengapa Memilih <span class="text-purple-600">JeWePe?</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Kami berkomitmen memberikan pelayanan terbaik untuk hari spesial Anda
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center p-6">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-users text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Tim Profesional</h3>
                    <p class="text-gray-600">Didukung tim berpengalaman dan profesional di bidangnya</p>
                </div>
                <div class="text-center p-6">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-palette text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Dekorasi Eksklusif</h3>
                    <p class="text-gray-600">Dekorasi unik dan menarik sesuai tema pernikahan Anda</p>
                </div>
                <div class="text-center p-6">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-utensils text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Catering Berkualitas</h3>
                    <p class="text-gray-600">Menu makanan lezat dan berkualitas untuk tamu undangan</p>
                </div>
                <div class="text-center p-6">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-headset text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Layanan 24/7</h3>
                    <p class="text-gray-600">Siap melayani dan membantu Anda kapan saja dibutuhkan</p>
                </div>
            </div>
        </div>
    </section>



    <!-- CTA Section -->
    <section class="py-16 gradient-bg">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
            <h2 class="text-3xl md:text-4xl font-bold mb-6">
                Siap Mewujudkan Pernikahan Impian Anda?
            </h2>
            <p class="text-xl mb-8 opacity-90">
                Konsultasikan rencana pernikahan Anda dengan tim profesional kami sekarang juga!
            </p>
            <div class="space-x-4">
                <a href=""
                    class="bg-white text-purple-600 hover:bg-gray-100 px-8 py-3 rounded-lg text-lg font-semibold transition-colors duration-200 inline-block">
                    <i class="fas fa-calendar-check mr-2"></i> Pesan Paket
                </a>
                @if (isset($settings) && $settings->phone_number1)
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings->phone_number1) }}" target="_blank"
                        class="bg-green-500 hover:bg-green-600 text-white px-8 py-3 rounded-lg text-lg font-semibold transition-colors duration-200 inline-block">
                        <i class="fab fa-whatsapp mr-2"></i> WhatsApp
                    </a>
                @endif
            </div>
        </div>
    </section>

    @push('scripts')
        <style>
            .animate-fade-in {
                animation: fadeInUp 1s ease-out;
            }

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

            .line-clamp-3 {
                display: -webkit-box;
                -webkit-line-clamp: 3;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
        </style>
    @endpush

@endsection
