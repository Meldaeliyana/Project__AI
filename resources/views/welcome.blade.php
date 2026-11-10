<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beauty AI Butler - Skincare & Omnidesk AI Assistant</title>
    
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
    <style>
        .hero-pattern {
            background-color: #FDF8F7;
            background-image: radial-gradient(#fb7185 0.5px, transparent 0.5px), radial-gradient(#fb7185 0.5px, #FDF8F7 0.5px);
            background-size: 20px 20px;
            background-position: 0 0, 10px 10px;
            background-opacity: 0.05;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(254, 205, 211, 0.4);
        }
    </style>
</head>
<body class="bg-blush-base text-gray-800 antialiased font-sans selection:bg-rose-200 selection:text-rose-900">

    <!-- Navbar Minimalis -->
    <header class="fixed top-0 inset-x-0 z-50 bg-white/70 backdrop-blur-md border-b border-rose-100">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-rose-500 to-rose-300 flex items-center justify-center text-white shadow-md shadow-rose-200">
                    <i data-lucide="sparkles" class="w-5 h-5"></i>
                </div>
                <div>
                    <span class="text-xl font-extrabold tracking-tight text-gray-900">Beauty<span class="text-rose-500 font-serif italic font-normal">Butler</span></span>
                    <span class="block text-[10px] tracking-widest uppercase font-semibold text-rose-400">Omnidesk AI</span>
                </div>
            </div>

            <nav class="flex items-center gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('beauty.chat.view') }}" class="px-5 py-2.5 rounded-full bg-rose-500 text-white font-medium text-sm hover:bg-rose-600 transition shadow-sm">
                            Buka Chat AI
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-full text-sm font-semibold text-gray-700 hover:text-rose-600 transition">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-full bg-rose-500 text-white font-medium text-sm hover:bg-rose-600 transition shadow-sm shadow-rose-200">
                                Daftar Akun
                            </a>
                        @endif
                    @endauth
                @endif
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <main class="pt-32 pb-20 relative overflow-hidden">
        <!-- Dekorasi Gradasi Lembut di Background -->
        <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[700px] h-[500px] bg-gradient-to-b from-rose-200/40 via-rose-100/20 to-transparent blur-3xl -z-10 rounded-full pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center min-h-[calc(80vh-5rem)]">
                
                <!-- Kolom Kiri: Copywriting & CTA -->
                <div class="lg:col-span-7 space-y-8 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-rose-100/70 border border-rose-200 text-rose-700 text-xs font-semibold tracking-wide shadow-sm">
                        <i data-lucide="shield-check" class="w-4 h-4 text-rose-500"></i>
                        Pencegahan Alergen & Konsultasi Barrier Kulit
                    </div>

                    <h1 class="text-4xl sm:text-6xl font-extrabold text-gray-900 tracking-tight leading-[1.15]">
                        Asisten Skincare Cerdas & <br>
                        <span class="font-serif italic font-normal text-rose-500 underline decoration-rose-200 underline-offset-8">Omnichannel Butler</span>
                    </h1>

                    <p class="text-lg text-gray-600 max-w-xl mx-auto lg:mx-0 leading-relaxed font-normal">
                        Rekomendasi perawatan kulit personal yang terbebas dari bahan pemicu alergi, terhubung langsung dengan pelacakan status pesanan real-time serta penanganan tiket bantuan instan.
                    </p>

                    <!-- Tombol Aksi -->
                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-2">
                        @auth
                            <a href="{{ route('beauty.chat.view') }}" class="w-full sm:w-auto px-8 py-4 rounded-2xl bg-rose-500 hover:bg-rose-600 text-white font-semibold text-base shadow-lg shadow-rose-200/60 transition flex items-center justify-center gap-2">
                                Masuk ke Chat Butler
                                <i data-lucide="arrow-right" class="w-5 h-5"></i>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="w-full sm:w-auto px-8 py-4 rounded-2xl bg-rose-500 hover:bg-rose-600 text-white font-semibold text-base shadow-lg shadow-rose-200/60 transition flex items-center justify-center gap-2">
                                Mulai Konsultasi Sekarang
                                <i data-lucide="sparkles" class="w-5 h-5"></i>
                            </a>
                            <a href="{{ route('register') }}" class="w-full sm:w-auto px-8 py-4 rounded-2xl bg-white border border-rose-200 text-gray-700 font-semibold text-base hover:bg-rose-50 transition flex items-center justify-center">
                                Buat Akun Baru
                            </a>
                        @endauth
                    </div>

                    <!-- Indikator Metrik Cepat -->
                    <div class="grid grid-cols-3 gap-6 pt-6 border-t border-rose-100/80 max-w-lg mx-auto lg:mx-0">
                        <div>
                            <p class="text-2xl font-bold text-gray-900">100%</p>
                            <p class="text-xs text-gray-500 font-medium">Bebas Alergen Pengguna</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-gray-900">&lt; 3 Detik</p>
                            <p class="text-xs text-gray-500 font-medium">Lacak Resi Otomatis</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-gray-900">24/7</p>
                            <p class="text-xs text-gray-500 font-medium">Sistem Tiket Bantuan</p>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Mockup Interaktif Chat Preview -->
                <div class="lg:col-span-5 relative">
                    <div class="glass-card rounded-3xl p-6 shadow-2xl shadow-rose-200/50 relative border border-white">
                        <!-- Header Mockup -->
                        <div class="flex items-center justify-between border-b border-rose-100 pb-4 mb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-rose-500 flex items-center justify-center text-white text-sm font-bold shadow-sm">
                                    <i data-lucide="bot" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-gray-900">Beauty AI Butler</h4>
                                    <div class="flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                        <span class="text-[11px] text-gray-500 font-medium">Aktif Melayani</span>
                                    </div>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-rose-50 text-rose-600 text-[10px] font-bold tracking-wide uppercase border border-rose-100">
                                Omnidesk
                            </span>
                        </div>

                        <!-- Percakapan Preview -->
                        <div class="space-y-4 text-xs leading-relaxed">
                            <!-- Pesan User -->
                            <div class="flex justify-end">
                                <div class="bg-rose-500 text-white rounded-2xl rounded-tr-sm px-4 py-3 max-w-[85%] shadow-sm">
                                    Cek status pesanan terbaru saya dong
                                </div>
                            </div>

                            <!-- Pesan Butler -->
                            <div class="flex justify-start">
                                <div class="bg-white border border-rose-100 text-gray-700 rounded-2xl rounded-tl-sm px-4 py-3 max-w-[90%] shadow-sm space-y-2">
                                    <p class="font-semibold text-gray-900">Halo Kak Melda Eliyana!</p>
                                    <p>Berikut rincian pesanan aktif kamu:</p>
                                    <div class="bg-rose-50/70 p-2.5 rounded-xl border border-rose-100 text-[11px] space-y-1">
                                        <div class="flex justify-between font-medium">
                                            <span class="text-gray-500">No. Order</span>
                                            <span class="text-gray-800">#ORD-20261109-01</span>
                                        </div>
                                        <div class="flex justify-between font-medium">
                                            <span class="text-gray-500">Produk</span>
                                            <span class="text-gray-800">Skintific 5X Ceramide</span>
                                        </div>
                                        <div class="flex justify-between font-medium">
                                            <span class="text-gray-500">Status</span>
                                            <span class="text-emerald-600 font-semibold">Diproses</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Pesan User Kedua -->
                            <div class="flex justify-end">
                                <div class="bg-rose-500 text-white rounded-2xl rounded-tr-sm px-4 py-3 max-w-[85%] shadow-sm">
                                    Rekomendasi pelembap barrier yang aman buat saya?
                                </div>
                            </div>

                            <!-- Pesan Butler Kedua -->
                            <div class="flex justify-start">
                                <div class="bg-white border border-rose-100 text-gray-700 rounded-2xl rounded-tl-sm px-4 py-3 max-w-[90%] shadow-sm">
                                    <p class="font-medium text-gray-900 mb-1">Rekomendasi Aman (Sensitif & Anti-Fragrance):</p>
                                    <ul class="list-disc list-inside text-gray-600 space-y-0.5">
                                        <li>Skintific 5X Ceramide Barrier Gel</li>
                                        <li>Somethinc Calm Down Skinpair Cream</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Input Mockup -->
                        <div class="mt-4 pt-3 border-t border-rose-100 flex items-center justify-between text-gray-400">
                            <span class="text-[11px] italic">Ketik pesan keluhan, status order, atau skincare...</span>
                            <div class="w-7 h-7 rounded-full bg-rose-500 text-white flex items-center justify-center">
                                <i data-lucide="send" class="w-3.5 h-3.5"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Elemen Dekoratif Mengambang -->
                    <div class="absolute -bottom-5 -left-5 bg-white p-3.5 rounded-2xl border border-rose-100 shadow-xl flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
                            <i data-lucide="check-circle" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-gray-900">Tiket Otomatis</p>
                            <p class="text-[10px] text-gray-500">Komplain tereskalasi ke CS</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- Feature Grid Section -->
    <section class="py-16 bg-white border-t border-rose-100">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h3 class="text-2xl font-bold text-gray-900">Fitur Utama Platform</h3>
                <p class="text-sm text-gray-500 mt-2">Didesain khusus untuk menggabungkan konsultasi kecantikan presisi dengan bantuan e-commerce omnichannel.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="p-6 rounded-2xl bg-blush-base border border-rose-100 hover:shadow-lg transition">
                    <div class="w-12 h-12 rounded-xl bg-rose-500 text-white flex items-center justify-center mb-4 shadow-sm shadow-rose-200">
                        <i data-lucide="heart-pulse" class="w-6 h-6"></i>
                    </div>
                    <h4 class="text-lg font-bold text-gray-900 mb-2">Konsultasi Terfilter Alergen</h4>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Profil kecantikan membaca kondisi kulit sensitif dan secara ketat menolak merekomendasikan produk berbahan alergen seperti pewangi (*fragrance*).
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="p-6 rounded-2xl bg-blush-base border border-rose-100 hover:shadow-lg transition">
                    <div class="w-12 h-12 rounded-xl bg-rose-500 text-white flex items-center justify-center mb-4 shadow-sm shadow-rose-200">
                        <i data-lucide="package-search" class="w-6 h-6"></i>
                    </div>
                    <h4 class="text-lg font-bold text-gray-900 mb-2">Omnidesk Order Tracker</h4>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Ketik pesan alami seperti "cek paket" atau "batalkan order", sistem langsung membaca dan memproses perubahan status pesanan di database.
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="p-6 rounded-2xl bg-blush-base border border-rose-100 hover:shadow-lg transition">
                    <div class="w-12 h-12 rounded-xl bg-rose-500 text-white flex items-center justify-center mb-4 shadow-sm shadow-rose-200">
                        <i data-lucide="headphones" class="w-6 h-6"></i>
                    </div>
                    <h4 class="text-lg font-bold text-gray-900 mb-2">Sistem Tiket Helpdesk</h4>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Keluhan barang rusak atau salah kirim langsung dibuatkan tiket resmi `#TCK-XXXX` untuk segera ditindaklanjuti oleh tim admin customer support.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-8 bg-blush-base text-center border-t border-rose-100">
        <p class="text-xs text-gray-400">&copy; {{ date('Y') }} Beauty AI Butler. Built with Laravel 11 & Gemini AI.</p>
        <p class="text-xs text-gray-400">&copy; Pengembang:Melda Eliyana.</p>
    </footer>

    <!-- Inisialisasi Ikon Lucide -->
    <script>
        lucide.createIcons();
    </script>
</body>
</html>