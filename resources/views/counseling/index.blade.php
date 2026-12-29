<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.15em] text-[#788B70]">
                RUANG TEMU
            </p>
            <h2 class="mt-2 text-2xl font-bold text-[#65503B]">
                Konseling Sebaya
            </h2>
            <p class="mt-2 text-sm text-[#777064]">
                Buat jadwal temu untuk didengarkan langsung oleh peer counselor.
            </p>
        </div>
    </x-slot>

    <style>
        .bk-wrap { max-width: 760px; margin: 0 auto; padding: 28px 16px 8px; display: grid; gap: 24px; }
        .bk-card { background: #fff; border: 1px solid #E1E5D9; border-radius: 20px; padding: 26px; box-shadow: 0 5px 18px rgba(53, 69, 54, 0.05); }
        .bk-title { margin: 0; font-size: 19px; font-weight: 700; color: #65503B; }
        .bk-sub { margin: 6px 0 4px; font-size: 14px; line-height: 1.6; color: #777064; }

        .bk-alert { padding: 12px 16px; border-radius: 14px; font-size: 14px; line-height: 1.5; }
        .bk-alert-ok { background: #E9EDE4; border: 1px solid #C9D4C1; color: #4F6348; }
        .bk-alert-info { background: #F6F3EB; border: 1px solid #E5DFD0; color: #6B6254; }

        .bk-field { margin-top: 18px; }
        .bk-label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 600; color: #65503B; }
        .bk-input { width: 100%; padding: 12px 14px; border: 1px solid #DCE5D8; border-radius: 12px; background: #F7F6F0; font-family: inherit; font-size: 15px; color: #354536; transition: border-color .15s, box-shadow .15s; }
        .bk-input::placeholder { color: #A39D90; }
        .bk-input:focus { outline: none; border-color: #788B70; box-shadow: 0 0 0 3px rgba(120, 139, 112, 0.2); }
        .bk-input.is-invalid { border-color: #D9A592; }
        .bk-error { margin: 6px 0 0; font-size: 13px; color: #B4452F; }

        .bk-btn { margin-top: 22px; padding: 12px 22px; border: 0; border-radius: 12px; background: #788B70; font-family: inherit; font-size: 15px; font-weight: 600; color: #fff; cursor: pointer; box-shadow: 0 5px 12px rgba(120, 139, 112, 0.25); transition: background .15s, transform .15s; }
        .bk-btn:hover { background: #65785E; transform: translateY(-1px); }
        .bk-btn:disabled { opacity: .5; cursor: not-allowed; transform: none; }

        .bk-item { display: flex; align-items: flex-start; justify-content: space-between; gap: 14px; padding: 16px 0; border-top: 1px solid #EDEFE8; }
        .bk-item:first-child { border-top: 0; padding-top: 4px; }
        .bk-item-topic { margin: 0; font-size: 15px; font-weight: 600; color: #354536; }
        .bk-item-meta { margin: 4px 0 0; font-size: 13px; color: #777064; }
        .bk-badge { flex: none; padding: 5px 12px; border-radius: 999px; font-size: 12px; font-weight: 600; white-space: nowrap; }
        .bk-badge-pending { background: #F6ECD9; color: #8A6A2E; }
        .bk-badge-confirmed { background: #E1EBDA; color: #4F6348; }
        .bk-badge-done { background: #E6E9EE; color: #4A5565; }
        .bk-badge-cancelled { background: #F5E1DA; color: #8B4D36; }
        .bk-empty { margin: 0; padding: 8px 0 4px; font-size: 14px; color: #777064; }

        .bk-modal { position: fixed; inset: 0; z-index: 100; display: flex; align-items: center; justify-content: center; padding: 20px; background: rgba(53, 69, 54, 0.45); animation: bkFade .2s ease-out; }
        .bk-modal.is-hidden { display: none; }
        .bk-modal-box { width: 100%; max-width: 380px; padding: 32px 28px 26px; border-radius: 24px; background: #fff; text-align: center; box-shadow: 0 20px 50px rgba(53, 69, 54, 0.25); animation: bkPop .25s ease-out; }
        .bk-modal-icon { display: flex; align-items: center; justify-content: center; width: 64px; height: 64px; margin: 0 auto 16px; border-radius: 50%; background: #E9EDE4; font-size: 30px; font-weight: 700; color: #788B70; }
        .bk-modal-title { margin: 0; font-size: 20px; font-weight: 700; color: #65503B; }
        .bk-modal-text { margin: 10px 0 0; font-size: 14px; line-height: 1.65; color: #777064; }
        .bk-modal-btn { width: 100%; margin-top: 22px; }
        @keyframes bkFade { from { opacity: 0; } to { opacity: 1; } }
        @keyframes bkPop { from { opacity: 0; transform: translateY(10px) scale(.96); } to { opacity: 1; transform: none; } }

        @media (max-width: 520px) {
            .bk-card { padding: 20px 16px; }
            .bk-item { flex-direction: column; gap: 8px; }
        }
    </style>

    @php
        $statusLabel = [
            'pending'   => 'Menunggu konfirmasi',
            'confirmed' => 'Dikonfirmasi',
            'done'      => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];
    @endphp

    <div class="bk-wrap">

        {{-- Form booking --}}
        <section class="bk-card">
            <h3 class="bk-title">Buat jadwal temu</h3>
            <p class="bk-sub">
                Tulis topik singkat dan tentukan jadwal. Peer counselor akan
                mengonfirmasi permintaanmu.
            </p>


            <form method="POST" action="{{ route('counseling.store') }}">
                @csrf

                <div class="bk-field">
                    <label class="bk-label" for="topic">Topik singkat</label>
                    <input id="topic" name="topic" type="text" maxlength="255"
                           class="bk-input @error('topic') is-invalid @enderror"
                           value="{{ old('topic') }}"
                           placeholder="Contoh: kesulitan mengatur waktu kuliah" required>
                    @error('topic')
                        <p class="bk-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="bk-field">
                    <label class="bk-label" for="scheduled_at">Tanggal dan jam</label>
                    <input id="scheduled_at" name="scheduled_at" type="datetime-local"
                           class="bk-input @error('scheduled_at') is-invalid @enderror"
                           value="{{ old('scheduled_at') }}"
                           min="{{ now()->addHour()->format('Y-m-d\TH:i') }}" required>
                    @error('scheduled_at')
                        <p class="bk-error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="bk-btn">
                    Buat jadwal
                </button>
            </form>
        </section>

        {{-- Daftar sesi milik mahasiswa --}}
        <section class="bk-card">
            <h3 class="bk-title">Jadwal konselingmu</h3>
            <p class="bk-sub" style="margin-bottom: 14px;">Pantau status permintaan sesi di sini.</p>

            @forelse ($sessions as $s)
                <div class="bk-item">
                    <div>
                        <p class="bk-item-topic">{{ $s->topic }}</p>
                        <p class="bk-item-meta">
                            {{ $s->counselor ? 'Konselor: ' . $s->counselor->name : 'Menunggu konselor' }}
                            · {{ $s->scheduled_at->translatedFormat('l, d M Y · H:i') }}
                        </p>
                    </div>
                    <span class="bk-badge bk-badge-{{ $s->status }}">
                        {{ $statusLabel[$s->status] ?? ucfirst($s->status) }}
                    </span>
                </div>
            @empty
                <p class="bk-empty">Belum ada jadwal. Buat jadwal pertamamu lewat form di atas.</p>
            @endforelse
        </section>
    </div>

    {{-- Popup notifikasi: tampil sekali setelah jadwal berhasil dibuat --}}
    @if (session('success'))
        <div id="successModal" class="bk-modal" role="dialog" aria-modal="true" aria-labelledby="successTitle">
            <div class="bk-modal-box">
                <div class="bk-modal-icon" aria-hidden="true">✓</div>
                <h3 id="successTitle" class="bk-modal-title">Jadwal berhasil dibuat</h3>
                <p class="bk-modal-text">
                    Tunggu konfirmasi dari konselor ya. Kamu bisa memantau
                    statusnya di bagian "Jadwal konselingmu".
                </p>
                <button type="button" id="successClose" class="bk-btn bk-modal-btn">Oke</button>
            </div>
        </div>

        <script>
            (function () {
                var modal = document.getElementById('successModal');
                var closeBtn = document.getElementById('successClose');

                function closeModal() {
                    modal.classList.add('is-hidden');
                    document.removeEventListener('keydown', onKey);
                }
                function onKey(e) {
                    if (e.key === 'Escape') closeModal();
                }

                closeBtn.addEventListener('click', closeModal);
                modal.addEventListener('click', function (e) {
                    if (e.target === modal) closeModal();
                });
                document.addEventListener('keydown', onKey);
                closeBtn.focus();
            })();
        </script>
    @endif
</x-app-layout>