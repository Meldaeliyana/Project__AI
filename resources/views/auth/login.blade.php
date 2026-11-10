<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Beauty AI Butler</title>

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
<body class="bg-blush-base text-gray-800 antialiased font-sans selection:bg-rose-200 selection:text-rose-900 min-h-screen flex flex-col justify-between relative overflow-x-hidden">

    <!-- Efek Gradasi Lembut di Background -->
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[650px] h-[450px] bg-gradient-to-b from-rose-200/50 via-rose-100/30 to-transparent blur-3xl -z-10 rounded-full pointer-events-none"></div>

    <!-- Header / Brand -->
    <header class="w-full max-w-7xl mx-auto px-6 py-6 flex items-center justify-between">
        <a href="{{ url('/') }}" class="flex items-center gap-3 group">
            <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-rose-500 to-rose-300 flex items-center justify-center text-white shadow-md shadow-rose-200 group-hover:scale-105 transition">
                <i data-lucide="sparkles" class="w-5 h-5"></i>
            </div>
            <div>
                <span class="text-xl font-extrabold tracking-tight text-gray-900">Beauty<span class="text-rose-500 font-serif italic font-normal">Butler</span></span>
                <span class="block text-[10px] tracking-widest uppercase font-semibold text-rose-400">Omnidesk AI</span>
            </div>
        </a>

        <a href="{{ url('/') }}" class="text-xs font-semibold text-gray-500 hover:text-rose-600 flex items-center gap-1.5 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Kembali ke Beranda
        </a>
    </header>

    <!-- Main Card Login -->
    <main class="w-full max-w-md mx-auto px-6 py-8">
        <div class="bg-white/80 backdrop-blur-xl border border-rose-100/80 rounded-3xl p-8 shadow-xl shadow-rose-200/40">
            
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-rose-50 border border-rose-100 text-rose-500 mb-3 shadow-inner">
                    <i data-lucide="log-in" class="w-6 h-6"></i>
                </div>
                <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Selamat Datang Kembali</h1>
                <p class="text-xs text-gray-500 mt-1">Masuk untuk konsultasi skincare dan kelola pesananmu</p>
            </div>

            <!-- Session Status Alert -->
            @if (session('status'))
                <div class="mb-4 text-xs font-medium text-emerald-700 bg-emerald-50 border border-emerald-200 p-3.5 rounded-xl flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4 text-emerald-500 flex-shrink-0"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email Input -->
                <div>
                    <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Alamat Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </div>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                            placeholder="nama@email.com"
                            class="w-full pl-10 pr-4 py-3 bg-blush-base/50 border border-rose-200/80 rounded-xl text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-rose-400/50 focus:border-rose-400 transition">
                    </div>
                    @error('email')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium flex items-center gap-1">
                            <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Password Input -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Kata Sandi</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-[11px] font-semibold text-rose-500 hover:text-rose-600 transition">
                                Lupa sandi?
                            </a>
                        @endif
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                        </div>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            placeholder="••••••••"
                            class="w-full pl-10 pr-4 py-3 bg-blush-base/50 border border-rose-200/80 rounded-xl text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-rose-400/50 focus:border-rose-400 transition">
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium flex items-center gap-1">
                            <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between pt-1">
                    <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                        <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 rounded border-rose-300 text-rose-500 focus:ring-rose-400/40">
                        <span class="text-xs text-gray-600 font-medium">Ingat saya</span>
                    </label>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-rose-500 hover:bg-rose-600 text-white font-semibold text-sm shadow-lg shadow-rose-200/60 transition flex items-center justify-center gap-2">
                    <span>Masuk ke Akun</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </form>

            <!-- Quick Hint Kredensial Pengujian -->
            <div class="mt-6 pt-5 border-t border-rose-100 text-center">
                <p class="text-xs text-gray-500">
                    Belum punya akun? 
                    <a href="{{ route('register') }}" class="font-bold text-rose-500 hover:text-rose-600 underline underline-offset-4 decoration-rose-300 transition">
                        Daftar sekarang
                    </a>
                </p>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="py-6 text-center text-xs text-gray-400">
        &copy; {{ date('Y') }} Beauty AI Butler. Hak cipta dilindungi.
    </footer>

    <!-- Inisialisasi Ikon Lucide -->
    <script>
        lucide.createIcons();
    </script>
</body>
</html>