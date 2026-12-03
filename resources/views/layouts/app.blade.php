<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'CargoTrace') }} - Platform Visibilitas & Pelacakan Kargo Maritim Indonesia</title>

    <!-- Google Fonts: Plus Jakarta Sans (Modern & Clean) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (CDN dengan kustomisasi warna maritim) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace'],
                    },
                    colors: {
                        maritime: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            500: '#0284c7',
                            600: '#0369a1',
                            700: '#075985',
                            800: '#0c4a6e',
                            900: '#0b192c',
                            950: '#060d17',
                        }
                    }
                }
            }
        }
    </script>

    <!-- FontAwesome 6 Pro-style icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Leaflet.js Peta Interaktif -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Chart.js untuk Grafik Interaktif -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        .leaflet-container { z-index: 10 !important; }
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        .ocean-gradient {
            background: linear-gradient(135deg, #0b192c 0%, #1e3e62 50%, #000000 100%);
        }
    </style>
</head>
<body class="h-full flex flex-col text-slate-800 antialiased font-sans bg-slate-50 overflow-x-hidden">

    <!-- Navigasi Bar Atas (Header) -->
    <header class="ocean-gradient border-b border-slate-800 text-white sticky top-0 z-40 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-2 h-16">
                
                <!-- Logo & Brand -->
                <div class="flex items-center min-w-0">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2.5 sm:space-x-3 group min-w-0">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 shrink-0 rounded-xl bg-gradient-to-tr from-sky-600 to-cyan-400 flex items-center justify-center text-white shadow-md shadow-sky-500/30 group-hover:scale-105 transition">
                            <i class="fa-solid fa-ship text-base sm:text-lg"></i>
                        </div>
                        <div class="min-w-0">
                            <span class="text-lg sm:text-xl font-extrabold tracking-tight text-white flex items-center whitespace-nowrap">
                                Cargo<span class="text-cyan-400">Trace</span>
                                <span class="ml-1.5 sm:ml-2 text-[9px] sm:text-[10px] font-bold px-1.5 py-0.5 rounded bg-sky-950 text-cyan-300 border border-cyan-800">ID</span>
                            </span>
                            <span class="hidden sm:block text-[10px] uppercase tracking-wider text-slate-300 font-semibold whitespace-nowrap">UAS WEB PROGRAMMING 2</span>
                        </div>
                    </a>
                </div>

                <!-- Menu Navigasi Utama (Bahasa Indonesia) -->
                <nav class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('home') ? 'bg-white/10 text-cyan-400 border border-white/10' : 'text-slate-300 hover:bg-white/5 hover:text-white' }} transition">
                        <i class="fa-solid fa-magnifying-glass mr-1.5 text-xs"></i> Lacak Kargo
                    </a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('dashboard') ? 'bg-white/10 text-cyan-400 border border-white/10' : 'text-slate-300 hover:bg-white/5 hover:text-white' }} transition">
                            <i class="fa-solid fa-chart-pie mr-1.5 text-xs"></i> Dasbor
                        </a>
                        <a href="{{ route('shipments.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('shipments.*') ? 'bg-white/10 text-cyan-400 border border-white/10' : 'text-slate-300 hover:bg-white/5 hover:text-white' }} transition">
                            <i class="fa-solid fa-boxes-stacked mr-1.5 text-xs"></i> Daftar Kargo
                        </a>
                        <a href="{{ route('exceptions.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('exceptions.*') ? 'bg-white/10 text-cyan-400 border border-white/10' : 'text-slate-300 hover:bg-white/5 hover:text-white' }} transition">
                            <i class="fa-solid fa-triangle-exclamation mr-1.5 text-xs"></i> Gangguan (Exceptions)
                        </a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('carriers.index') }}" class="px-3 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('carriers.*') ? 'bg-white/10 text-cyan-400 border border-white/10' : 'text-slate-300 hover:bg-white/5 hover:text-white' }} transition">
                                <i class="fa-solid fa-anchor mr-1 text-xs"></i> Pelayaran
                            </a>
                            <a href="{{ route('locations.index') }}" class="px-3 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('locations.*') ? 'bg-white/10 text-cyan-400 border border-white/10' : 'text-slate-300 hover:bg-white/5 hover:text-white' }} transition">
                                <i class="fa-solid fa-location-dot mr-1 text-xs"></i> Pelabuhan
                            </a>
                            <a href="{{ route('users.index') }}" class="px-3 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('users.*') ? 'bg-white/10 text-cyan-400 border border-white/10' : 'text-slate-300 hover:bg-white/5 hover:text-white' }} transition">
                                <i class="fa-solid fa-users mr-1 text-xs"></i> Pengguna
                            </a>
                            <a href="{{ route('audit-logs.index') }}" class="px-3 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('audit-logs.*') ? 'bg-white/10 text-cyan-400 border border-white/10' : 'text-slate-300 hover:bg-white/5 hover:text-white' }} transition">
                                <i class="fa-solid fa-shield-halved mr-1 text-xs"></i> Log Audit
                            </a>
                        @endif
                    @endauth
                </nav>

                <!-- Sisi Kanan: Notifikasi & Profil Akun -->
                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    @auth
                        @php
                            $unreadCount = auth()->user()->unreadNotifications()->count();
                        @endphp
                        <a href="{{ route('notifications.index') }}" class="relative p-2 text-slate-300 hover:text-white hover:bg-white/10 rounded-xl transition" title="Pemberitahuan">
                            <i class="fa-regular fa-bell text-lg"></i>
                            @if($unreadCount > 0)
                                <span class="absolute top-1 right-1 flex h-4 w-4 items-center justify-center rounded-full bg-rose-500 text-[10px] font-bold text-white shadow-md animate-pulse">
                                    {{ $unreadCount }}
                                </span>
                            @endif
                        </a>

                        <div class="flex items-center gap-2 sm:space-x-3 pl-2 sm:pl-3 border-l border-slate-700">
                            <div class="text-right hidden sm:block">
                                <div class="text-xs font-bold text-white leading-tight">{{ auth()->user()->name }}</div>
                                <div class="mt-0.5">
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wider
                                        {{ auth()->user()->isAdmin() ? 'bg-purple-900/80 text-purple-200 border border-purple-600' : (auth()->user()->isOperator() ? 'bg-amber-900/80 text-amber-200 border border-amber-600' : 'bg-cyan-950/80 text-cyan-200 border border-cyan-700') }}">
                                        {{ auth()->user()->isAdmin() ? 'Administrator' : (auth()->user()->isOperator() ? 'Operator Pelabuhan' : 'Pelanggan Klien') }}
                                    </span>
                                </div>
                            </div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="p-2 text-slate-400 hover:text-rose-400 hover:bg-white/10 rounded-xl transition" title="Keluar / Logout">
                                    <i class="fa-solid fa-power-off"></i>
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="px-3 py-1.5 sm:px-4 sm:py-2 text-xs font-bold text-slate-200 bg-white/10 hover:bg-white/20 rounded-xl border border-white/10 transition whitespace-nowrap">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="hidden sm:inline-flex px-4 py-2 text-xs font-bold text-white bg-gradient-to-r from-sky-500 to-cyan-500 hover:from-sky-400 hover:to-cyan-400 rounded-xl shadow-md shadow-sky-500/25 transition whitespace-nowrap">
                            Daftar Klien
                        </a>
                    @endauth
                    <button type="button" onclick="document.getElementById('mobile-nav').classList.toggle('hidden')" class="md:hidden p-2 text-slate-300 hover:text-white hover:bg-white/10 rounded-xl transition shrink-0" aria-label="Buka Menu">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>
                </div>
            </div>

            <!-- Menu Navigasi Mobile Responsif -->
            <div id="mobile-nav" class="hidden md:hidden pb-4 pt-2 border-t border-slate-800/80 space-y-1">
                <a href="{{ route('home') }}" class="block px-3.5 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('home') ? 'bg-white/10 text-cyan-400' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-magnifying-glass mr-2"></i> Lacak Kargo
                </a>
                @auth
                    <a href="{{ route('dashboard') }}" class="block px-3.5 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('dashboard') ? 'bg-white/10 text-cyan-400' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <i class="fa-solid fa-chart-pie mr-2"></i> Dasbor
                    </a>
                    <a href="{{ route('shipments.index') }}" class="block px-3.5 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('shipments.*') ? 'bg-white/10 text-cyan-400' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <i class="fa-solid fa-boxes-stacked mr-2"></i> Daftar Kargo
                    </a>
                    <a href="{{ route('exceptions.index') }}" class="block px-3.5 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('exceptions.*') ? 'bg-white/10 text-cyan-400' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <i class="fa-solid fa-triangle-exclamation mr-2"></i> Gangguan (Exceptions)
                    </a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('carriers.index') }}" class="block px-3.5 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('carriers.*') ? 'bg-white/10 text-cyan-400' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                            <i class="fa-solid fa-anchor mr-2"></i> Pelayaran
                        </a>
                        <a href="{{ route('locations.index') }}" class="block px-3.5 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('locations.*') ? 'bg-white/10 text-cyan-400' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                            <i class="fa-solid fa-location-dot mr-2"></i> Pelabuhan
                        </a>
                        <a href="{{ route('users.index') }}" class="block px-3.5 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('users.*') ? 'bg-white/10 text-cyan-400' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                            <i class="fa-solid fa-users mr-2"></i> Pengguna
                        </a>
                        <a href="{{ route('audit-logs.index') }}" class="block px-3.5 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('audit-logs.*') ? 'bg-white/10 text-cyan-400' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                            <i class="fa-solid fa-shield-halved mr-2"></i> Log Audit
                        </a>
                    @endif
                @else
                    <div class="grid grid-cols-2 gap-2 pt-2">
                        <a href="{{ route('login') }}" class="text-center px-3 py-2 text-xs font-bold text-slate-200 bg-white/10 hover:bg-white/20 rounded-xl border border-white/10 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="text-center px-3 py-2 text-xs font-bold text-white bg-gradient-to-r from-sky-500 to-cyan-500 rounded-xl shadow-md transition">
                            Daftar Klien
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <!-- Global Alert / Notifikasi Flash -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if(session('success'))
            <div class="rounded-2xl bg-emerald-50/90 backdrop-blur p-4 border border-emerald-200 text-emerald-900 flex items-center justify-between mb-4 shadow-sm">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-circle-check text-base"></i>
                    </div>
                    <div>
                        <div class="text-xs font-bold uppercase tracking-wider text-emerald-800">Berhasil</div>
                        <div class="text-xs font-medium">{{ session('success') }}</div>
                    </div>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 p-1">
                    <i class="fa-solid fa-times"></i>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="rounded-2xl bg-rose-50/90 backdrop-blur p-4 border border-rose-200 text-rose-900 flex items-center justify-between mb-4 shadow-sm">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-triangle-exclamation text-base"></i>
                    </div>
                    <div>
                        <div class="text-xs font-bold uppercase tracking-wider text-rose-800">Peringatan / Error</div>
                        <div class="text-xs font-medium">{{ session('error') }}</div>
                    </div>
                </div>
                <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700 p-1">
                    <i class="fa-solid fa-times"></i>
                </button>
            </div>
        @endif

        @if(session('info'))
            <div class="rounded-2xl bg-sky-50/90 backdrop-blur p-4 border border-sky-200 text-sky-900 flex items-center justify-between mb-4 shadow-sm">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-circle-info text-base"></i>
                    </div>
                    <div class="text-xs font-medium">{{ session('info') }}</div>
                </div>
                <button onclick="this.parentElement.remove()" class="text-sky-500 hover:text-sky-700 p-1">
                    <i class="fa-solid fa-times"></i>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div class="rounded-2xl bg-rose-50/90 backdrop-blur p-4 border border-rose-200 text-rose-900 mb-4 shadow-sm">
                <div class="flex items-center space-x-2 font-bold text-xs uppercase tracking-wider text-rose-800 mb-1">
                    <i class="fa-solid fa-circle-exclamation text-rose-500"></i>
                    <span>Terdapat Kesalahan Pengisian Formulir:</span>
                </div>
                <ul class="list-disc list-inside text-xs space-y-0.5 text-rose-700 pl-4">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- Konten Utama -->
    <main class="flex-1 pb-16">
        @yield('content')
    </main>

    <!-- Footer Indonesia -->
    <footer class="bg-slate-900 border-t border-slate-800 py-8 text-slate-400 text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-lg bg-sky-600 flex items-center justify-center text-white font-bold">
                        CT
                    </div>
                    <div>
                        <span class="font-bold text-white text-sm">CargoTrace Indonesia</span>
                        <p class="text-[11px] text-slate-400">Sistem Pemantauan & Visibilitas Logistik Maritim Terpadu</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-[11px]">
                    <span class="flex items-center space-x-1.5">
                        <i class="fa-solid fa-cloud text-cyan-400"></i>
                        <span>Telemetri Cuaca BMKG Indonesia</span>
                    </span>
                    <span class="flex items-center space-x-1.5">
                        <i class="fa-solid fa-map text-emerald-400"></i>
                        <span>Peta Interaktif Leaflet.js & OpenStreetMap</span>
                    </span>
                    <span class="flex items-center space-x-1.5">
                        <i class="fa-solid fa-code text-indigo-400"></i>
                        <span>REST API Laravel Sanctum</span>
                    </span>
                </div>
            </div>

            <div class="mt-6 pt-6 border-t border-slate-800/80 flex flex-col sm:flex-row items-center justify-between text-[11px] text-slate-500 gap-2">
                <div>
                    UAS Pemrograman Web 2 • Mahasiswa: <strong>KHADAVI ADIYAKSA</strong> • Framework Laravel 12 (PHP v{{ PHP_VERSION }})
                </div>
                <div>
                    Endpoint Real-time: <code class="font-mono bg-slate-800 px-1.5 py-0.5 rounded text-cyan-300">GET /api/lacak/{resi}</code>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
