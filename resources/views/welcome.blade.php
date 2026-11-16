<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beauty AI Butler — Konsultan Skincare Cerdas & Omnidesk</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#FFFDFD] text-slate-800 antialiased selection:bg-rose-200 selection:text-rose-900">

    <!-- Dekorasi Latar Belakang Halus -->
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-32 w-[500px] h-[500px] rounded-full bg-rose-200/40 blur-3xl"></div>
        <div class="absolute top-1/3 -left-32 w-[420px] h-[420px] rounded-full bg-amber-100/50 blur-3xl"></div>
    </div>

    <!-- Navbar Glassmorphism -->
    <header class="sticky top-0 z-50 bg-white/75 backdrop-blur-xl border-b border-rose-100/80">
        <div class="max-w-7xl mx-auto px-6 h-18 py-4 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-rose-600 to-pink-500 text-white flex items-center justify-center font-bold shadow-md shadow-rose-200">
                    ✨
                </div>
                <div>
                    <span class="font-extrabold text-lg tracking-tight text-slate-900">Beauty AI</span>
                    <span class="font-bold text-lg text-rose-600">Butler</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
            </nav>

            <div class="flex items-center gap-3 text-sm">
                @auth
                    <a href="{{ url('/dashboard') }}" class="bg-slate-900 hover:bg-slate-800 text-white font-semibold px-5 py-2.5 rounded-xl shadow-sm transition">
                        Buka Dashboard →
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-slate-700 hover:text-rose-600 font-semibold px-3 py-2 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="bg-gradient-to-r from-rose-600 to-pink-600 hover:from-rose-700 hover:to-pink-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow-md shadow-rose-200 transition">
                        Mulai Gratis
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero Section 2 Kolom -->
    <section class="max-w-7xl mx-auto px-6 pt-12 pb-20 lg:pt-20 lg:pb-28">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <!-- Kolom Kiri: Copywriting & CTA -->
            <div class="lg:col-span-6 space-y-6">
                <div class="inline-flex items-center gap-2 bg-rose-50 border border-rose-200/80 text-rose-700 text-xs font-bold px-3.5 py-1.5 rounded-full">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Ditenagai Local LLM Ollama & MySQL RAG</span>
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-[54px] font-extrabold text-slate-900 leading-[1.12] tracking-tight">
                    Konsultan Skincare Personal & <span class="text-transparent bg-clip-text bg-gradient-to-r from-rose-600 to-amber-500">Smart Helpdesk</span>
                </h1>

                <p class="text-slate-600 text-base sm:text-lg leading-relaxed max-w-xl">
                    Analisis tipe kulit otomatis, penyaringan 50+ produk sesuai budget dan alergi bahan aktif, hingga pelacakan pesanan e-commerce dalam satu asisten cerdas tanpa batas kuota.
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="bg-rose-600 hover:bg-rose-700 text-white font-bold px-7 py-4 rounded-2xl shadow-lg shadow-rose-200 transition flex items-center gap-2">
                            <span>Masuk ke Dashboard</span>
                            <span>→</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="bg-rose-600 hover:bg-rose-700 text-white font-bold px-7 py-4 rounded-2xl shadow-lg shadow-rose-200 transition flex items-center gap-2">
                            <span>Mulai Konsultasi AI</span>
                            <span>→</span>
                        </a>
                        <a href="{{ route('register') }}" class="bg-white hover:bg-rose-50 text-slate-800 border border-slate-200 font-bold px-7 py-4 rounded-2xl transition">
                            Buat Akun Baru
                        </a>
                    @endauth
                </div>

                <!-- Statistik Singkat -->
                <div class="grid grid-cols-3 gap-4 pt-6 border-t border-slate-200/70 max-w-lg">
                    <div>
                        <p class="text-2xl font-extrabold text-slate-900">50+</p>
                        <p class="text-xs text-slate-500 font-medium">Produk Terkurasi</p>
                    </div>
                    <div>
                        <p class="text-2xl font-extrabold text-rose-600">100%</p>
                        <p class="text-xs text-slate-500 font-medium">Filter Alergi & Budget</p>
                    </div>
                    <div>
                        <p class="text-2xl font-extrabold text-slate-900">0 Limit</p>
                        <p class="text-xs text-slate-500 font-medium">Local Ollama AI</p>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Mockup Interaktif Chat Preview -->
            <div class="lg:col-span-6">
                <div class="bg-white/90 backdrop-blur-xl rounded-3xl border border-rose-100 shadow-2xl shadow-rose-200/40 p-5 sm:p-6 space-y-4">
                    <!-- Top Bar Mockup -->
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center font-bold text-lg">
                                🧴
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-900">Beauty AI Butler</p>
                                <p class="text-xs text-emerald-600 font-semibold">● Online • Profil Kulit Aktif</p>
                            </div>
                        </div>
                        <span class="text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200 px-2.5 py-1 rounded-full">
                            Kulit: Kombinasi
                        </span>
                    </div>

                    <!-- Bubble Chat Simulasi -->
                    <div class="space-y-3 text-xs sm:text-sm">
                        <div class="flex justify-end">
                            <div class="bg-rose-600 text-white rounded-2xl rounded-tr-none px-4 py-3 max-w-xs shadow-sm">
                                Kulitku kombinasi dan alergi fragrance, cariin moisturizer di bawah 120 ribu dong.
                            </div>
                        </div>

                        <div class="flex justify-start">
                            <div class="bg-slate-50 border border-slate-200/80 text-slate-700 rounded-2xl rounded-tl-none px-4 py-3.5 max-w-md space-y-2">
                                <p class="font-bold text-rose-600 text-xs">✓ Profil Kulit & Alergi Disimpan Otomatis</p>
                                <p class="leading-relaxed">
                                    Berikut moisturizer bebas fragrance yang cocok untuk kulit kombinasi di bawah Rp 120.000:
                                </p>
                                <div class="bg-white p-3 rounded-xl border border-rose-100 space-y-1">
                                    <p class="font-bold text-slate-900">1. Skintific 5X Ceramide Barrier Gel</p>
                                    <p class="text-xs text-slate-500">Kandungan: Ceramide, Hyaluronic Acid • <span class="text-rose-600 font-bold">Rp 115.000</span></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Mockup -->
                    <div class="pt-2 flex items-center gap-2">
                        <div class="flex-1 bg-slate-100 text-slate-400 text-xs px-4 py-3 rounded-xl">
                            Ketik keluhan kulit, bahan aktif, atau nomor resi...
                        </div>
                        <a href="{{ route('login') }}" class="bg-slate-900 text-white text-xs font-bold px-4 py-3 rounded-xl hover:bg-rose-600 transition">
                            Coba →
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Section Fitur Bento Grid -->
    <section id="fitur" class="max-w-7xl mx-auto px-6 py-16">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h2 class="text-3xl font-extrabold text-slate-900">Satu Asisten untuk Konsultasi & Layanan Pelanggan</h2>
            <p class="text-slate-500 text-sm mt-2">Dirancang khusus untuk menjawab kebutuhan konsultasi kecantikan sekaligus menangani tiket bantuan e-commerce secara otomatis.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-7 rounded-3xl border border-rose-100 shadow-sm hover:shadow-md transition space-y-3">
                <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center text-xl">🧬</div>
                <h3 class="text-lg font-bold text-slate-900">Deteksi Profil Kulit Otomatis</h3>
                <p class="text-sm text-slate-600 leading-relaxed">Sistem mengenali tipe kulit, keluhan jerawat/kusam, dan alergi bahan secara alami dari obrolan lalu menyimpannya ke profil akun.</p>
            </div>

            <div class="bg-white p-7 rounded-3xl border border-amber-100 shadow-sm hover:shadow-md transition space-y-3">
                <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl">🧪</div>
                <h3 class="text-lg font-bold text-slate-900">Kamus Bahan Aktif & Layering</h3>
                <p class="text-sm text-slate-600 leading-relaxed">Cek fungsi Niacinamide, Retinol, AHA/BHA, hingga kombinasi bahan yang boleh dan dilarang dipakai bersamaan.</p>
            </div>

            <div class="bg-white p-7 rounded-3xl border border-emerald-100 shadow-sm hover:shadow-md transition space-y-3">
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl">📦</div>
                <h3 class="text-lg font-bold text-slate-900">Pelacakan Pesanan & Omnidesk</h3>
                <p class="text-sm text-slate-600 leading-relaxed">Cek nomor resi real-time, pembatalan pesanan otomatis, serta eskalasi tiket komplain langsung ke Dashboard Admin CS.</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <<!-- Footer -->
    <footer class="border-t border-rose-100 bg-white py-8 px-6 mt-12">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
            <div class="space-y-1 text-center sm:text-left">
                <p class="font-bold text-slate-800">✨ Beauty AI Butler — Sistem Konsultasi Skincare & Smart Helpdesk</p>
                <p>Dikembangkan oleh <span class="font-bold text-rose-600">Melda Eliyana</span>Ilmu Komputer</p>
            </div>
            <div class="text-center sm:text-right">
                <span class="inline-block bg-rose-50 text-rose-700 border border-rose-200/70 font-semibold px-3 py-1 rounded-full">
                    Laravel 11 • MySQL RAG • Ollama Local LLM
                </span>
            </div>
        </div>
    </footer>
</body>
</html>