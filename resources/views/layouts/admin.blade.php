<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - Wedding Organizer JeWePe</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-indigo-800 text-white">
            <div class="p-6">
                <h1 class="text-xl font-bold">WO JeWePe Admin</h1>
            </div>
            <nav class="mt-6">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center px-6 py-3 hover:bg-indigo-700 {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-700 border-r-4 border-white' : '' }}">
                    <i class="fas fa-tachometer-alt mr-3"></i>
                    Dashboard
                </a>
                <a href="{{ route('admin.catalogs.index') }}"
                    class="flex items-center px-6 py-3 hover:bg-indigo-700 {{ request()->routeIs('admin.catalogs.*') ? 'bg-indigo-700 border-r-4 border-white' : '' }}">
                    <i class="fas fa-book mr-3"></i>
                    Kelola Katalog
                </a>
                <a href="{{ route('admin.orders.index') }}"
                    class="flex items-center px-6 py-3 hover:bg-indigo-700 {{ request()->routeIs('admin.orders.*') ? 'bg-indigo-700 border-r-4 border-white' : '' }}">
                    <i class="fas fa-shopping-cart mr-3"></i>
                    Kelola Pesanan
                </a>
                <a href="{{ route('admin.settings.index') }}"
                    class="flex items-center px-6 py-3 hover:bg-indigo-700 {{ request()->routeIs('admin.settings.*') ? 'bg-indigo-700 border-r-4 border-white' : '' }}">
                    <i class="fas fa-cog mr-3"></i>
                    Kelola Profil
                </a>
                <form method="POST" action="{{ route('logout') }}" class="mt-8">
                    @csrf
                    <button type="submit" class="flex items-center px-6 py-3 w-full text-left hover:bg-indigo-700">
                        <i class="fas fa-sign-out-alt mr-3"></i>
                        Logout
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="flex items-center justify-between px-6 py-4">
                    <h2 class="text-xl font-semibold text-gray-800">@yield('header', 'Dashboard')</h2>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-600">Selamat datang, {{ auth()->user()->name }}</span>
                        <div class="w-8 h-8 bg-indigo-600 rounded-full flex items-center justify-center">
                            <span
                                class="text-white text-sm font-medium">{{ substr(auth()->user()->name, 0, 1) }}</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 overflow-y-auto p-6">
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4"
                        role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Auto hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('[role="alert"]');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
</body>

</html>
