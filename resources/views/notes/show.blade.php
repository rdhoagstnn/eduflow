<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $note->judul }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif

            <div class="bg-white p-6 shadow sm:rounded-lg space-y-4">
                <p class="text-sm text-gray-500">
                    {{ $note->course?->nama_mk ?? 'Tanpa mata kuliah' }}
                    · {{ $note->akses }}
                    · {{ $note->created_at->format('d M Y, H:i') }}
                    @if ($note->attachments_count) · {{ $note->attachments_count }} lampiran @endif
                </p>
                <div class="whitespace-pre-line">{{ $note->isi }}</div>
            </div>
            @if ($note->attachments->isNotEmpty())
    <div class="pt-4 border-t">
        <h3 class="text-sm font-medium text-gray-700 mb-2">Lampiran</h3>
        <ul class="space-y-2">
            @foreach ($note->attachments as $file)
                <li>
                    <a href="{{ route('attachments.show', $file) }}" target="_blank"
                       class="flex items-center justify-between gap-4 p-3 border rounded-lg hover:bg-gray-50">
                        <span class="text-sm text-gray-800 truncate">{{ $file->nama_asli }}</span>
                        <span class="text-xs text-gray-500 shrink-0">{{ number_format($file->ukuran / 1024, 0) }} KB</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
@endif
@if ($isOwner)
    <div class="bg-white p-6 shadow sm:rounded-lg space-y-4">
        <h3 class="font-medium">Bagikan catatan</h3>

        <form method="POST" action="{{ route('notes.shares.store', $note) }}" class="flex gap-3">
            @csrf
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email teman" class="flex-1 border-gray-300 rounded-md">
            <x-primary-button>Bagikan</x-primary-button>
        </form>

        @error('email')
            <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror

        @forelse ($note->shares as $share)
            <div class="flex items-center justify-between text-sm">
                <span>
                    {{ $share->penerima->name }}
                    <span class="text-gray-500">({{ $share->penerima->email }})</span>
                </span>

                <form method="POST" action="{{ route('notes.shares.destroy', [$note, $share]) }}">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-600 hover:underline">Cabut akses</button>
                </form>
            </div>
        @empty
            <p class="text-sm text-gray-500">Belum dibagikan ke siapa pun.</p>
        @endforelse
    </div>
@else
    <p class="text-sm text-gray-500">Dibagikan oleh {{ $note->user->name }}.</p>
@endif

@if ($isOwner)
<div class="flex items-center justify-between">
    <a href="{{ route('notes.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Kembali</a>

    <div class="flex items-center gap-4">
        <a href="{{ route('notes.edit', $note) }}" class="text-sm text-indigo-600 hover:underline">Edit</a>

        <form method="POST" action="{{ route('notes.destroy', $note) }}" onsubmit="return confirm('Hapus catatan ini?')">
            @csrf
            @method('DELETE')
            <button class="text-sm text-red-600 hover:underline">Hapus catatan</button>
        </form>
    </div>
    @endif
</div>
    </div>
</x-app-layout>