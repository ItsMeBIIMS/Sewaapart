<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SARP') }} - @yield('title', 'Sewa Apartemen Terbaik')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('SARP.svg') }}">):
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans antialiased">
    <!-- Navbar -->
    <nav class="bg-white shadow-sm sticky top-0 z-50" x-data="{ mobileOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <div class="bg-blue-600 text-white font-bold text-xl px-3 py-1 rounded-lg">SA</div>
                    <span class="text-xl font-bold text-gray-900">SARP</span>
                </a>

                <!-- Desktop Nav -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 font-medium transition-colors {{ request()->routeIs('home') ? 'text-blue-600 border-b-2 border-blue-600' : '' }}">Beranda</a>
                    <a href="{{ route('home') }}#apartments" class="text-gray-700 hover:text-blue-600 font-medium transition-colors">Apartemen</a>

                    @auth
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors font-medium text-sm">
                                Menu Admin
                            </a>
                        @endif
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-1.5 text-gray-700 hover:text-blue-600 font-medium transition-colors text-sm">
                                <div class="w-8 h-8 {{ auth()->user()->isKepala() ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-600' }} rounded-full flex items-center justify-center font-bold text-xs">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                                <span class="font-semibold">{{ auth()->user()->display_name }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-100 py-1 z-50">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">Keluar</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 bg-gray-900 text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition-colors font-medium text-sm">
                            <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            <span>Login Admin</span>
                        </a>
                    @endauth
                </div>

                <!-- Mobile menu button -->
                <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 rounded-md text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        <!-- Mobile menu -->
        <div x-show="mobileOpen" class="md:hidden border-t border-gray-100 bg-white">
            <div class="px-4 py-3 space-y-3">
                <a href="{{ route('home') }}" class="block text-gray-700 font-medium py-1">Beranda</a>
                <a href="{{ route('home') }}#apartments" class="block text-gray-700 font-medium py-1">Apartemen</a>
                @auth
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="block text-blue-600 font-medium py-1">Menu Admin ({{ auth()->user()->display_name }})</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-600 font-medium py-1">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block text-gray-900 font-semibold py-1">Login Admin</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-green-600 hover:text-green-800 ml-4">✕</button>
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center justify-between">
                <span>{{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800 ml-4">✕</button>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="bg-blue-500 text-white font-bold text-lg px-2 py-1 rounded">SA</div>
                        <span class="text-white text-lg font-bold">SewApart</span>
                    </div>
                    <p class="text-sm text-gray-400 leading-relaxed max-w-sm">
                        {{ $contactSetting->description ?? 'Platform sewa apartemen terpercaya di Indonesia. Temukan hunian impian Anda.' }}
                    </p>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-3">Navigasi</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a></li>
                        <li><a href="{{ route('home') }}#apartments" class="hover:text-white transition-colors">Daftar Apartemen</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-3">Kontak</h4>
                    <ul class="space-y-2 text-sm">
                        <li class="flex items-center gap-2">
                            <span>📧</span>
                            <a href="mailto:{{ $contactSetting->email ?? 'info@sewaapart.com' }}" class="hover:text-white transition-colors">
                                {{ $contactSetting->email ?? 'info@sewaapart.com' }}
                            </a>
                        </li>
                        <li class="flex items-center gap-2">
                            <span>📞</span>
                            <a href="tel:{{ $contactSetting->phone ?? '(021) 1234-5678' }}" class="hover:text-white transition-colors">
                                {{ $contactSetting->phone ?? '(021) 1234-5678' }}
                            </a>
                        </li>
                        <li class="flex items-center gap-2">
                            <span>📍</span>
                            <span>{{ $contactSetting->address ?? 'Jakarta, Indonesia' }}</span>
                        </li>
                        @if(!empty($contactSetting->whatsapp))
                            <li class="flex items-center gap-2">
                                <span>💬</span>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contactSetting->whatsapp) }}" target="_blank" rel="noopener noreferrer" class="text-emerald-400 hover:text-emerald-300 transition-colors">
                                    {{ $contactSetting->whatsapp }}
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-6 text-sm text-center text-gray-500">
                &copy; {{ date('Y') }} SewApart. Hak cipta dilindungi.
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
