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
                    <span>🛡️ Dashboard Admin — Beauty AI Butler</span>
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
                <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $products->count() }}</p>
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
                                <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $ticket->status === 'open' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                    Status: {{ strtoupper($ticket->status) }}
                                </span>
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

        <!-- Bagian 3: Tambah Produk Baru ke Knowledge Base AI -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-base font-bold text-slate-800 mb-4">🧴 Tambah Produk Skincare Baru (RAG Knowledge Base)</h2>

            <form id="add-product-form" class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                <div>
                    <label class="block font-semibold mb-1">Nama Produk</label>
                    <input type="text" name="name" required placeholder="Contoh: Wardah Lightening Serum" class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Kategori</label>
                    <select name="category" required class="w-full border border-slate-300 rounded-lg px-3 py-2 bg-white">
                        <option value="Cleanser">Cleanser</option>
                        <option value="Toner">Toner</option>
                        <option value="Serum">Serum</option>
                        <option value="Moisturizer">Moisturizer</option>
                        <option value="Sunscreen">Sunscreen</option>
                        <option value="Masker">Masker</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Harga (Rp)</label>
                    <input type="number" name="price" required placeholder="85000" class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Cocok Untuk Tipe Kulit</label>
                    <input type="text" name="suitable_for" required placeholder="Kombinasi, berminyak, kusam" class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Kandungan Utama</label>
                    <input type="text" name="key_ingredients" required placeholder="Niacinamide, Hyaluronic Acid" class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Deskripsi Singkat</label>
                    <input type="text" name="description" required placeholder="Mencerahkan kulit tanpa memicu minyak berlebih" class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>

                <div class="md:col-span-3">
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-semibold px-5 py-2.5 rounded-lg transition">
                        + Simpan Produk ke Database
                    </button>
                </div>
            </form>
        </section>

    </main>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        async function replyTicket(e, ticketId) {
            e.preventDefault();
            const input = document.getElementById(`reply-input-${ticketId}`);
            const message = input.value.trim();
            if (!message) return;

            const res = await fetch("{{ url('/beauty-admin/reply') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ ticket_id: ticketId, message })
            });

            if (res.ok) {
                const box = document.getElementById(`ticket-msgs-${ticketId}`);
                const div = document.createElement('div');
                div.className = 'text-rose-700 font-medium';
                div.innerHTML = `<span class="uppercase font-bold">[AGENT]:</span> ${message}`;
                box.appendChild(div);
                input.value = '';
            }
        }

        async function updateOrder(orderId, status) {
            const res = await fetch("{{ url('/beauty-admin/order-status') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ order_id: orderId, status })
            });

            if (res.ok) {
                document.getElementById(`order-status-badge-${orderId}`).textContent = status;
            }
        }

        document.getElementById('add-product-form').addEventListener('submit', async function (e) {
            e.preventDefault();
            const formData = new FormData(this);
            const payload = Object.fromEntries(formData.entries());

            const res = await fetch("{{ url('/beauty-admin/product') }}", {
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
                alert(data.message || 'Produk berhasil ditambahkan!');
                this.reset();
                location.reload();
            }
        });
    </script>
</body>
</html>