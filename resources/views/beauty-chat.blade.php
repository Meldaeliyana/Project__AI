<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beauty AI Butler</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes pulseDot {
            0%, 80%, 100% { opacity: 0.3; transform: scale(0.8); }
            40% { opacity: 1; transform: scale(1.1); }
        }
        .dot-1 { animation: pulseDot 1.4s infinite ease-in-out; }
        .dot-2 { animation: pulseDot 1.4s infinite ease-in-out 0.2s; }
        .dot-3 { animation: pulseDot 1.4s infinite ease-in-out 0.4s; }
    </style>
</head>
<body class="bg-pink-50 min-h-screen flex flex-col items-center p-4">
    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-lg flex flex-col h-[85vh]">
        
        <!-- Header -->
        <div class="bg-pink-500 text-white p-4 rounded-t-2xl flex items-center justify-between shadow-sm">
            <div>
                <h1 class="text-xl font-bold tracking-wide">Beauty AI Butler</h1>
                <p class="text-xs text-pink-100">Konsultan Skincare & Kecantikan Pribadi</p>
            </div>
            <span class="text-xs bg-pink-600/90 border border-pink-400 px-3 py-1 rounded-full font-medium">
                Gemini Flash AI
            </span>
        </div>

        <!-- Chat Box -->
        <div id="chatBox" class="flex-1 p-4 overflow-y-auto space-y-4">
            <div class="bg-pink-100 text-gray-800 p-3 rounded-2xl max-w-[80%] self-start text-sm shadow-sm">
                Halo! Saya Beauty AI Butler. Ada yang bisa saya bantu terkait rutinitas skincare atau masalah kulitmu hari ini?
            </div>
        </div>

        <!-- Input Area -->
        <form id="chatForm" class="p-4 border-t flex gap-2 bg-gray-50/50 rounded-b-2xl">
            <input 
                type="text" 
                id="messageInput" 
                placeholder="Tulis pertanyaan skincare kamu di sini..." 
                class="flex-1 border border-pink-200 bg-white rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-pink-400 transition"
                autocomplete="off"
                required
            >
            <button 
                type="submit" 
                id="sendBtn"
                class="bg-pink-500 hover:bg-pink-600 disabled:bg-pink-300 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition flex items-center justify-center gap-2 cursor-pointer disabled:cursor-not-allowed"
            >
                <span id="btnText">Kirim</span>
            </button>
        </form>
    </div>

    <script>
        const chatForm = document.getElementById('chatForm');
        const messageInput = document.getElementById('messageInput');
        const chatBox = document.getElementById('chatBox');
        const sendBtn = document.getElementById('sendBtn');
        const btnText = document.getElementById('btnText');

        chatForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            const message = messageInput.value.trim();
            if (!message) return;

            // Render bubble pesan user & kosongkan kolom input
            appendBubble(message, 'user');
            messageInput.value = '';
            
            // Kunci input agar tidak spam selama request berjalan
            messageInput.disabled = true;
            sendBtn.disabled = true;
            btnText.innerText = 'Meracik jawaban...';

            // Tampilkan animasi loading bubble AI
            const loadingBubbleId = appendLoadingBubble();

            try {
                const response = await fetch("{{ route('beauty.chat.send') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ message: message })
                });

                // Hapus bubble animasi loading sebelum menampilkan respons teks
                removeLoadingBubble(loadingBubbleId);

                const data = await response.json();

                if (data.status === 'success') {
                    appendBubble(data.reply, 'bot');
                } else {
                    // Tangani jika terjadi kendala dari server (membaca data.reply atau data.message)
                    const errorMsg = data.reply || data.message || 'Respons server tidak sesuai.';
                    appendBubble('Maaf, terjadi kendala: ' + errorMsg, 'bot');
                }
            } catch (error) {
                removeLoadingBubble(loadingBubbleId);
                appendBubble('Gagal terhubung ke server atau waktu proses habis.', 'bot');
            } finally {
                // Kembalikan form ke status aktif
                messageInput.disabled = false;
                sendBtn.disabled = false;
                btnText.innerText = 'Kirim';
                messageInput.focus();
            }
        });

        function appendBubble(text, sender) {
            const div = document.createElement('div');
            div.className = sender === 'user' 
                ? 'bg-pink-500 text-white p-3 rounded-2xl max-w-[80%] ml-auto text-sm shadow-sm'
                : 'bg-gray-100 text-gray-800 p-3.5 rounded-2xl max-w-[80%] mr-auto text-sm shadow-sm whitespace-pre-line leading-relaxed';
            div.innerText = text;
            chatBox.appendChild(div);
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        function appendLoadingBubble() {
            const id = 'loading-' + Date.now();
            const div = document.createElement('div');
            div.id = id;
            div.className = 'bg-gray-100 text-gray-500 p-3 rounded-2xl max-w-[45%] mr-auto text-xs shadow-sm flex items-center gap-1.5';
            div.innerHTML = `
                <span>Beauty Butler sedang berpikir</span>
                <span class="inline-flex gap-1 ml-1">
                    <span class="w-1.5 h-1.5 bg-pink-500 rounded-full dot-1"></span>
                    <span class="w-1.5 h-1.5 bg-pink-500 rounded-full dot-2"></span>
                    <span class="w-1.5 h-1.5 bg-pink-500 rounded-full dot-3"></span>
                </span>
            `;
            chatBox.appendChild(div);
            chatBox.scrollTop = chatBox.scrollHeight;
            return id;
        }

        function removeLoadingBubble(id) {
            const element = document.getElementById(id);
            if (element) {
                element.remove();
            }
        }
    </script>
</body>
</html>