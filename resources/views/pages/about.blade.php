@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-purple-600 to-purple-800 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center text-white">
                <h1 class="text-4xl md:text-5xl font-bold mb-6">
                    Tentang <span class="text-purple-200">JeWePe</span>
                </h1>
                <p class="text-xl opacity-90 max-w-3xl mx-auto">
                    Mewujudkan pernikahan impian Anda dengan pengalaman, dedikasi, dan cinta dalam setiap detail
                </p>
            </div>
        </div>
    </section>

    <!-- Company Overview -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:grid lg:grid-cols-2 lg:gap-12 items-center">
                <div class="mb-8 lg:mb-0">
                    <img src="{{ asset('storage/' . $settings->logo) }}" alt="Tim JeWePe"
                        class="rounded-xl shadow-lg w-full h-auto">
                </div>
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-6">
                        Siapa Kami?
                    </h2>
                    <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                        {{ $settings->website_name ?? 'JeWePe Wedding Organizer' }} adalah perusahaan wedding organizer
                        profesional
                        yang telah dipercaya oleh ratusan pasangan untuk mewujudkan pernikahan impian mereka.
                        Dengan pengalaman lebih dari 5 tahun di industri wedding, kami memahami betul bahwa setiap
                        pasangan memiliki visi unik untuk hari spesial mereka.
                    </p>
                    <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                        Tim profesional kami terdiri dari wedding planner berpengalaman, dekorator kreatif,
                        koordinator acara yang teliti, dan vendor-vendor terpilih yang siap memberikan layanan terbaik.
                        Kami berkomitmen untuk menghadirkan pernikahan yang tidak hanya indah, tetapi juga berkesan
                        dan sesuai dengan kepribadian Anda.
                    </p>
                    <div class="grid grid-cols-2 gap-6">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-purple-600 mb-2">500+</div>
                            <p class="text-gray-600">Pasangan Bahagia</p>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-purple-600 mb-2">5+</div>
                            <p class="text-gray-600">Tahun Pengalaman</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision & Mission -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                    Visi & <span class="text-purple-600">Misi Kami</span>
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Vision -->
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <div class="text-center mb-6">
                        <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-eye text-purple-600 text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800">Visi</h3>
                    </div>
                    <p class="text-gray-600 leading-relaxed text-center">
                        Menjadi wedding organizer terdepan di Indonesia yang dikenal karena kreativitas,
                        profesionalisme, dan dedikasi dalam mewujudkan pernikahan impian setiap pasangan
                        dengan layanan yang personal dan berkualitas tinggi.
                    </p>
                </div>

                <!-- Mission -->
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <div class="text-center mb-6">
                        <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-bullseye text-purple-600 text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800">Misi</h3>
                    </div>
                    <ul class="text-gray-600 space-y-3">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-purple-600 mt-1 mr-3"></i>
                            <span>Memberikan layanan wedding organizer yang profesional dan terpercaya</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-purple-600 mt-1 mr-3"></i>
                            <span>Menghadirkan inovasi dan kreativitas dalam setiap konsep pernikahan</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-purple-600 mt-1 mr-3"></i>
                            <span>Membangun hubungan jangka panjang dengan klien berdasarkan kepercayaan</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Services -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                    Layanan <span class="text-purple-600">Unggulan</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Paket lengkap untuk mewujudkan pernikahan impian Anda
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="text-center p-6 rounded-xl border border-gray-200 hover:shadow-lg transition-shadow">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-calendar-alt text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Wedding Planning</h3>
                    <p class="text-gray-600">Perencanaan detail dari A hingga Z untuk pernikahan yang sempurna</p>
                </div>

                <div class="text-center p-6 rounded-xl border border-gray-200 hover:shadow-lg transition-shadow">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-palette text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Dekorasi & Styling</h3>
                    <p class="text-gray-600">Dekorasi kreatif dan styling unik sesuai tema dan konsep pilihan Anda</p>
                </div>

                <div class="text-center p-6 rounded-xl border border-gray-200 hover:shadow-lg transition-shadow">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-utensils text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Catering Service</h3>
                    <p class="text-gray-600">Menu makanan lezat dan berkualitas untuk kepuasan tamu undangan</p>
                </div>

                <div class="text-center p-6 rounded-xl border border-gray-200 hover:shadow-lg transition-shadow">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-camera text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Dokumentasi</h3>
                    <p class="text-gray-600">Foto dan video profesional untuk mengabadikan momen berharga</p>
                </div>

                <div class="text-center p-6 rounded-xl border border-gray-200 hover:shadow-lg transition-shadow">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-music text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Entertainment</h3>
                    <p class="text-gray-600">MC profesional dan hiburan yang akan membuat acara semakin meriah</p>
                </div>

                <div class="text-center p-6 rounded-xl border border-gray-200 hover:shadow-lg transition-shadow">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-headset text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Event Coordination</h3>
                    <p class="text-gray-600">Koordinasi acara yang sempurna dari persiapan hingga selesai</p>
                </div>
            </div>
        </div>
    </section>



    <!-- Why Choose Us -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                    Mengapa Memilih <span class="text-purple-600">JeWePe?</span>
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-6">
                    <div class="flex items-start space-x-4">
                        <div class="bg-purple-100 p-3 rounded-full">
                            <i class="fas fa-award text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">Pengalaman Terpercaya</h3>
                            <p class="text-gray-600">Lebih dari 5 tahun pengalaman dengan 500+ pernikahan sukses</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4">
                        <div class="bg-purple-100 p-3 rounded-full">
                            <i class="fas fa-heart text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">Personal Touch</h3>
                            <p class="text-gray-600">Setiap detail dirancang khusus sesuai kepribadian dan keinginan Anda
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4">
                        <div class="bg-purple-100 p-3 rounded-full">
                            <i class="fas fa-shield-alt text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">Garansi Kepuasan</h3>
                            <p class="text-gray-600">Komitmen penuh untuk kepuasan klien dengan jaminan kualitas</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="flex items-start space-x-4">
                        <div class="bg-purple-100 p-3 rounded-full">
                            <i class="fas fa-dollar-sign text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">Harga Transparan</h3>
                            <p class="text-gray-600">Tidak ada biaya tersembunyi, semua detail biaya dijelaskan dengan
                                jelas</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4">
                        <div class="bg-purple-100 p-3 rounded-full">
                            <i class="fas fa-clock text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">Layanan 24/7</h3>
                            <p class="text-gray-600">Tim support siaga 24 jam untuk membantu kebutuhan Anda</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4">
                        <div class="bg-purple-100 p-3 rounded-full">
                            <i class="fas fa-handshake text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">Vendor Network</h3>
                            <p class="text-gray-600">Jaringan vendor terpercaya untuk hasil maksimal dengan harga terbaik
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Info -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                    Hubungi <span class="text-purple-600">Kami</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Siap membantu mewujudkan pernikahan impian Anda
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Phone -->
                @if (isset($settings) && $settings->phone_number1)
                    <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                        <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-phone text-green-600 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Telepon</h3>
                        <p class="text-gray-600">{{ $settings->phone_number1 }}</p>
                        @if ($settings->phone_number2)
                            <p class="text-gray-600">{{ $settings->phone_number2 }}</p>
                        @endif
                    </div>
                @endif

                <!-- Email -->
                @if (isset($settings) && $settings->email1)
                    <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                        <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-envelope text-blue-600 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Email</h3>
                        <p class="text-gray-600 text-sm">{{ $settings->email1 }}</p>
                        @if ($settings->email2)
                            <p class="text-gray-600 text-sm">{{ $settings->email2 }}</p>
                        @endif
                    </div>
                @endif

                <!-- Address -->
                @if (isset($settings) && $settings->address)
                    <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                        <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-map-marker-alt text-red-600 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Alamat</h3>
                        <p class="text-gray-600 text-sm">{{ $settings->address }}</p>
                    </div>
                @endif

                <!-- Business Hours -->
                <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-clock text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">
                        {{ $settings->header_bussines_hour ?? 'Jam Operasional' }}
                    </h3>
                    <div class="text-gray-600 text-sm">
                        {!! $settings->time_bussines_hour ?? 'Senin - Jumat: 09:00 - 17:00<br>Sabtu: 09:00 - 15:00<br>Minggu: Tutup' !!}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-gradient-to-r from-purple-600 to-purple-800 text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-6">
                Siap Memulai Perjalanan Menuju Pernikahan Impian?
            </h2>
            <p class="text-xl mb-8 opacity-90">
                Jangan ragu untuk menghubungi kami. Tim profesional kami siap membantu mewujudkan hari spesial Anda!
            </p>
            <div class="space-x-4">
                <a href="{{ route('catalogs') }}"
                    class="bg-white text-purple-600 hover:bg-gray-100 px-8 py-3 rounded-lg text-lg font-semibold transition-colors duration-200 inline-block">
                    <i class="fas fa-gift mr-2"></i> Lihat Paket
                </a>
                <a href="{{ route('order.create') }}"
                    class="bg-green-500 hover:bg-green-600 text-white px-8 py-3 rounded-lg text-lg font-semibold transition-colors duration-200 inline-block">
                    <i class="fas fa-calendar-check mr-2"></i> Konsultasi Gratis
                </a>
            </div>
        </div>
    </section>

    @push('scripts')
        <style>
            .aspect-w-16 {
                position: relative;
                padding-bottom: 56.25%;
                /* 16:9 aspect ratio */
            }

            .aspect-w-16>* {
                position: absolute;
                height: 100%;
                width: 100%;
                top: 0;
                left: 0;
            }
        </style>
    @endpush

@endsection
