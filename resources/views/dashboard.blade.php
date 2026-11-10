<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Beauty AI Butler</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;1,500&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (CDN) & Lucide Icons -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Playfair Display"', 'serif'],
                    },
                    colors: {
                        rose: {
                            50: '#fff1f2',
                            100: '#ffe4e6',
                            200: '#fecdd3',
                            300: '#fda4af',
                            400: '#fb7185',
                            500: '#f43f5e',
                            600: '#e11d48',
                        },
                        blush: {
                            base: '#FDF8F7',
                            soft: '#FAF0ED',
                            accent: '#F3E0DB',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-blush-base text-gray-800 antialiased font-sans selection:bg-rose-200 selection:text-rose-900 min-h-screen flex flex-col justify-between">

    <!-- Navbar Atas -->
    <header class="bg-white/80 backdrop-blur-md border-b border-rose-100 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-rose-500 to-rose-300 flex items-center justify-center text-white shadow-md shadow-rose-200 group-hover:scale-105 transition">
                    <i data-lucide="sparkles" class="w-5 h-5"></i>
                </div>
                <div>
                    <span class="text-xl font-extrabold tracking-tight text-gray-900">Beauty<span class="text-rose-500 font-serif italic font-normal">Butler</span></span>
                    <span class="block text-[10px] tracking-widest uppercase font-semibold text-rose-400">Omnidesk AI</span>
                </div>
            </a>

            <!-- Right Menu / User Profile & Logout -->
            <div class="flex items-center gap-4">
                <div class="hidden sm:flex items-center gap-3 pr-4 border-r border-rose-100">
                    <div class="w-9 h-9 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center font-bold text-sm">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="text-left">
                        <p class="text-xs font-bold text-gray-900">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] text-gray-500 font-medium">
                            Role: <span class="capitalize text-rose-500 font-semibold">{{ Auth::user()->role ?? 'User' }}</span>
                        </p>
                    </div>
                </div>

                <!-- Tombol Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl text-xs font-semibold text-gray-600 hover:text-rose-600 hover:bg-rose-50 border border-transparent hover:border-rose-100 transition flex items-center gap-1.5">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Content Container -->
    <main class="max-w-7xl mx-auto px-6 py-10 w-full flex-grow space-y-8">
        
        <!-- Welcome Hero Banner -->
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-rose-500 via-rose-400 to-rose-300 p-8 sm:p-10 text-white shadow-xl shadow-rose-200/60">
            <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
            <div class="relative z-10 max-w-2xl space-y-3">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/20 backdrop-blur-md text-white text-xs font-semibold tracking-wide">
                    <i data-lucide="sparkle" class="w-3.5 h-3.5"></i>
                    Konsultan & Helpdesk Butler Aktif
                </div>
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                    Halo, {{ Auth::user()->name }}! ✨
                </h1>
                <p class="text-sm text-rose-50 leading-relaxed font-normal">
                    Selamat datang di ruang kendali personalmu. Pantau pesanan aktif, kelola tiket bantuan keluhan, dan konsultasikan rutinitas skincare terbebas dari bahan alergen langsung bersama asisten AI.
                </p>
                <div class="pt-2 flex flex-wrap gap-3">
                    <a href="{{ route('beauty.chat.view') }}" class="px-6 py-3 rounded-2xl bg-white text-rose-600 font-bold text-xs shadow-md hover:bg-rose-50 transition flex items-center gap-2">
                        <i data-lucide="message-square" class="w-4 h-4"></i>
                        <span>Mulai Chat Butler</span>
                    </a>
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('beauty.admin') }}" class="px-6 py-3 rounded-2xl bg-rose-600 text-white font-bold text-xs border border-rose-300/40 hover:bg-rose-700 transition flex items-center gap-2 shadow-sm">
                            <i data-lucide="shield" class="w-4 h-4"></i>
                            <span>Buka Admin Helpdesk</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Status Metrics Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Profil Kulit Card -->
            <div class="bg-white/80 backdrop-blur-xl border border-rose-100 rounded-3xl p-6 shadow-sm hover:shadow-md transition space-y-4">
                <div class="flex items-center justify-between">
                    <div class="w-11 h-11 rounded-2xl bg-rose-50 border border-rose-100 flex items-center justify-center text-rose-500">
                        <i data-lucide="heart" class="w-5 h-5"></i>
                    </div>
                    <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-rose-50 text-rose-600 border border-rose-100">
                        Profil AI
                    </span>
                </div>
                <div>
                    <h3 class="text-base font-bold text-gray-900">Kondisi & Barrier Kulit</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Tipe: <span class="font-semibold text-gray-700">Sensitif & Kemerahan</span></p>
                </div>
                <div class="pt-2 border-t border-rose-50 text-xs text-gray-600 space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-400">Proteksi Alergi:</span>
                        <span class="font-semibold text-rose-500">Bebas Fragrance</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-400">Target Skincare:</span>
                        <span class="font-medium text-gray-700">Skin Barrier Repair</span>
                    </div>
                </div>
            </div>

            <!-- Pesanan Aktif Card -->
            <div class="bg-white/80 backdrop-blur-xl border border-rose-100 rounded-3xl p-6 shadow-sm hover:shadow-md transition space-y-4">
                <div class="flex items-center justify-between">
                    <div class="w-11 h-11 rounded-2xl bg-rose-50 border border-rose-100 flex items-center justify-center text-rose-500">
                        <i data-lucide="package" class="w-5 h-5"></i>
                    </div>
                    <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-100">
                        Live Tracking
                    </span>
                </div>
                <div>
                    <h3 class="text-base font-bold text-gray-900">Status Pesanan Terkini</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Pelacakan otomatis via chat butler</p>
                </div>
                <div class="pt-2 border-t border-rose-50 text-xs text-gray-600 space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-400">No. Order:</span>
                        <span class="font-mono text-gray-800 font-medium">#ORD-20261109-01</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-400">Produk:</span>
                        <span class="font-medium text-gray-700">Skintific 5X Ceramide</span>
                    </div>
                </div>
            </div>

            <!-- Tiket Bantuan Card -->
            <div class="bg-white/80 backdrop-blur-xl border border-rose-100 rounded-3xl p-6 shadow-sm hover:shadow-md transition space-y-4">
                <div class="flex items-center justify-between">
                    <div class="w-11 h-11 rounded-2xl bg-rose-50 border border-rose-100 flex items-center justify-center text-rose-500">
                        <i data-lucide="headphones" class="w-5 h-5"></i>
                    </div>
                    <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-amber-50 text-amber-600 border border-amber-100">
                        Support CS
                    </span>
                </div>
                <div>
                    <h3 class="text-base font-bold text-gray-900">Tiket Keluhan Helpdesk</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Penanganan kendala barang & pengiriman</p>
                </div>
                <div class="pt-2 border-t border-rose-50 text-xs text-gray-600 space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-400">Tiket Terbuka:</span>
                        <span class="font-mono text-gray-800 font-medium">#TCK-20261109-6C88</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-400">Prioritas:</span>
                        <span class="font-semibold text-rose-500">Tinggi (High)</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Access Banner Card -->
        <div class="bg-white/90 border border-rose-100 rounded-3xl p-6 sm:p-8 flex flex-col md:flex-row items-center justify-between gap-6 shadow-sm">
            <div class="space-y-1 text-center md:text-left">
                <h4 class="text-base font-bold text-gray-900">Ada kendala paket atau mau cek rekomendasi produk baru?</h4>
                <p class="text-xs text-gray-500">Ketik pesan kapan pun. Asisten AI Butler siap melayani konsultasi maupun pembatalan pesanan 24 jam.</p>
            </div>
            <a href="{{ route('beauty.chat.view') }}" class="w-full md:w-auto px-7 py-3 rounded-2xl bg-rose-500 hover:bg-rose-600 text-white font-semibold text-xs shadow-md shadow-rose-200 transition flex items-center justify-center gap-2">
                <span>Buka Percakapan</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

    </main>

    <!-- Footer -->
    <footer class="py-6 text-center text-xs text-gray-400 border-t border-rose-100/60 bg-white/40">
        &copy; {{ date('Y') }} Beauty AI Butler. Built with Laravel 11 & Gemini AI.
    </footer>

    <!-- Inisialisasi Ikon Lucide -->
    <script>
        lucide.createIcons();
    </script>
</body>
</html>