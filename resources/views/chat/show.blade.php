<x-app-layout>
<div class="max-w-3xl mx-auto p-4">
    <div id="chat-box" class="h-[60vh] overflow-y-auto border rounded-lg p-4 space-y-3 bg-white">
        @foreach ($session->messages as $m)
            <div class="flex {{ $m->role === 'user' ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-[80%] px-3 py-2 rounded-lg whitespace-pre-line
                    {{ $m->role === 'user' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-800' }}">{{ $m->content }}</div>
            </div>
        @endforeach
    </div>

    <div id="crisis-banner" class="hidden mt-3 p-3 bg-red-50 border border-red-300 rounded text-sm text-red-800">
        Kami peduli padamu. Jika kamu merasa dalam bahaya, segera hubungi orang terdekat atau layanan darurat,
        dan <a href="{{ route('counseling.index') }}" class="underline font-semibold">booking sesi dengan peer counselor</a>.
    </div>

    <form id="chat-form" class="mt-3 flex gap-2">
        <input id="message" type="text" maxlength="2000" required autocomplete="off"
               class="flex-1 border rounded-lg px-3 py-2" placeholder="Ceritakan apa yang kamu rasakan...">
        <button id="send-btn" class="bg-indigo-600 text-white px-4 py-2 rounded-lg">Kirim</button>
    </form>

    <p class="text-xs text-gray-500 mt-2">
        Chatbot ini adalah pendamping awal, bukan pengganti psikolog atau tenaga profesional.
    </p>
</div>

<script>
const box = document.getElementById('chat-box');
const form = document.getElementById('chat-form');
const input = document.getElementById('message');
const btn = document.getElementById('send-btn');

function addBubble(text, role) {
    const wrap = document.createElement('div');
    wrap.className = 'flex ' + (role === 'user' ? 'justify-end' : 'justify-start');
    const b = document.createElement('div');
    b.className = 'max-w-[80%] px-3 py-2 rounded-lg whitespace-pre-line ' +
        (role === 'user' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-800');
    b.textContent = text;
    wrap.appendChild(b);
    box.appendChild(wrap);
    box.scrollTop = box.scrollHeight;
    return b;
}

form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const text = input.value.trim();
    if (!text) return;
    addBubble(text, 'user');
    input.value = '';
    btn.disabled = true;
    const typing = addBubble('Mengetik...', 'assistant');

    try {
        const res = await fetch("{{ route('chat.send', $session) }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ message: text })
        });
        if (!res.ok) throw new Error('HTTP ' + res.status);
        const data = await res.json();
        typing.textContent = data.reply;
        if (data.is_crisis) document.getElementById('crisis-banner').classList.remove('hidden');
    } catch (err) {
        typing.textContent = 'Terjadi kesalahan. Coba lagi ya.';
    } finally {
        btn.disabled = false;
        input.focus();
    }
});
box.scrollTop = box.scrollHeight;
</script>
</x-app-layout>