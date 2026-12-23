<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Admin — Beauty AI Butler</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">

    <!-- Navbar Admin -->
    <header class="bg-slate-900 text-white px-6 py-4 shadow">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-lg font-bold flex items-center gap-2">
                    <span>Dashboard Admin — Beauty AI Butler</span>
                </h1>
                <p class="text-xs text-slate-400">
                    Login sebagai: <span class="text-rose-400 font-semibold">{{ auth()->user()->name }}</span> (Role: {{ auth()->user()->role ?? 'admin' }})
                </p>
            </div>

            <div class="flex items-center gap-3 text-xs">
                <a href="{{ url('/beauty-chat') }}" class="bg-rose-600 hover:bg-rose-700 text-white px-3.5 py-2 rounded-lg font-medium transition">
                    Buka Halaman Chat
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-slate-700 hover:bg-slate-600 text-white px-3.5 py-2 rounded-lg font-medium transition">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto p-6 space-y-8">

        <!-- Ringkasan Statistik -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <p class="text-xs text-slate-500">Total Tiket Keluhan</p>
                <p class="text-2xl font-bold text-rose-600 mt-1">{{ $tickets->count() }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <p class="text-xs text-slate-500">Total Pesanan Pelanggan</p>
                <p class="text-2xl font-bold text-amber-600 mt-1">{{ $orders->count() }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <p class="text-xs text-slate-500">Katalog Produk Skincare</p>
                <p id="stat-product-count" class="text-2xl font-bold text-emerald-600 mt-1">{{ $products->count() }}</p>
            </div>
        </div>

        <!-- Bagian 1: Manajemen Tiket Helpdesk -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-base font-bold text-slate-800 mb-4">📩 Tiket Keluhan Pelanggan (Omnidesk)</h2>

            @if($tickets->isEmpty())
                <p class="text-sm text-slate-500">Belum ada tiket keluhan masuk.</p>
            @else
                <div class="space-y-4">
                    @foreach($tickets as $ticket)
                        <div class="border border-slate-200 rounded-xl p-4 bg-slate-50/60">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                <div>
                                    <span class="text-xs font-bold bg-rose-100 text-rose-700 px-2.5 py-1 rounded-full">
                                        #{{ $ticket->ticket_number }}
                                    </span>
                                    <span class="text-sm font-semibold text-slate-800 ml-2">{{ $ticket->subject }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-[11px] text-slate-500">
                                        {{ $ticket->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB' }}
                                    </span>
                                    <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $ticket->status === 'open' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                        Status: {{ strtoupper($ticket->status) }}
                                    </span>
                                </div>
                            </div>

                            <p class="text-xs text-slate-500 mb-3">
                                Pelanggan: <strong>{{ $ticket->user->name ?? 'User' }}</strong> ({{ $ticket->user->email ?? '-' }})
                            </p>

                            <!-- Riwayat Pesan Tiket -->
                            <div class="bg-white border border-slate-200 rounded-lg p-3 space-y-2 mb-3 max-h-48 overflow-y-auto text-xs" id="ticket-msgs-{{ $ticket->id }}">
                                @foreach($ticket->messages as $msg)
                                    <div class="{{ $msg->sender_type === 'agent' ? 'text-rose-700 font-medium' : 'text-slate-700' }}">
                                        <span class="uppercase font-bold">[{{ $msg->sender_type }}]:</span> {{ $msg->message }}
                                    </div>
                                @endforeach
                            </div>

                            <!-- Form Balas Tiket -->
                            <form onsubmit="replyTicket(event, {{ $ticket->id }})" class="flex gap-2">
                                <input
                                    type="text"
                                    id="reply-input-{{ $ticket->id }}"
                                    placeholder="Tulis balasan resmi CS untuk pelanggan..."
                                    class="flex-1 border border-slate-300 rounded-lg px-3 py-2 text-xs outline-none focus:border-rose-500"
                                    required
                                >
                                <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold px-4 py-2 rounded-lg transition">
                                    Kirim Balasan
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- Bagian 2: Kelola Status Pesanan -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-base font-bold text-slate-800 mb-4">📦 Daftar & Status Pesanan</h2>

            @if($orders->isEmpty())
                <p class="text-sm text-slate-500">Belum ada data pesanan.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-500">
                                <th class="py-2.5 px-3">No. Pesanan</th>
                                <th class="py-2.5 px-3">Pelanggan</th>
                                <th class="py-2.5 px-3">Produk</th>
                                <th class="py-2.5 px-3">No. Resi</th>
                                <th class="py-2.5 px-3">Waktu Order (WIB)</th>
                                <th class="py-2.5 px-3">Status</th>
                                <th class="py-2.5 px-3">Ubah Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($orders as $order)
                                <tr>
                                    <td class="py-3 px-3 font-semibold text-slate-800">#{{ $order->order_number }}</td>
                                    <td class="py-3 px-3">{{ $order->user->name ?? 'User' }}</td>
                                    <td class="py-3 px-3">{{ $order->product_name }}</td>
                                    <td class="py-3 px-3 font-mono">{{ $order->tracking_number ?? '-' }}</td>
                                    <td class="py-3 px-3 text-slate-500">
                                        {{ $order->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB' }}
                                    </td>
                                    <td class="py-3 px-3">
                                        <span id="order-status-badge-{{ $order->id }}" class="px-2.5 py-1 rounded-full font-semibold bg-amber-100 text-amber-800">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3">
                                        <select onchange="updateOrder({{ $order->id }}, this.value)" class="border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs bg-white">
                                            <option value="Diproses" {{ $order->status === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                            <option value="Dikirim" {{ $order->status === 'Dikirim' ? 'selected' : '' }}>Dikirim</option>
                                            <option value="Selesai" {{ $order->status === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                            <option value="Dibatalkan" {{ $order->status === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                        </select>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <!-- Bagian 3: Input Data Database 4-in-1 (RAG Knowledge Base) -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 border-b border-slate-200 pb-4 mb-5">
                <div>
                    <h2 class="text-base font-bold text-slate-800">Input Data Knowledge Base AI (Database MySQL)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pilih kategori tabel untuk menambah pengetahuan bot secara langsung</p>
                </div>

                <!-- Tab Switcher -->
                <div class="flex flex-wrap gap-2 text-xs font-semibold">
                    <button type="button" onclick="switchDbTab('product')" id="tab-btn-product"
                        class="px-3.5 py-2 rounded-lg bg-rose-600 text-white transition">
                        + Produk Skincare
                    </button>
                    <button type="button" onclick="switchDbTab('skinguide')" id="tab-btn-skinguide"
                        class="px-3.5 py-2 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
                        + Tipe Kulit
                    </button>
                    <button type="button" onclick="switchDbTab('ingredient')" id="tab-btn-ingredient"
                        class="px-3.5 py-2 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
                        + Bahan Aktif
                    </button>
                    <button type="button" onclick="switchDbTab('faq')" id="tab-btn-faq"
                        class="px-3.5 py-2 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
                        + Edukasi / FAQ
                    </button>
                </div>
            </div>

            <!-- Notifikasi Simpan -->
            <div id="db-alert" class="hidden mb-4 px-4 py-3 rounded-xl text-xs font-medium"></div>

            <!-- TAB 1: PRODUK SKINCARE -->
            <form id="form-db-product" class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                <div>
                    <label class="block font-semibold mb-1">Nama Produk</label>
                    <input type="text" name="name" required placeholder="Contoh: Wardah Lightening Serum" class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:border-rose-500 outline-none">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Kategori</label>
                    <select name="category" required class="w-full border border-slate-300 rounded-lg px-3 py-2 bg-white focus:border-rose-500 outline-none">
                        <option value="Cleanser">Cleanser</option>
                        <option value="Toner">Toner</option>
                        <option value="Essence">Essence</option>
                        <option value="Serum" selected>Serum</option>
                        <option value="Moisturizer">Moisturizer</option>
                        <option value="Sunscreen">Sunscreen</option>
                        <option value="Masker">Masker</option>
                        <option value="Eye Care">Eye Care</option>
                        <option value="Lip Care">Lip Care</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Harga (Rp)</label>
                    <input
                        type="text"
                        id="price-rupiah-input"
                        name="price"
                        inputmode="numeric"
                        required
                        placeholder="Contoh: Rp 85.000"
                        oninput="formatRupiahField(this)"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 font-semibold text-emerald-700 focus:border-rose-500 outline-none"
                    >
                </div>
                <div>
                    <label class="block font-semibold mb-1">Cocok Untuk Tipe Kulit</label>
                    <input type="text" name="suitable_for" required placeholder="Kombinasi, berminyak, kusam" class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:border-rose-500 outline-none">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Kandungan Utama</label>
                    <input type="text" name="key_ingredients" required placeholder="Niacinamide, Hyaluronic Acid" class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:border-rose-500 outline-none">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Deskripsi Singkat</label>
                    <input type="text" name="description" required placeholder="Mencerahkan kulit tanpa memicu minyak berlebih" class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:border-rose-500 outline-none">
                </div>

                <div class="md:col-span-3">
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-semibold px-5 py-2.5 rounded-lg transition">
                        + Simpan Produk ke Database
                    </button>
                </div>
            </form>

            <!-- TAB 2: PANDUAN TIPE KULIT (`skin_guides`) -->
            <form id="form-db-skinguide" class="hidden grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div>
                    <label class="block font-semibold mb-1">Tipe Kulit</label>
                    <input type="text" name="skin_type" required placeholder="Contoh: Kulit Dehidrasi" class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:border-rose-500 outline-none">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Kata Kunci</label>
                    <input type="text" name="keywords" required placeholder="Contoh: dehidrasi, ketarik, kusam" class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:border-rose-500 outline-none">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Ciri-Ciri Kulit</label>
                    <textarea name="characteristics" rows="3" required placeholder="Terasa ketarik setelah cuci muka namun tetap tampak mengilap..." class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:border-rose-500 outline-none"></textarea>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Saran Perawatan</label>
                    <textarea name="care_tips" rows="3" required placeholder="Gunakan hydrating toner dengan Hyaluronic Acid..." class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:border-rose-500 outline-none"></textarea>
                </div>

                <div class="md:col-span-2">
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-semibold px-5 py-2.5 rounded-lg transition">
                        + Simpan Tipe Kulit ke Database
                    </button>
                </div>
            </form>

            <!-- TAB 3: KAMUS BAHAN AKTIF (`ingredient_libraries`) -->
            <form id="form-db-ingredient" class="hidden grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div>
                    <label class="block font-semibold mb-1">Nama Bahan Aktif</label>
                    <input type="text" name="name" required placeholder="Contoh: AHA (Glycolic / Lactic Acid)" class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:border-rose-500 outline-none">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Keamanan Ibu Hamil & Menyusui</label>
                    <select name="pregnancy_safe" required class="w-full border border-slate-300 rounded-lg px-3 py-2 bg-white focus:border-rose-500 outline-none">
                        <option value="1" selected>Aman untuk Ibu Hamil & Menyusui</option>
                        <option value="0">Sebaiknya Dihindari Saat Hamil</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Cocok Digabung Dengan</label>
                    <input type="text" name="good_with" required placeholder="Contoh: Hyaluronic Acid, Ceramide, Centella Asiatica" class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:border-rose-500 outline-none">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Hindari Digabung Dengan</label>
                    <input type="text" name="avoid_with" required placeholder="Contoh: Retinol, BHA konsentrasi tinggi, Vitamin C" class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:border-rose-500 outline-none">
                </div>
                <div class="md:col-span-2">
                    <label class="block font-semibold mb-1">Manfaat Utama</label>
                    <textarea name="benefits" rows="2" required placeholder="Mengeksfoliasi sel kulit mati di permukaan wajah untuk mengatasi kulit kusam..." class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:border-rose-500 outline-none"></textarea>
                </div>

                <div class="md:col-span-2">
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-semibold px-5 py-2.5 rounded-lg transition">
                        + Simpan Bahan Aktif ke Database
                    </button>
                </div>
            </form>

            <!-- TAB 4: EDUKASI & FAQ (`skincare_faqs`) -->
            <form id="form-db-faq" class="hidden grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div>
                    <label class="block font-semibold mb-1">Topik Edukasi</label>
                    <input type="text" name="topic" required placeholder="Contoh: Skincare Aman untuk Ibu Hamil dan Menyusui" class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:border-rose-500 outline-none">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Kata Kunci Pemicu (Pisahkan dengan koma)</label>
                    <input type="text" name="keywords" required placeholder="Contoh: hamil, bumil, menyusui, busui" class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:border-rose-500 outline-none">
                </div>
                <div class="md:col-span-2">
                    <label class="block font-semibold mb-1">Jawaban Lengkap</label>
                    <textarea name="answer" rows="3" required placeholder="Untuk ibu hamil dan menyusui, hindari kandungan turunan Vitamin A (Retinol, Retinoid)..." class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:border-rose-500 outline-none"></textarea>
                </div>

                <div class="md:col-span-2">
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-semibold px-5 py-2.5 rounded-lg transition">
                        + Simpan FAQ ke Database
                    </button>
                </div>
            </form>

            <!-- ========================================================= -->
            <!-- TABEL HASIL INPUT KNOWLEDGE BASE (TERBARU PALING ATAS)    -->
            <!-- ========================================================= -->
            <div class="mt-8 pt-6 border-t border-slate-200">
                <!-- Tabel 1: Produk Skincare -->
                <div id="table-wrap-product">
                    <div class="mb-3">
                        <h3 class="text-sm font-bold text-slate-800">🧴 Tabel Hasil Input Produk Skincare</h3>
                        <p class="text-[11px] text-slate-500">Diurutkan dari produk terbaru paling atas (Zona Waktu: WIB / Asia/Jakarta)</p>
                    </div>
                    <div class="overflow-x-auto border border-slate-200 rounded-xl">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-slate-100 border-b border-slate-200 text-slate-600">
                                    <th class="py-2.5 px-3">Nama Produk</th>
                                    <th class="py-2.5 px-3">Kategori</th>
                                    <th class="py-2.5 px-3">Harga</th>
                                    <th class="py-2.5 px-3">Cocok Untuk</th>
                                    <th class="py-2.5 px-3">Kandungan Utama</th>
                                    <th class="py-2.5 px-3">Deskripsi</th>
                                    <th class="py-2.5 px-3">Waktu Input (WIB)</th>
                                    <th class="py-2.5 px-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="product-table-body" class="divide-y divide-slate-100 bg-white">
                                @forelse($products as $product)
                                    <tr id="product-row-{{ $product->id }}" class="hover:bg-slate-50/80">
                                        <td class="py-2.5 px-3 font-semibold text-slate-800">{{ $product->name }}</td>
                                        <td class="py-2.5 px-3">
                                            <span class="px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 font-medium">
                                                {{ $product->category }}
                                            </span>
                                        </td>
                                        <td class="py-2.5 px-3 font-semibold text-emerald-700 whitespace-nowrap">
                                            Rp {{ number_format((int) $product->price, 0, ',', '.') }}
                                        </td>
                                        <td class="py-2.5 px-3 text-slate-600">{{ $product->suitable_for }}</td>
                                        <td class="py-2.5 px-3 text-slate-600">{{ $product->key_ingredients }}</td>
                                        <td class="py-2.5 px-3 text-slate-500 max-w-xs">{{ $product->description }}</td>
                                        <td class="py-2.5 px-3 text-slate-500 whitespace-nowrap">
                                            {{ $product->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB' }}
                                        </td>
                                        <td class="py-2.5 px-3 text-center whitespace-nowrap">
                                            <button
                                                type="button"
                                                onclick='openEditProductModal(@json($product))'
                                                class="px-3 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white font-semibold transition"
                                            >
                                                Edit
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr id="empty-product-row">
                                        <td colspan="8" class="py-5 px-3 text-center text-slate-500">
                                            Belum ada data produk skincare tersimpan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tabel 2: Panduan Tipe Kulit -->
                <div id="table-wrap-skinguide" class="hidden">
                    <div class="mb-3">
                        <h3 class="text-sm font-bold text-slate-800">✨ Tabel Hasil Input Panduan Tipe Kulit</h3>
                        <p class="text-[11px] text-slate-500">Diurutkan dari data terbaru paling atas (Zona Waktu: WIB / Asia/Jakarta)</p>
                    </div>
                    <div class="overflow-x-auto border border-slate-200 rounded-xl">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-slate-100 border-b border-slate-200 text-slate-600">
                                    <th class="py-2.5 px-3">Tipe Kulit</th>
                                    <th class="py-2.5 px-3">Kata Kunci</th>
                                    <th class="py-2.5 px-3">Ciri-Ciri</th>
                                    <th class="py-2.5 px-3">Saran Perawatan</th>
                                    <th class="py-2.5 px-3">Waktu Input (WIB)</th>
                                </tr>
                            </thead>
                            <tbody id="skinguide-table-body" class="divide-y divide-slate-100 bg-white">
                                @forelse($skinGuides as $guide)
                                    <tr class="hover:bg-slate-50/80">
                                        <td class="py-2.5 px-3 font-semibold text-slate-800">{{ $guide->skin_type }}</td>
                                        <td class="py-2.5 px-3 text-rose-700">{{ $guide->keywords }}</td>
                                        <td class="py-2.5 px-3 text-slate-600">{{ $guide->characteristics }}</td>
                                        <td class="py-2.5 px-3 text-slate-600">{{ $guide->care_tips }}</td>
                                        <td class="py-2.5 px-3 text-slate-500 whitespace-nowrap">
                                            {{ $guide->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr id="empty-skinguide-row">
                                        <td colspan="5" class="py-5 px-3 text-center text-slate-500">
                                            Belum ada data panduan tipe kulit tersimpan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tabel 3: Kamus Bahan Aktif -->
                <div id="table-wrap-ingredient" class="hidden">
                    <div class="mb-3">
                        <h3 class="text-sm font-bold text-slate-800">🧪 Tabel Hasil Input Kamus Bahan Aktif</h3>
                        <p class="text-[11px] text-slate-500">Diurutkan dari data terbaru paling atas (Zona Waktu: WIB / Asia/Jakarta)</p>
                    </div>
                    <div class="overflow-x-auto border border-slate-200 rounded-xl">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-slate-100 border-b border-slate-200 text-slate-600">
                                    <th class="py-2.5 px-3">Nama Bahan</th>
                                    <th class="py-2.5 px-3">Manfaat Utama</th>
                                    <th class="py-2.5 px-3">Cocok Digabung</th>
                                    <th class="py-2.5 px-3">Hindari Digabung</th>
                                    <th class="py-2.5 px-3">Ibu Hamil</th>
                                    <th class="py-2.5 px-3">Waktu Input (WIB)</th>
                                </tr>
                            </thead>
                            <tbody id="ingredient-table-body" class="divide-y divide-slate-100 bg-white">
                                @forelse($ingredients as $ing)
                                    <tr class="hover:bg-slate-50/80">
                                        <td class="py-2.5 px-3 font-semibold text-slate-800">{{ $ing->name }}</td>
                                        <td class="py-2.5 px-3 text-slate-600">{{ $ing->benefits }}</td>
                                        <td class="py-2.5 px-3 text-emerald-700">{{ $ing->good_with }}</td>
                                        <td class="py-2.5 px-3 text-rose-700">{{ $ing->avoid_with }}</td>
                                        <td class="py-2.5 px-3 whitespace-nowrap">
                                            @if($ing->pregnancy_safe)
                                                <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-medium">Aman</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-medium">Hindari</span>
                                            @endif
                                        </td>
                                        <td class="py-2.5 px-3 text-slate-500 whitespace-nowrap">
                                            {{ $ing->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr id="empty-ingredient-row">
                                        <td colspan="6" class="py-5 px-3 text-center text-slate-500">
                                            Belum ada data bahan aktif tersimpan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tabel 4: Edukasi & FAQ -->
                <div id="table-wrap-faq" class="hidden">
                    <div class="mb-3">
                        <h3 class="text-sm font-bold text-slate-800">📚 Tabel Hasil Input Edukasi & FAQ Skincare</h3>
                        <p class="text-[11px] text-slate-500">Diurutkan dari data terbaru paling atas (Zona Waktu: WIB / Asia/Jakarta)</p>
                    </div>
                    <div class="overflow-x-auto border border-slate-200 rounded-xl">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-slate-100 border-b border-slate-200 text-slate-600">
                                    <th class="py-2.5 px-3">Topik Edukasi</th>
                                    <th class="py-2.5 px-3">Kata Kunci</th>
                                    <th class="py-2.5 px-3">Jawaban</th>
                                    <th class="py-2.5 px-3">Waktu Input (WIB)</th>
                                </tr>
                            </thead>
                            <tbody id="faq-table-body" class="divide-y divide-slate-100 bg-white">
                                @forelse($faqs as $faq)
                                    <tr class="hover:bg-slate-50/80">
                                        <td class="py-2.5 px-3 font-semibold text-slate-800">{{ $faq->topic }}</td>
                                        <td class="py-2.5 px-3 text-rose-700">{{ $faq->keywords }}</td>
                                        <td class="py-2.5 px-3 text-slate-600">{{ $faq->answer }}</td>
                                        <td class="py-2.5 px-3 text-slate-500 whitespace-nowrap">
                                            {{ $faq->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr id="empty-faq-row">
                                        <td colspan="4" class="py-5 px-3 text-center text-slate-500">
                                            Belum ada data edukasi / FAQ tersimpan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- MODAL EDIT & HAPUS PRODUK -->
    <div id="edit-product-modal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-xl p-6 text-xs">
            <div class="flex items-center justify-between border-b border-slate-200 pb-3 mb-4">
                <h3 class="text-sm font-bold text-slate-800">✏️ Edit / Hapus Produk Skincare</h3>
                <button type="button" onclick="closeEditProductModal()" class="text-slate-400 hover:text-slate-700 text-base font-bold px-2">
                    ✕
                </button>
            </div>

            <div id="edit-modal-alert" class="hidden mb-4 px-4 py-2.5 rounded-xl font-medium"></div>

            <form id="form-edit-product" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input type="hidden" id="edit-product-id">

                <div>
                    <label class="block font-semibold mb-1">Nama Produk</label>
                    <input type="text" id="edit-product-name" name="name" required class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:border-rose-500 outline-none">
                </div>

                <div>
                    <label class="block font-semibold mb-1">Kategori</label>
                    <select id="edit-product-category" name="category" required class="w-full border border-slate-300 rounded-lg px-3 py-2 bg-white focus:border-rose-500 outline-none">
                        <option value="Cleanser">Cleanser</option>
                        <option value="Toner">Toner</option>
                        <option value="Essence">Essence</option>
                        <option value="Serum">Serum</option>
                        <option value="Moisturizer">Moisturizer</option>
                        <option value="Sunscreen">Sunscreen</option>
                        <option value="Masker">Masker</option>
                        <option value="Eye Care">Eye Care</option>
                        <option value="Lip Care">Lip Care</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold mb-1">Harga (Rp)</label>
                    <input
                        type="text"
                        id="edit-product-price"
                        name="price"
                        inputmode="numeric"
                        required
                        oninput="formatRupiahField(this)"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 font-semibold text-emerald-700 focus:border-rose-500 outline-none"
                    >
                </div>

                <div>
                    <label class="block font-semibold mb-1">Cocok Untuk Tipe Kulit</label>
                    <input type="text" id="edit-product-suitable" name="suitable_for" required class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:border-rose-500 outline-none">
                </div>

                <div class="md:col-span-2">
                    <label class="block font-semibold mb-1">Kandungan Utama</label>
                    <input type="text" id="edit-product-ingredients" name="key_ingredients" required class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:border-rose-500 outline-none">
                </div>

                <div class="md:col-span-2">
                    <label class="block font-semibold mb-1">Deskripsi Singkat</label>
                    <textarea id="edit-product-description" name="description" rows="2" required class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:border-rose-500 outline-none"></textarea>
                </div>

                <div class="md:col-span-2 flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-slate-200">
                    <button
                        type="button"
                        id="btn-delete-product"
                        onclick="deleteCurrentProduct()"
                        class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white font-semibold transition"
                    >
                        🗑️ Hapus Produk
                    </button>

                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            onclick="closeEditProductModal()"
                            class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold transition"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            id="btn-save-edit-product"
                            class="px-5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold transition"
                        >
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        function formatRupiahField(input) {
            const digitsOnly = input.value.replace(/\D/g, '');
            if (!digitsOnly) {
                input.value = '';
                return;
            }
            const formatted = Number(digitsOnly).toLocaleString('id-ID');
            input.value = 'Rp ' + formatted;
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text ?? '';
            return div.innerHTML;
        }

        function buildProductRowHtml(product) {
            const priceText = product.price_formatted || ('Rp ' + Number(product.price || 0).toLocaleString('id-ID'));
            const timeText = product.created_at_wib || 'Baru saja (WIB)';
            const productJson = JSON.stringify(product).replace(/'/g, '&#39;');

            return `
                <td class="py-2.5 px-3 font-semibold text-slate-800">${escapeHtml(product.name)}</td>
                <td class="py-2.5 px-3"><span class="px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 font-medium">${escapeHtml(product.category)}</span></td>
                <td class="py-2.5 px-3 font-semibold text-emerald-700 whitespace-nowrap">${escapeHtml(priceText)}</td>
                <td class="py-2.5 px-3 text-slate-600">${escapeHtml(product.suitable_for)}</td>
                <td class="py-2.5 px-3 text-slate-600">${escapeHtml(product.key_ingredients)}</td>
                <td class="py-2.5 px-3 text-slate-500 max-w-xs">${escapeHtml(product.description)}</td>
                <td class="py-2.5 px-3 text-slate-500 whitespace-nowrap">${escapeHtml(timeText)}</td>
                <td class="py-2.5 px-3 text-center whitespace-nowrap">
                    <button
                        type="button"
                        onclick='openEditProductModal(${productJson})'
                        class="px-3 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white font-semibold transition"
                    >
                        Edit
                    </button>
                </td>
            `;
        }

        function prependRow(tbodyId, emptyRowId, innerHtml, rowId = null) {
            const tbody = document.getElementById(tbodyId);
            if (!tbody) return;
            const emptyRow = document.getElementById(emptyRowId);
            if (emptyRow) emptyRow.remove();

            const tr = document.createElement('tr');
            if (rowId) tr.id = rowId;
            tr.className = 'bg-emerald-50/70 transition-colors';
            tr.innerHTML = innerHtml;
            tbody.insertBefore(tr, tbody.firstChild);
        }

        function updateProductStatCount(delta) {
            const countEl = document.getElementById('stat-product-count');
            if (countEl) {
                const next = Math.max(0, parseInt(countEl.textContent || '0', 10) + delta);
                countEl.textContent = next.toString();
            }
        }

        function prependProductRow(product) {
            if (!product) return;
            prependRow('product-table-body', 'empty-product-row', buildProductRowHtml(product), `product-row-${product.id}`);
            updateProductStatCount(1);
        }

        function openEditProductModal(product) {
            document.getElementById('edit-modal-alert').classList.add('hidden');
            document.getElementById('edit-product-id').value = product.id;
            document.getElementById('edit-product-name').value = product.name || '';
            document.getElementById('edit-product-category').value = product.category || 'Serum';

            const rawPrice = String(product.price || '').replace(/\D/g, '');
            document.getElementById('edit-product-price').value = rawPrice
                ? 'Rp ' + Number(rawPrice).toLocaleString('id-ID')
                : '';

            document.getElementById('edit-product-suitable').value = product.suitable_for || '';
            document.getElementById('edit-product-ingredients').value = product.key_ingredients || '';
            document.getElementById('edit-product-description').value = product.description || '';

            document.getElementById('edit-product-modal').classList.remove('hidden');
        }

        function closeEditProductModal() {
            document.getElementById('edit-product-modal').classList.add('hidden');
        }

        document.getElementById('form-edit-product').addEventListener('submit', async function (e) {
            e.preventDefault();
            const id = document.getElementById('edit-product-id').value;
            const btn = document.getElementById('btn-save-edit-product');
            const modalAlert = document.getElementById('edit-modal-alert');
            const mainAlert = document.getElementById('db-alert');

            btn.disabled = true;
            btn.textContent = 'Menyimpan...';

            const rawPrice = document.getElementById('edit-product-price').value.replace(/\D/g, '');
            const payload = {
                name: document.getElementById('edit-product-name').value,
                category: document.getElementById('edit-product-category').value,
                price: rawPrice ? parseInt(rawPrice, 10) : '',
                suitable_for: document.getElementById('edit-product-suitable').value,
                key_ingredients: document.getElementById('edit-product-ingredients').value,
                description: document.getElementById('edit-product-description').value,
            };

            try {
                const res = await fetch(`{{ url('/beauty-admin/product') }}/${id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(payload)
                });

                const data = await res.json();
                if (res.ok && data.product) {
                    const existingRow = document.getElementById(`product-row-${id}`);
                    if (existingRow) {
                        existingRow.className = 'bg-amber-50/70 transition-colors';
                        existingRow.innerHTML = buildProductRowHtml(data.product);
                    }

                    closeEditProductModal();
                    mainAlert.className = 'mb-4 px-4 py-3 rounded-xl text-xs font-medium bg-emerald-50 border border-emerald-200 text-emerald-700';
                    mainAlert.textContent = '✅ ' + (data.message || 'Produk berhasil diperbarui.');
                    mainAlert.classList.remove('hidden');
                } else {
                    const firstValidationErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                    modalAlert.className = 'mb-4 px-4 py-2.5 rounded-xl font-medium bg-red-50 border border-red-200 text-red-700';
                    modalAlert.textContent = '❌ ' + (firstValidationErr || data.message || 'Gagal memperbarui produk.');
                    modalAlert.classList.remove('hidden');
                }
            } catch (err) {
                modalAlert.className = 'mb-4 px-4 py-2.5 rounded-xl font-medium bg-red-50 border border-red-200 text-red-700';
                modalAlert.textContent = '❌ Terjadi kesalahan koneksi ke server.';
                modalAlert.classList.remove('hidden');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Simpan Perubahan';
            }
        });

        async function deleteCurrentProduct() {
            const id = document.getElementById('edit-product-id').value;
            const name = document.getElementById('edit-product-name').value;
            if (!confirm(`Yakin ingin menghapus produk "${name}"?`)) return;

            const btn = document.getElementById('btn-delete-product');
            const modalAlert = document.getElementById('edit-modal-alert');
            const mainAlert = document.getElementById('db-alert');

            btn.disabled = true;
            btn.textContent = 'Menghapus...';

            try {
                const res = await fetch(`{{ url('/beauty-admin/product') }}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });

                const data = await res.json();
                if (res.ok) {
                    const row = document.getElementById(`product-row-${id}`);
                    if (row) row.remove();
                    updateProductStatCount(-1);

                    const tbody = document.getElementById('product-table-body');
                    if (tbody && tbody.children.length === 0) {
                        tbody.innerHTML = `
                            <tr id="empty-product-row">
                                <td colspan="8" class="py-5 px-3 text-center text-slate-500">
                                    Belum ada data produk skincare tersimpan.
                                </td>
                            </tr>
                        `;
                    }

                    closeEditProductModal();
                    mainAlert.className = 'mb-4 px-4 py-3 rounded-xl text-xs font-medium bg-emerald-50 border border-emerald-200 text-emerald-700';
                    mainAlert.textContent = '🗑️ ' + (data.message || 'Produk berhasil dihapus.');
                    mainAlert.classList.remove('hidden');
                } else {
                    modalAlert.className = 'mb-4 px-4 py-2.5 rounded-xl font-medium bg-red-50 border border-red-200 text-red-700';
                    modalAlert.textContent = '❌ ' + (data.message || 'Gagal menghapus produk.');
                    modalAlert.classList.remove('hidden');
                }
            } catch (err) {
                modalAlert.className = 'mb-4 px-4 py-2.5 rounded-xl font-medium bg-red-50 border border-red-200 text-red-700';
                modalAlert.textContent = '❌ Terjadi kesalahan koneksi ke server.';
                modalAlert.classList.remove('hidden');
            } finally {
                btn.disabled = false;
                btn.textContent = '🗑️ Hapus Produk';
            }
        }

        function prependSkinGuideRow(guide) {
            if (!guide) return;
            prependRow('skinguide-table-body', 'empty-skinguide-row', `
                <td class="py-2.5 px-3 font-semibold text-slate-800">${escapeHtml(guide.skin_type)}</td>
                <td class="py-2.5 px-3 text-rose-700">${escapeHtml(guide.keywords)}</td>
                <td class="py-2.5 px-3 text-slate-600">${escapeHtml(guide.characteristics)}</td>
                <td class="py-2.5 px-3 text-slate-600">${escapeHtml(guide.care_tips)}</td>
                <td class="py-2.5 px-3 text-slate-500 whitespace-nowrap">${escapeHtml(guide.created_at_wib || 'Baru saja (WIB)')}</td>
            `);
        }

        function prependIngredientRow(ing) {
            if (!ing) return;
            const badge = ing.pregnancy_safe
                ? '<span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-medium">Aman</span>'
                : '<span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-medium">Hindari</span>';

            prependRow('ingredient-table-body', 'empty-ingredient-row', `
                <td class="py-2.5 px-3 font-semibold text-slate-800">${escapeHtml(ing.name)}</td>
                <td class="py-2.5 px-3 text-slate-600">${escapeHtml(ing.benefits)}</td>
                <td class="py-2.5 px-3 text-emerald-700">${escapeHtml(ing.good_with)}</td>
                <td class="py-2.5 px-3 text-rose-700">${escapeHtml(ing.avoid_with)}</td>
                <td class="py-2.5 px-3 whitespace-nowrap">${badge}</td>
                <td class="py-2.5 px-3 text-slate-500 whitespace-nowrap">${escapeHtml(ing.created_at_wib || 'Baru saja (WIB)')}</td>
            `);
        }

        function prependFaqRow(faq) {
            if (!faq) return;
            prependRow('faq-table-body', 'empty-faq-row', `
                <td class="py-2.5 px-3 font-semibold text-slate-800">${escapeHtml(faq.topic)}</td>
                <td class="py-2.5 px-3 text-rose-700">${escapeHtml(faq.keywords)}</td>
                <td class="py-2.5 px-3 text-slate-600">${escapeHtml(faq.answer)}</td>
                <td class="py-2.5 px-3 text-slate-500 whitespace-nowrap">${escapeHtml(faq.created_at_wib || 'Baru saja (WIB)')}</td>
            `);
        }

        async function replyTicket(e, ticketId) {
            e.preventDefault();
            const input = document.getElementById(`reply-input-${ticketId}`);
            const message = input.value.trim();
            if (!message) return;

            try {
                const res = await fetch("{{ url('/beauty-admin/reply') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ ticket_id: ticketId, message })
                });

                const data = await res.json();
                if (res.ok) {
                    const box = document.getElementById(`ticket-msgs-${ticketId}`);
                    const div = document.createElement('div');
                    div.className = 'text-rose-700 font-medium';
                    div.innerHTML = `<span class="uppercase font-bold">[AGENT]:</span> ${escapeHtml(message)}`;
                    box.appendChild(div);
                    input.value = '';
                } else {
                    alert(data.message || 'Gagal mengirim balasan tiket.');
                }
            } catch (err) {
                alert('Terjadi kesalahan koneksi saat mengirim balasan tiket.');
            }
        }

        async function updateOrder(orderId, status) {
            try {
                const res = await fetch("{{ url('/beauty-admin/order-status') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ order_id: orderId, status })
                });

                const data = await res.json();
                if (res.ok) {
                    document.getElementById(`order-status-badge-${orderId}`).textContent = status;
                } else {
                    alert(data.message || 'Gagal memperbarui status pesanan.');
                }
            } catch (err) {
                alert('Terjadi kesalahan koneksi saat memperbarui status pesanan.');
            }
        }

        function switchDbTab(activeTab) {
            ['product', 'skinguide', 'ingredient', 'faq'].forEach(tab => {
                document.getElementById('form-db-' + tab).classList.toggle('hidden', tab !== activeTab);
                document.getElementById('table-wrap-' + tab).classList.toggle('hidden', tab !== activeTab);
                const btn = document.getElementById('tab-btn-' + tab);
                btn.className = (tab === activeTab)
                    ? 'px-3.5 py-2 rounded-lg bg-rose-600 text-white transition'
                    : 'px-3.5 py-2 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 transition';
            });
            document.getElementById('db-alert').classList.add('hidden');
        }

        function bindKnowledgeForm(formId, endpoint, type) {
            const form = document.getElementById(formId);
            if (!form) return;

            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                const btn = form.querySelector('button[type="submit"]');
                const oldText = btn.textContent;
                const alertBox = document.getElementById('db-alert');

                btn.disabled = true;
                btn.textContent = 'Menyimpan...';

                const payload = Object.fromEntries(new FormData(form).entries());

                if (type === 'ingredient') {
                    payload.pregnancy_safe = payload.pregnancy_safe === '1' ? 1 : 0;
                }

                if (type === 'product' && payload.price) {
                    const numericPrice = String(payload.price).replace(/\D/g, '');
                    payload.price = numericPrice ? parseInt(numericPrice, 10) : '';
                }

                try {
                    const res = await fetch(endpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify(payload)
                    });

                    const data = await res.json();
                    if (res.ok) {
                        alertBox.className = 'mb-4 px-4 py-3 rounded-xl text-xs font-medium bg-emerald-50 border border-emerald-200 text-emerald-700';
                        alertBox.textContent = '✅ ' + (data.message || 'Data berhasil disimpan ke database!');
                        form.reset();

                        if (type === 'product' && data.product) prependProductRow(data.product);
                        if (type === 'skinguide' && data.guide) prependSkinGuideRow(data.guide);
                        if (type === 'ingredient' && data.ingredient) prependIngredientRow(data.ingredient);
                        if (type === 'faq' && data.faq) prependFaqRow(data.faq);
                    } else {
                        const firstValidationErr = data.errors
                            ? Object.values(data.errors).flat()[0]
                            : null;
                        alertBox.className = 'mb-4 px-4 py-3 rounded-xl text-xs font-medium bg-red-50 border border-red-200 text-red-700';
                        alertBox.textContent = '❌ Gagal menyimpan: ' + (firstValidationErr || data.message || 'Periksa kembali isian form.');
                    }
                } catch (err) {
                    alertBox.className = 'mb-4 px-4 py-3 rounded-xl text-xs font-medium bg-red-50 border border-red-200 text-red-700';
                    alertBox.textContent = '❌ Terjadi kesalahan koneksi ke server.';
                } finally {
                    alertBox.classList.remove('hidden');
                    btn.disabled = false;
                    btn.textContent = oldText;
                }
            });
        }

        bindKnowledgeForm('form-db-product', "{{ url('/beauty-admin/product') }}", 'product');
        bindKnowledgeForm('form-db-skinguide', "{{ url('/beauty-admin/skin-guides') }}", 'skinguide');
        bindKnowledgeForm('form-db-ingredient', "{{ url('/beauty-admin/ingredients') }}", 'ingredient');
        bindKnowledgeForm('form-db-faq', "{{ url('/beauty-admin/faqs') }}", 'faq');
    </script>
</body>
</html>
