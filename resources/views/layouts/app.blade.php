<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - {{ $settings->website_name ?? 'JeWePe Wedding Organizer' }}</title>

    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Custom Styles -->
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .hero-bg {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.3)), url('/images/wedding-hero.jpg');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2">
                        @if (isset($settings) && $settings->logo)
                            <img src="{{ asset('storage/' . $settings->logo) }}" alt="Logo" class="h-8 w-8">
                        @endif
                        <span class="text-xl font-bold text-gray-800">{{ $settings->website_name ?? 'JeWePe' }}</span>
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}"
                        class="nav-link {{ request()->routeIs('home') ? 'text-purple-600 border-b-2 border-purple-600' : 'text-gray-700 hover:text-purple-600' }} px-3 py-2 transition-colors duration-200">
                        <i class="fas fa-home mr-1"></i> Home
                    </a>
                    <a href="{{ route('catalogs') }}"
                        class="nav-link {{ request()->routeIs('catalogs*') ? 'text-purple-600 border-b-2 border-purple-600' : 'text-gray-700 hover:text-purple-600' }} px-3 py-2 transition-colors duration-200">
                        <i class="fas fa-gift mr-1"></i> Katalog
                    </a>
                    <a href="{{ route('about') }}"
                        class="nav-link {{ request()->routeIs('about') ? 'text-purple-600 border-b-2 border-purple-600' : 'text-gray-700 hover:text-purple-600' }} px-3 py-2 transition-colors duration-200">
                        <i class="fas fa-info-circle mr-1"></i> Tentang Kami
                    </a>
                    <a href="{{ route('order.create') }}"
                        class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                        <i class="fas fa-calendar-check mr-1"></i> Pesan Sekarang
                    </a>
                    @auth

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit"
                                class="text-gray-700 hover:text-red-600 px-3 py-2 transition-colors duration-200">
                                <i class="fas fa-sign-out-alt mr-1"></i> Logout
                            </button>
                        </form>
                    @endauth
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button type="button"
                        class="mobile-menu-button text-gray-700 hover:text-purple-600 focus:outline-none">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <div class="mobile-menu hidden md:hidden bg-white border-t">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="{{ route('home') }}"
                    class="block px-3 py-2 text-gray-700 hover:text-purple-600 {{ request()->routeIs('home') ? 'bg-purple-50 text-purple-600' : '' }}">
                    <i class="fas fa-home mr-2"></i> Home
                </a>
                <a href="{{ route('catalogs') }}"
                    class="block px-3 py-2 text-gray-700 hover:text-purple-600 {{ request()->routeIs('catalogs*') ? 'bg-purple-50 text-purple-600' : '' }}">
                    <i class="fas fa-gift mr-2"></i> Katalog
                </a>
                <a href="{{ route('about') }}"
                    class="block px-3 py-2 text-gray-700 hover:text-purple-600 {{ request()->routeIs('about') ? 'bg-purple-50 text-purple-600' : '' }}">
                    <i class="fas fa-info-circle mr-2"></i> Tentang Kami
                </a>
                <a href="{{ route('order.create') }}"
                    class="block px-3 py-2 bg-purple-600 text-white rounded-lg mx-3 text-center">
                    <i class="fas fa-calendar-check mr-2"></i> Pesan Sekarang
                </a>
                @auth

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left px-3 py-2 text-gray-700 hover:text-red-600">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Alert Messages -->
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mx-4 mt-4"
            role="alert">
            <strong class="font-bold">Berhasil!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mx-4 mt-4" role="alert">
            <strong class="font-bold">Error!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div class="col-span-1 md:col-span-2">
                    <h3 class="text-xl font-bold mb-4">{{ $settings->website_name ?? 'JeWePe Wedding Organizer' }}</h3>
                    <p class="text-gray-300 mb-4">
                        Mewujudkan pernikahan impian Anda dengan pelayanan terbaik dan paket wedding yang lengkap.
                    </p>
                    <div class="flex space-x-4">
                        @if (isset($settings) && $settings->facebook_url)
                            <a href="{{ $settings->facebook_url }}"
                                class="text-gray-300 hover:text-white transition-colors">
                                <i class="fab fa-facebook text-2xl"></i>
                            </a>
                        @endif
                        @if (isset($settings) && $settings->instagram_url)
                            <a href="{{ $settings->instagram_url }}"
                                class="text-gray-300 hover:text-white transition-colors">
                                <i class="fab fa-instagram text-2xl"></i>
                            </a>
                        @endif
                        @if (isset($settings) && $settings->youtube_url)
                            <a href="{{ $settings->youtube_url }}"
                                class="text-gray-300 hover:text-white transition-colors">
                                <i class="fab fa-youtube text-2xl"></i>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Kontak</h4>
                    <div class="space-y-2 text-gray-300">
                        @if (isset($settings) && $settings->phone_number1)
                            <p><i class="fas fa-phone mr-2"></i> {{ $settings->phone_number1 }}</p>
                        @endif
                        @if (isset($settings) && $settings->phone_number2)
                            <p><i class="fas fa-phone mr-2"></i> {{ $settings->phone_number2 }}</p>
                        @endif
                        @if (isset($settings) && $settings->email1)
                            <p><i class="fas fa-envelope mr-2"></i> {{ $settings->email1 }}</p>
                        @endif
                        @if (isset($settings) && $settings->address)
                            <p><i class="fas fa-map-marker-alt mr-2"></i> {{ $settings->address }}</p>
                        @endif
                    </div>
                </div>

                <!-- Business Hours -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">
                        {{ $settings->header_bussines_hour ?? 'Jam Operasional' }}
                    </h4>
                    <div class="text-gray-300 text-sm">
                        {!! $settings->time_bussines_hour ?? 'Senin - Jumat: 09:00 - 17:00<br>Sabtu: 09:00 - 15:00<br>Minggu: Tutup' !!}
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-300">
                <p>&copy; {{ date('Y') }} {{ $settings->website_name ?? 'JeWePe Wedding Organizer' }}. All rights
                    reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Mobile menu toggle
        document.querySelector('.mobile-menu-button').addEventListener('click', function() {
            const mobileMenu = document.querySelector('.mobile-menu');
            mobileMenu.classList.toggle('hidden');
        });

        // Auto hide alerts
        setTimeout(function() {
            const alerts = document.querySelectorAll('[role="alert"]');
            alerts.forEach(function(alert) {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.remove();
                }, 500);
            });
        }, 5000);
    </script>

    @stack('scripts')
</body>

</html>
