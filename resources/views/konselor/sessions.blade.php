<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Sesi Konseling Saya</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4">
            <div class="bg-white border rounded-lg divide-y">
                @forelse ($sessions as $s)
                    <div class="p-3 flex justify-between items-center">
                        <div>
                            <p class="font-medium">{{ $s->user->name }}: {{ $s->topic }}</p>
                            <p class="text-xs text-gray-500">{{ $s->scheduled_at->translatedFormat('d M Y H:i') }} · {{ $s->status }}</p>
                        </div>
                        @if ($s->status === 'pending')
                            <form method="POST" action="{{ route('konselor.sessions.confirm', $s) }}">
                                @csrf
                                @method('PATCH')
                                <button class="text-sm bg-indigo-600 text-white px-3 py-1 rounded">Konfirmasi</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="p-3 text-gray-500">Belum ada sesi.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>