<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Alert Krisis</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4">
            <div class="bg-white border rounded-lg divide-y">
                @forelse ($alerts as $a)
                    <div class="p-3 flex justify-between items-center">
                        <div>
                            <p class="font-medium">{{ $a->user->name }} ({{ $a->user->nim }})</p>
                            <p class="text-xs text-gray-500">{{ $a->user->jurusan }} · {{ $a->created_at->diffForHumans() }}</p>
                        </div>
                        <form method="POST" action="{{ route('konselor.alerts.handle', $a) }}">
                            @csrf
                            @method('PATCH')
                            <button class="text-sm bg-green-600 text-white px-3 py-1 rounded">Tandai ditangani</button>
                        </form>
                    </div>
                @empty
                    <p class="p-3 text-gray-500">Tidak ada alert.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>