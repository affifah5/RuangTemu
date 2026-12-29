<x-app-layout>
    @php
        $activeId = $activeSession ? $activeSession->id : null;
    @endphp

    <x-slot name="header">
        <h2 class="text-2xl font-bold text-[#344B3A]">
            Teman Sebaya AI
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            Ruang aman untuk bercerita dan didengarkan.
        </p>
    </x-slot>

    <style>
        .ch-layout { max-width: 1120px; margin: 0 auto; padding: 24px 16px; display: grid; grid-template-columns: 290px minmax(0, 1fr); gap: 20px; align-items: start; }
        .ch-side { display: flex; flex-direction: column; gap: 12px; }
        .ch-new { display: flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 16px; border-radius: 14px; background: #789078; font-size: 14px; font-weight: 600; color: #fff; text-decoration: none; box-shadow: 0 5px 12px rgba(120, 144, 120, .25); transition: background .15s, transform .15s; }
        .ch-new:hover { background: #526B55; transform: translateY(-1px); }
        .ch-toggle { display: none; padding: 11px 16px; border: 1px solid #DCE5D8; border-radius: 14px; background: #fff; font-family: inherit; font-size: 14px; font-weight: 600; color: #344B3A; cursor: pointer; }

        .ch-panel { padding: 14px; border: 1px solid #DCE5D8; border-radius: 18px; background: #fff; box-shadow: 0 4px 14px rgba(53, 69, 54, .045); }
        .ch-panel-title { margin: 2px 8px 10px; font-size: 12px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: #8A968B; }
        .ch-list { display: grid; gap: 4px; max-height: 430px; margin: 0; padding: 0; overflow-y: auto; list-style: none; }
        .ch-item { display: flex; align-items: center; gap: 4px; border-radius: 12px; transition: background .15s; }
        .ch-item:hover { background: #F2F4EE; }
        .ch-item.is-active { background: #E7EDE3; }
        .ch-link { display: flex; flex: 1; flex-direction: column; min-width: 0; padding: 10px 12px; text-decoration: none; }
        .ch-title { overflow: hidden; font-size: 14px; font-weight: 600; color: #344B3A; text-overflow: ellipsis; white-space: nowrap; }
        .ch-time { margin-top: 2px; font-size: 12px; color: #8A8478; }
        .ch-del { display: flex; align-items: center; justify-content: center; flex: none; width: 34px; height: 34px; margin-right: 4px; border: 0; border-radius: 10px; background: transparent; color: #A39D90; cursor: pointer; opacity: 0; transition: opacity .15s, background .15s, color .15s; }
        .ch-item:hover .ch-del, .ch-item.is-active .ch-del, .ch-del:focus-visible { opacity: 1; }
        .ch-del:hover { background: #F5E1DA; color: #A4573D; }
        .ch-del svg { width: 17px; height: 17px; }
        .ch-empty { margin: 4px 8px 6px; font-size: 13px; line-height: 1.6; color: #8A8478; }
        .ch-note { margin: 12px 8px 2px; padding-top: 12px; border-top: 1px solid #EDEFE8; font-size: 12px; line-height: 1.6; color: #8A968B; }
        .is-hidden { display: none; }

        .ch-del-main { margin-left: auto; padding: 8px 14px; border: 1px solid #DDBFB0; border-radius: 10px; background: #fff; font-family: inherit; font-size: 13px; font-weight: 600; color: #A4573D; cursor: pointer; transition: background .15s; }
        .ch-del-main:hover { background: #FAF0E9; }

        @media (hover: none) { .ch-del { opacity: 1; } }
        @media (max-width: 900px) {
            .ch-layout { grid-template-columns: 1fr; padding: 16px 12px; }
            .ch-toggle { display: block; }
            .ch-panel { display: none; }
            .ch-panel.is-open { display: block; }
        }
    </style>

    <div class="ch-layout">

        {{-- Riwayat percakapan --}}
        <aside class="ch-side">
            <a href="{{ route('chat.index') }}" class="ch-new">+ Percakapan baru</a>
            <button type="button" id="historyToggle" class="ch-toggle">Riwayat percakapan</button>

            <div id="historyPanel" class="ch-panel">
                <p class="ch-panel-title">Riwayat</p>

                <ul id="historyList" class="ch-list">
                    @foreach ($sessions as $s)
                        <li class="ch-item {{ $activeId === $s->id ? 'is-active' : '' }}" data-id="{{ $s->id }}">
                            <a href="{{ route('chat.show', $s->id) }}" class="ch-link">
                                <span class="ch-title">{{ $s->title }}</span>
                                <span class="ch-time">{{ $s->updated_at->diffForHumans() }}</span>
                            </a>
                            <button type="button" class="ch-del" data-url="{{ route('chat.destroy', $s->id) }}"
                                    aria-label="Hapus percakapan" title="Hapus">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3"/></svg>
                            </button>
                        </li>
                    @endforeach
                </ul>

                <p id="historyEmpty" class="ch-empty {{ $sessions->isEmpty() ? '' : 'is-hidden' }}">
                    Belum ada riwayat. Percakapanmu akan tersimpan di sini.
                </p>

                <p class="ch-note">
                    Percakapan tersimpan di akunmu. Kamu bisa menghapusnya kapan saja.
                </p>
            </div>
        </aside>

        {{-- Area chat --}}
        <div class="overflow-hidden rounded-2xl border border-[#DCE5D8] bg-white shadow-sm">

            <div class="flex items-center gap-3 border-b border-[#E7EDE3] bg-[#E7EDE3] p-5">
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-[#789078] text-2xl">
                    💚
                </div>
                <div>
                    <h3 class="font-bold text-[#344B3A]">
                        Teman Sebaya AI
                    </h3>
                    <p class="text-sm text-[#526B55]">
                        Siap mendengarkan ceritamu
                    </p>
                </div>

                @if ($activeSession)
                    <button type="button" class="ch-del-main"
                            data-url="{{ route('chat.destroy', $activeSession->id) }}">
                        Hapus percakapan
                    </button>
                @endif
            </div>

            <div id="chatMessages"
                 aria-live="polite"
                 class="h-[420px] space-y-4 overflow-y-auto bg-[#F7F6F0] p-5">

                @forelse ($messages as $m)
                    @if ($m['role'] === 'user')
                        <div class="ml-auto max-w-[85%] whitespace-pre-wrap break-words rounded-2xl rounded-tr-sm bg-[#789078] p-4 text-sm leading-6 text-white">{{ $m['content'] }}</div>
                    @else
                        <div class="max-w-[85%] whitespace-pre-wrap break-words rounded-2xl rounded-tl-sm bg-white p-4 text-sm leading-6 text-gray-700 shadow-sm">{{ $m['content'] }}</div>
                    @endif
                @empty
                    <div class="max-w-[85%] rounded-2xl rounded-tl-sm bg-white p-4 text-sm leading-6 text-gray-700 shadow-sm">
                        Hai, selamat datang di Ruang Temu! 💚
                        Kamu boleh cerita tentang apa pun yang sedang kamu
                        rasakan. Aku siap mendengarkan tanpa menghakimi.
                        Apa yang sedang kamu pikirkan hari ini?
                    </div>
                @endforelse
            </div>

            <div id="chatError"
                 role="alert"
                 class="hidden px-5 pt-3 text-sm text-red-600">
            </div>

            <form id="chatForm"
                  class="border-t border-gray-100 bg-white p-4">

                <div class="flex items-end gap-3">
                    <textarea
                        id="chatInput"
                        rows="2"
                        maxlength="4000"
                        required
                        placeholder="Ceritakan apa yang kamu rasakan..."
                        class="min-w-0 flex-1 resize-none rounded-xl border border-[#DCE5D8] bg-[#F7F6F0] p-3 text-sm focus:border-[#789078] focus:ring-[#789078]"
                    ></textarea>

                    <button
                        id="sendButton"
                        type="submit"
                        class="rounded-xl bg-[#789078] px-5 py-3 font-semibold text-white transition hover:bg-[#526B55] disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        Kirim
                    </button>
                </div>

                <p class="mt-3 text-xs leading-5 text-gray-500">
                    Teman Sebaya AI memberikan dukungan awal, bukan
                    pengganti psikolog atau tenaga profesional.
                </p>
            </form>
        </div>
    </div>

    <script>
        const chatForm = document.getElementById('chatForm');
        const chatInput = document.getElementById('chatInput');
        const chatMessages = document.getElementById('chatMessages');
        const chatError = document.getElementById('chatError');
        const sendButton = document.getElementById('sendButton');
        const historyList = document.getElementById('historyList');
        const historyEmpty = document.getElementById('historyEmpty');

        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        const chatBase = @json(url('/pendamping-ai'));
        const chatIndexUrl = @json(route('chat.index'));

        // Percakapan yang sedang dibuka (null = percakapan baru).
        let sessionId = @json($activeId);

        // Isi percakapan yang dimuat dari database.
        const conversation = @json($messages);

        const trashIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3"/></svg>';

        function addMessage(content, sender) {
            const bubble = document.createElement('div');

            bubble.className = sender === 'user'
                ? 'ml-auto max-w-[85%] whitespace-pre-wrap break-words rounded-2xl rounded-tr-sm bg-[#789078] p-4 text-sm leading-6 text-white'
                : 'max-w-[85%] whitespace-pre-wrap break-words rounded-2xl rounded-tl-sm bg-white p-4 text-sm leading-6 text-gray-700 shadow-sm';

            // Gunakan textContent agar teks pengguna tidak dianggap HTML.
            bubble.textContent = content;

            chatMessages.appendChild(bubble);
            chatMessages.scrollTop = chatMessages.scrollHeight;

            return bubble;
        }

        function showCrisisNote() {
            addMessage(
                'Kami peduli padamu. Kalau kamu merasa tidak aman atau ingin menyakiti diri sendiri, segera hubungi orang tepercaya atau layanan darurat setempat. Kamu juga bisa membuat jadwal temu dengan peer counselor di menu Konseling.',
                'assistant'
            );
        }

        // Tambah / perbarui item di daftar riwayat tanpa memuat ulang halaman.
        function upsertHistoryItem(id, firstMessage) {
            historyEmpty.classList.add('is-hidden');

            let item = historyList.querySelector('[data-id="' + id + '"]');

            if (!item) {
                item = document.createElement('li');
                item.className = 'ch-item';
                item.dataset.id = id;

                const link = document.createElement('a');
                link.className = 'ch-link';
                link.href = chatBase + '/' + id;

                const title = document.createElement('span');
                title.className = 'ch-title';
                title.textContent = firstMessage.length > 40
                    ? firstMessage.slice(0, 40) + '…'
                    : firstMessage;

                const time = document.createElement('span');
                time.className = 'ch-time';

                link.append(title, time);

                const del = document.createElement('button');
                del.type = 'button';
                del.className = 'ch-del';
                del.dataset.url = chatBase + '/' + id;
                del.setAttribute('aria-label', 'Hapus percakapan');
                del.title = 'Hapus';
                del.innerHTML = trashIcon;

                item.append(link, del);
            }

            item.querySelector('.ch-time').textContent = 'Baru saja';
            historyList.prepend(item);

            historyList.querySelectorAll('.ch-item').forEach(function (el) {
                el.classList.toggle('is-active', el === item);
            });
        }

        async function deleteChat(button) {
            const ok = confirm(
                'Hapus percakapan ini? Seluruh pesan di dalamnya akan dihapus dan tidak dapat dikembalikan.'
            );
            if (!ok) return;

            const url = button.dataset.url;
            const id = url.split('/').pop();

            button.disabled = true;

            try {
                const response = await fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });

                if (!response.ok) throw new Error('gagal');

                // Jika yang dihapus adalah percakapan yang sedang dibuka,
                // kembali ke percakapan baru.
                if (String(sessionId) === String(id)) {
                    window.location.href = chatIndexUrl;
                    return;
                }

                const item = historyList.querySelector('[data-id="' + id + '"]');
                if (item) item.remove();

                if (!historyList.children.length) {
                    historyEmpty.classList.remove('is-hidden');
                }
            } catch (error) {
                button.disabled = false;
                alert('Percakapan belum berhasil dihapus. Silakan coba lagi.');
            }
        }

        // Tombol hapus (di daftar riwayat dan di header chat).
        document.addEventListener('click', function (event) {
            const button = event.target.closest('.ch-del, .ch-del-main');
            if (button) {
                event.preventDefault();
                deleteChat(button);
            }
        });

        // Tombol riwayat di layar kecil.
        document.getElementById('historyToggle').addEventListener('click', function () {
            document.getElementById('historyPanel').classList.toggle('is-open');
        });

        chatMessages.scrollTop = chatMessages.scrollHeight;

        chatForm.addEventListener('submit', async function (event) {
            event.preventDefault();

            const message = chatInput.value.trim();

            if (!message || sendButton.disabled) return;

            chatError.textContent = '';
            chatError.classList.add('hidden');

            conversation.push({
                role: 'user',
                content: message
            });

            addMessage(message, 'user');

            chatInput.value = '';
            sendButton.disabled = true;
            sendButton.textContent = '...';

            const loading = addMessage(
                'Teman Sebaya AI sedang menyiapkan jawaban...',
                'assistant'
            );

            try {
                const response = await fetch(
                    @json(route('chat.send')),
                    {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            // Kirim maksimal 10 pesan terakhir.
                            messages: conversation.slice(-10),
                            session_id: sessionId
                        })
                    }
                );

                const data = await response.json().catch(function () { return {}; });

                loading.remove();

                // Server sudah menyimpan pesan, jadi catat percakapannya
                // di riwayat walaupun balasan AI gagal.
                if (data.session_id) {
                    const isNew = !sessionId;
                    sessionId = data.session_id;

                    if (isNew) {
                        history.replaceState(null, '', chatBase + '/' + sessionId);
                    }

                    upsertHistoryItem(sessionId, message);
                }

                if (!response.ok) {
                    if (data.is_crisis) showCrisisNote();

                    throw new Error(
                        data.error || 'Pesan belum berhasil dikirim.'
                    );
                }

                conversation.push({
                    role: 'assistant',
                    content: data.reply
                });

                addMessage(data.reply, 'assistant');

                if (data.is_crisis) showCrisisNote();

            } catch (error) {
                chatError.textContent =
                    error.message || 'Terjadi kesalahan. Coba lagi.';
                chatError.classList.remove('hidden');

                       } finally {
                sendButton.disabled = false;
                sendButton.textContent = 'Kirim';
                chatInput.focus();
            }
        });
    </script>
</x-app-layout>