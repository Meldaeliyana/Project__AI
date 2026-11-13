<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Beauty AI Butler — Smart Skincare & Helpdesk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-rose-50/60 text-slate-800 h-screen flex flex-col">

    <!-- Header & Kartu Profil Kulit Real-Time -->
    <header class="bg-white border-b border-rose-100 shadow-sm px-4 py-3">
        <div class="max-w-5xl mx-auto flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-lg font-bold text-rose-600 flex items-center gap-2">
                        <span>✨ Beauty AI Butler</span>
                    </h1>
                    <p class="text-xs text-slate-500">
                        Halo, <span class="font-semibold text-slate-700">{{ auth()->user()->name ?? 'Tamu' }}</span>
                    </p>
                </div>

                <div class="flex items-center gap-2 md:hidden">
                    <a href="{{ url('/beauty-admin') }}" class="text-xs bg-slate-100 hover:bg-slate-200 text-slate-700 px-2.5 py-1.5 rounded-lg font-medium">
                        Admin
                    </a>
                </div>
            </div>

            <!-- Kartu Profil Kulit (Otomatis Update Real-Time) -->
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <div class="bg-rose-50 border border-rose-200 px-3 py-1.5 rounded-full">
                    <span class="text-slate-500">Tipe Kulit:</span>
                    <span id="profile-skin-type" class="font-semibold text-rose-700">
                        {{ $profile && $profile->skin_type ? ucfirst($profile->skin_type) : 'Belum diatur' }}
                    </span>
                </div>
                <div class="bg-amber-50 border border-amber-200 px-3 py-1.5 rounded-full">
                    <span class="text-slate-500">Keluhan:</span>
                    <span id="profile-concerns" class="font-semibold text-amber-700">
                        {{ $profile && $profile->skin_concerns ? ucfirst($profile->skin_concerns) : 'Perawatan harian' }}
                    </span>
                </div>
                <div class="bg-purple-50 border border-purple-200 px-3 py-1.5 rounded-full">
                    <span class="text-slate-500">Alergi:</span>
                    <span id="profile-allergies" class="font-semibold text-purple-700">
                        {{ $profile && $profile->allergies ? ucfirst($profile->allergies) : 'Tidak ada' }}
                    </span>
                </div>

                @if(auth()->check() && auth()->user()->email === 'admin@beautybutler.test')
                    <a href="{{ url('/beauty-admin') }}" class="bg-slate-800 hover:bg-slate-900 text-white px-3 py-1.5 rounded-lg font-medium transition">
                        Dashboard Admin
                    </a>
                @endif   
            </div>
        </div>
    </header>

    <!-- Area Riwayat Chat -->
    <main id="chat-box" class="flex-1 overflow-y-auto px-4 py-6">
        <div id="chat-messages" class="max-w-3xl mx-auto space-y-4">
            @if($messages->isEmpty())
                <div class="flex justify-start">
                    <div class="bg-white border border-rose-100 rounded-2xl rounded-tl-none px-4 py-3 shadow-sm max-w-xl text-sm leading-relaxed whitespace-pre-line">
Halo {{ auth()->user()->name ?? 'Kak' }}! Selamat datang di Beauty AI Butler.

Kamu bisa berkonsultasi mengenai tipe kulit, mencari produk sesuai budget, mengecek kecocokan bahan aktif, hingga melacak status pesanan. Ada yang bisa aku bantu hari ini?
                    </div>
                </div>
            @else
                @foreach($messages as $msg)
                    @if($msg->sender === 'user')
                        <div class="flex justify-end">
                            <div class="bg-rose-600 text-white rounded-2xl rounded-tr-none px-4 py-3 shadow-sm max-w-xl text-sm leading-relaxed whitespace-pre-line">{{ $msg->message }}</div>
                        </div>
                    @else
                        <div class="flex justify-start">
                            <div class="bg-white border border-rose-100 text-slate-800 rounded-2xl rounded-tl-none px-4 py-3 shadow-sm max-w-xl text-sm leading-relaxed whitespace-pre-line">{{ $msg->message }}</div>
                        </div>
                    @endif
                @endforeach
            @endif
        </div>
    </main>

    <!-- Quick Prompts & Form Input -->
    <footer class="bg-white border-t border-rose-100 px-4 py-3">
        <div class="max-w-3xl mx-auto space-y-2.5">
            <!-- Tombol Pertanyaan Cepat -->
            <div class="flex gap-2 overflow-x-auto pb-1 text-xs">
                <button type="button" onclick="sendQuickPrompt('Kamu bisa apa aja?')" class="shrink-0 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 px-3 py-1.5 rounded-full transition">
                    ✨ Fitur Butler
                </button>
                <button type="button" onclick="sendQuickPrompt('Tipe kulitku apa ya?')" class="shrink-0 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 px-3 py-1.5 rounded-full transition">
                    🔍 Cek Tipe Kulit
                </button>
                <button type="button" onclick="sendQuickPrompt('Rekomendasi serum di bawah 100 ribu')" class="shrink-0 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 px-3 py-1.5 rounded-full transition">
                    💰 Serum &lt; 100rb
                </button>
                <button type="button" onclick="sendQuickPrompt('Apa fungsi Niacinamide dan boleh digabung apa?')" class="shrink-0 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 px-3 py-1.5 rounded-full transition">
                    🧪 Cek Niacinamide
                </button>
                <button type="button" onclick="sendQuickPrompt('Cek status pesanan terbaru saya')" class="shrink-0 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 px-3 py-1.5 rounded-full transition">
                    📦 Lacak Pesanan
                </button>
            </div>

            <!-- Input Pesan -->
            <form id="chat-form" class="flex gap-2">
                <input
                    type="text"
                    id="message-input"
                    placeholder="Tulis keluhan kulit, budget produk, bahan aktif, atau nomor pesanan..."
                    class="flex-1 border border-slate-300 focus:border-rose-500 focus:ring-2 focus:ring-rose-200 rounded-xl px-4 py-2.5 text-sm outline-none"
                    required
                    autocomplete="off"
                >
                <button
                    type="submit"
                    id="send-btn"
                    class="bg-rose-600 hover:bg-rose-700 text-white font-semibold px-5 py-2.5 rounded-xl text-sm transition disabled:opacity-50"
                >
                    Kirim
                </button>
            </form>
        </div>
    </footer>

    <script>
        const chatBox = document.getElementById('chat-box');
        const chatMessages = document.getElementById('chat-messages');
        const chatForm = document.getElementById('chat-form');
        const messageInput = document.getElementById('message-input');
        const sendBtn = document.getElementById('send-btn');

        function scrollToBottom() {
            chatBox.scrollTop = chatBox.scrollHeight;
        }
        scrollToBottom();

        function appendBubble(sender, text) {
            const wrapper = document.createElement('div');
            wrapper.className = sender === 'user' ? 'flex justify-end' : 'flex justify-start';

            const bubble = document.createElement('div');
            bubble.className = sender === 'user'
                ? 'bg-rose-600 text-white rounded-2xl rounded-tr-none px-4 py-3 shadow-sm max-w-xl text-sm leading-relaxed whitespace-pre-line'
                : 'bg-white border border-rose-100 text-slate-800 rounded-2xl rounded-tl-none px-4 py-3 shadow-sm max-w-xl text-sm leading-relaxed whitespace-pre-line';
            bubble.textContent = text;

            wrapper.appendChild(bubble);
            chatMessages.appendChild(wrapper);
            scrollToBottom();
            return bubble;
        }

        function updateProfileBadges(profile) {
            if (!profile) return;
            if (profile.skin_type) {
                document.getElementById('profile-skin-type').textContent = profile.skin_type;
            }
            if (profile.skin_concerns) {
                document.getElementById('profile-concerns').textContent = profile.skin_concerns;
            }
            if (profile.allergies) {
                document.getElementById('profile-allergies').textContent = profile.allergies;
            }
        }

        async function processMessage(text) {
            if (!text.trim()) return;

            appendBubble('user', text);
            messageInput.value = '';
            messageInput.disabled = true;
            sendBtn.disabled = true;

            const loadingBubble = appendBubble('bot', 'Sedang menganalisis kebutuhan kulitmu...');

            try {
                const response = await fetch("{{ route('beauty.chat.send', [], false) ?? url('/beauty-chat/send') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ message: text })
                });

                const data = await response.json();
                loadingBubble.textContent = data.reply || 'Maaf, terjadi kendala saat memproses permintaan.';

                if (data.profile) {
                    updateProfileBadges(data.profile);
                }
            } catch (error) {
                loadingBubble.textContent = 'Koneksi terputus. Silakan coba kirim ulang pesan kamu.';
            } finally {
                messageInput.disabled = false;
                sendBtn.disabled = false;
                messageInput.focus();
                scrollToBottom();
            }
        }

        chatForm.addEventListener('submit', function (e) {
            e.preventDefault();
            processMessage(messageInput.value);
        });

        function sendQuickPrompt(text) {
            processMessage(text);
        }
    </script>
</body>
</html>