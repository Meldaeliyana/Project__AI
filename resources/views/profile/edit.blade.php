<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Akun — Beauty AI Butler</title>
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
            <a href="{{ url('/dashboard') }}" class="flex items-center gap-2.5 px-2">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-rose-600 to-pink-500 text-white flex items-center justify-center font-bold shadow-sm">
                    ✨
                </div>
                <div>
                    <span class="font-extrabold text-base text-slate-900">Beauty AI</span>
                    <span class="font-bold text-base text-rose-600">Butler</span>
                </div>
            </a>

            <nav class="space-y-1.5 text-sm font-medium">
                <a href="{{ url('/dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-rose-50/60 hover:text-rose-700 transition">
                    <span>📊</span>
                    <span>Dashboard Utama</span>
                </a>
                <a href="{{ url('/beauty-chat') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-rose-50/60 hover:text-rose-700 transition">
                    <span>💬</span>
                    <span>Konsultasi AI Chat</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-rose-50 text-rose-700 font-bold">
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
    <main class="flex-1 p-6 lg:p-10 max-w-4xl mx-auto w-full space-y-6">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Pengaturan Akun</h1>
            <p class="text-xs text-slate-500 mt-1">Kelola informasi profil, alamat email, dan keamanan kata sandi akun kamu.</p>
        </div>

        @if (session('status') === 'profile-updated')
            <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
                ✅ Informasi profil berhasil diperbarui.
            </div>
        @endif

        @if (session('status') === 'password-updated')
            <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
                ✅ Kata sandi berhasil diperbarui.
            </div>
        @endif

        <!-- Kartu 1: Informasi Profil -->
        <div class="bg-white rounded-2xl border border-rose-100/80 p-6 shadow-sm">
            <h2 class="text-base font-extrabold text-slate-900">Informasi Profil</h2>
            <p class="text-xs text-slate-500 mt-0.5 mb-5">Perbarui nama tampilan dan alamat email akun kamu.</p>

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-rose-500 focus:ring-rose-500">
                    @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-rose-500 focus:ring-rose-500">
                    @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs px-5 py-2.5 rounded-xl transition">
                    Simpan Perubahan
                </button>
            </form>
        </div>

        <!-- Kartu 2: Ubah Kata Sandi -->
        <div class="bg-white rounded-2xl border border-rose-100/80 p-6 shadow-sm">
            <h2 class="text-base font-extrabold text-slate-900">Perbarui Kata Sandi</h2>
            <p class="text-xs text-slate-500 mt-0.5 mb-5">Gunakan kombinasi kata sandi minimal 8 karakter agar akun tetap aman.</p>

            <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi Saat Ini</label>
                    <input type="password" name="current_password" required
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-rose-500 focus:ring-rose-500">
                    @if($errors->updatePassword->has('current_password'))
                        <p class="text-xs text-rose-600 mt-1">{{ $errors->updatePassword->first('current_password') }}</p>
                    @endif
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi Baru</label>
                    <input type="password" name="password" required
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-rose-500 focus:ring-rose-500">
                    @if($errors->updatePassword->has('password'))
                        <p class="text-xs text-rose-600 mt-1">{{ $errors->updatePassword->first('password') }}</p>
                    @endif
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" required
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-rose-500 focus:ring-rose-500">
                </div>

                <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs px-5 py-2.5 rounded-xl transition">
                    Perbarui Kata Sandi
                </button>
            </form>
        </div>

        <!-- Kartu 3: Hapus Akun -->
        <div class="bg-white rounded-2xl border border-rose-200/80 p-6 shadow-sm">
            <h2 class="text-base font-extrabold text-rose-700">Hapus Akun</h2>
            <p class="text-xs text-slate-500 mt-0.5 mb-4">Setelah akun dihapus, seluruh profil kulit dan riwayat konsultasi akan dihapus permanen.</p>

            <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Yakin ingin menghapus akun ini secara permanen?');" class="flex flex-col sm:flex-row gap-3">
                @csrf
                @method('DELETE')
                <input type="password" name="password" placeholder="Masukkan kata sandi untuk konfirmasi" required
                    class="flex-1 rounded-xl border border-slate-200 px-3.5 py-2 text-xs focus:border-rose-500 focus:ring-rose-500">
                <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs px-5 py-2.5 rounded-xl transition shrink-0">
                    Hapus Akun Permanen
                </button>
            </form>
            @if($errors->userDeletion->has('password'))
                <p class="text-xs text-rose-600 mt-2">{{ $errors->userDeletion->first('password') }}</p>
            @endif
        </div>
    </main>

</body>
</html>