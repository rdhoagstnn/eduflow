<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dibagikan ke Saya</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <a href="{{ route('notes.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Catatan saya</a>

            <div class="bg-white shadow sm:rounded-lg divide-y">
                @forelse ($notes as $note)
                    <a href="{{ route('notes.show', $note) }}" class="block p-4 hover:bg-gray-50">
                        <p class="font-medium">{{ $note->judul }}</p>
                        <p class="text-sm text-gray-500">
                            Dari {{ $note->user->name }}
                            · {{ $note->course?->nama_mk ?? 'Tanpa mata kuliah' }}
                            · {{ $note->created_at->format('d M Y') }}
                        </p>
                    </a>
                @empty
                    <p class="p-4 text-gray-500">Belum ada catatan yang dibagikan ke kamu.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>