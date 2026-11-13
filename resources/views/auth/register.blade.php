<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — Beauty AI Butler</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-rose-50 via-white to-amber-50/60 flex items-center justify-center p-4 text-slate-800">

    <div class="w-full max-w-4xl bg-white rounded-3xl shadow-xl border border-rose-100 overflow-hidden grid grid-cols-1 md:grid-cols-5">
        
        <!-- Panel Kiri: Branding Beauty AI Butler -->
        <div class="md:col-span-2 bg-gradient-to-b from-rose-600 to-rose-500 text-white p-8 flex flex-col justify-between">
            <div>
                <div class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-medium mb-6">
                    <span>✨ Smart Skincare Assistant</span>
                </div>
                <h1 class="text-2xl font-bold leading-snug mb-3">
                    Beauty AI Butler
                </h1>
                <p class="text-rose-100 text-sm leading-relaxed">
                    Konsultasi tipe kulit otomatis, rekomendasi produk personal sesuai budget & alergi, hingga pelacakan pesanan dalam satu platform.
                </p>
            </div>

            <div class="space-y-3 text-xs text-rose-100 mt-8">
                <div class="flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-white/20 flex items-center justify-center text-white font-bold">✓</span>
                    <span>50+ Katalog Produk Skincare Terkurasi</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-white/20 flex items-center justify-center text-white font-bold">✓</span>
                    <span>Profil Kulit Tersimpan Otomatis</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-white/20 flex items-center justify-center text-white font-bold">✓</span>
                    <span>Cek Kecocokan Bahan Aktif & Resi</span>
                </div>
            </div>
        </div>

        <!-- Panel Kanan: Form Pendaftaran -->
        <div class="md:col-span-3 p-8 md:p-10">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-slate-800">Buat Akun Baru</h2>
                <p class="text-sm text-slate-500 mt-1">Mulai perjalanan perawatan kulit yang lebih terarah.</p>
            </div>

            <!-- Tampilkan Error Validasi jika ada -->
            @if ($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <!-- Nama Lengkap -->
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        placeholder="Contoh: Melda Eliyana"
                        class="w-full border border-slate-300 focus:border-rose-500 focus:ring-2 focus:ring-rose-200 rounded-xl px-4 py-2.5 text-sm outline-none transition"
                    >
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        placeholder="nama@email.com"
                        class="w-full border border-slate-300 focus:border-rose-500 focus:ring-2 focus:ring-rose-200 rounded-xl px-4 py-2.5 text-sm outline-none transition"
                    >
                </div>

                <!-- Password & Konfirmasi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            placeholder="Minimal 8 karakter"
                            class="w-full border border-slate-300 focus:border-rose-500 focus:ring-2 focus:ring-rose-200 rounded-xl px-4 py-2.5 text-sm outline-none transition"
                        >
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Ulangi Kata Sandi</label>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            placeholder="Ketik ulang sandi"
                            class="w-full border border-slate-300 focus:border-rose-500 focus:ring-2 focus:ring-rose-200 rounded-xl px-4 py-2.5 text-sm outline-none transition"
                        >
                    </div>
                </div>

                <button
                    type="submit"
                    class="w-full bg-rose-600 hover:bg-rose-700 text-white font-semibold py-3 rounded-xl text-sm shadow-md shadow-rose-200 transition mt-2"
                >
                    Daftar & Mulai Konsultasi
                </button>
            </form>

            <div class="mt-6 text-center text-xs text-slate-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-rose-600 font-semibold hover:underline">
                    Masuk di sini
                </a>
            </div>
        </div>
    </div>

</body>
</html>