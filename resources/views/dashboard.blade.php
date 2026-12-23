<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Beauty AI Butler</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FFF8F9; }
    </style>
</head>
<body class="text-slate-800 min-h-screen flex flex-col md:flex-row">

    <!-- Sidebar Kiri -->
    <aside class="w-full md:w-64 bg-white/90 backdrop-blur-md border-b md:border-b-0 md:border-r border-rose-100 p-5 flex flex-col justify-between shrink-0">
        <div class="space-y-6">
            <!-- Brand (mengarah ke Dashboard karena user sudah login) -->
            <a href="{{ url('/dashboard') }}" class="flex items-center gap-2.5 px-2">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-rose-600 to-pink-500 text-white flex items-center justify-center font-bold shadow-sm">
                    ✨
                </div>
                <div>
                    <span class="font-extrabold text-base text-slate-900">Beauty AI</span>
                    <span class="font-bold text-base text-rose-600">Butler</span>
                </div>
            </a>

            <!-- Menu Navigasi Khusus Pengguna Login -->
            <nav class="space-y-1.5 text-sm font-medium">
                <a href="{{ url('/dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-rose-50 text-rose-700 font-bold">
                    <span>📊</span>
                    <span>Dashboard Utama</span>
                </a>
                <a href="{{ url('/beauty-chat') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-rose-50/60 hover:text-rose-700 transition">
                    <span>💬</span>
                    <span>Konsultasi AI Chat</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-rose-50/60 hover:text-rose-700 transition">
                    <span>👤</span>
                    <span>Pengaturan Akun</span>
                </a>
                @if(auth()->user()->email === 'admin@beautybutler.test')
                    <a href="{{ url('/beauty-admin') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-slate-900 text-white font-semibold mt-4">
                        <span>🛡️</span>
                        <span>Dashboard Admin CS</span>
                    </a>
                @endif
            </nav>
        </div>

        <!-- Info Akun & Logout -->
        <div class="pt-6 border-t border-rose-100 mt-6 space-y-3">
            <div class="px-2">
                <p class="text-xs font-bold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                <p class="text-[11px] text-slate-500 truncate">{{ auth()->user()->email }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 transition">
                    <span>🚪</span>
                    <span>Keluar Akun</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten Utama -->
    <main class="flex-1 p-6 lg:p-10 max-w-6xl mx-auto w-full space-y-8">

        <!-- Hero Card Selamat Datang -->
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-rose-600 via-pink-600 to-amber-500 text-white p-7 lg:p-9 shadow-xl shadow-rose-200/50">
            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div class="space-y-2 max-w-xl">
                    <span class="inline-block bg-white/20 backdrop-blur-sm text-white text-[11px] font-bold px-3 py-1 rounded-full">
                        ✨ AI Skincare Consultant Aktif
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold">
                        Halo, {{ auth()->user()->name }}!
                    </h1>
                    <p class="text-sm text-rose-50 leading-relaxed">
                        Semua rekomendasi produk dan analisis bahan aktif disesuaikan otomatis dengan profil kulit serta riwayat percakapan kamu.
                    </p>
                </div>

                <a href="{{ url('/beauty-chat') }}" class="bg-white text-rose-600 hover:bg-rose-50 font-extrabold text-sm px-6 py-4 rounded-2xl shadow-lg transition text-center shrink-0">
                    💬 Mulai Konsultasi Sekarang →
                </a>
            </div>
        </div>

        <!-- 3 Kartu Profil Kulit -->
        <div>
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-extrabold text-slate-900">🧬 Profil Kulit Kamu</h2>
                <a href="{{ url('/beauty-chat') }}" class="text-xs font-bold text-rose-600 hover:underline">Perbarui lewat Chat →</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="bg-white rounded-2xl border border-rose-100/80 p-6 shadow-sm flex items-start gap-4">
                    <div class="w-11 h-11 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center text-xl shrink-0">💧</div>
                    <div>
                        <p class="text-xs font-semibold text-slate-400">Tipe Kulit</p>
                        <p class="text-lg font-extrabold text-slate-900 mt-0.5">
                            {{ ucfirst(auth()->user()->beautyProfile->skin_type ?? 'Belum diatur') }}
                        </p>
                        <p class="text-[11px] text-slate-500 mt-1">Acuan utama kecocokan tekstur produk</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-rose-100/80 p-6 shadow-sm flex items-start gap-4">
                    <div class="w-11 h-11 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl shrink-0">✨</div>
                    <div>
                        <p class="text-xs font-semibold text-slate-400">Keluhan Utama</p>
                        <p class="text-lg font-extrabold text-slate-900 mt-0.5">
                            {{ ucfirst(auth()->user()->beautyProfile->skin_concerns ?? 'Perawatan harian') }}
                        </p>
                        <p class="text-[11px] text-slate-500 mt-1">Target bahan aktif yang diprioritaskan</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-rose-100/80 p-6 shadow-sm flex items-start gap-4">
                    <div class="w-11 h-11 rounded-2xl bg-purple-100 text-purple-600 flex items-center justify-center text-xl shrink-0">🛡️</div>
                    <div>
                        <p class="text-xs font-semibold text-slate-400">Alergi / Dihindari</p>
                        <p class="text-lg font-extrabold text-slate-900 mt-0.5">
                            {{ ucfirst(auth()->user()->beautyProfile->allergies ?? 'Tidak ada') }}
                        </p>
                        <p class="text-[11px] text-slate-500 mt-1">Otomatis difilter dari rekomendasi AI</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Aksi Cepat & Riwayat Pesanan Terbaru -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Kartu Topik Konsultasi Cepat -->
            <div class="bg-white rounded-2xl border border-rose-100/80 p-6 shadow-sm space-y-4">
                <h3 class="text-base font-extrabold text-slate-900">⚡ Akses Cepat Konsultasi AI</h3>
                <p class="text-xs text-slate-500">Pilih topik di bawah ini untuk langsung masuk ke ruang konsultasi:</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs font-semibold">
                    <a href="{{ url('/beauty-chat') }}" class="p-3.5 rounded-xl bg-rose-50/70 hover:bg-rose-100 text-rose-800 border border-rose-100 transition">
                        🔍 Analisis Tipe Kulit
                    </a>
                    <a href="{{ url('/beauty-chat') }}" class="p-3.5 rounded-xl bg-amber-50/70 hover:bg-amber-100 text-amber-800 border border-amber-100 transition">
                        💰 Rekomendasi Sesuai Budget
                    </a>
                    <a href="{{ url('/beauty-chat') }}" class="p-3.5 rounded-xl bg-purple-50/70 hover:bg-purple-100 text-purple-800 border border-purple-100 transition">
                        🧪 Cek Kecocokan Bahan Aktif
                    </a>
                    <a href="{{ url('/beauty-chat') }}" class="p-3.5 rounded-xl bg-emerald-50/70 hover:bg-emerald-100 text-emerald-800 border border-emerald-100 transition">
                        📦 Lacak Resi & Komplain
                    </a>
                </div>
            </div>

            <!-- Kartu Pesanan Terbaru -->
            <div class="bg-white rounded-2xl border border-rose-100/80 p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-extrabold text-slate-900">📦 Pesanan Terakhir Kamu</h3>
                    <a href="{{ url('/beauty-chat') }}" class="text-xs font-bold text-rose-600 hover:underline">Lacak di Chat →</a>
                </div>

                @php
                    $userOrders = \App\Models\Order::where('user_id', auth()->id())->latest()->take(2)->get();
                @endphp

                @if($userOrders->isEmpty())
                    <div class="bg-rose-50/50 rounded-xl p-4 text-xs text-slate-500">
                        Belum ada riwayat pesanan pada akun ini. Kamu bisa menanyakan katalog produk langsung ke Beauty AI Butler.
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($userOrders as $order)
                            <div class="p-3.5 rounded-xl border border-rose-100/70 bg-rose-50/30 flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-xs font-bold text-slate-900">#{{ $order->order_number }}</p>
                                    <p class="text-xs text-slate-600 mt-0.5">{{ $order->product_name }}</p>
                                </div>
                                <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-amber-100 text-amber-800">
                                    {{ $order->status }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

    </main>

</body>
</html>