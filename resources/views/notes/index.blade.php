<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Catatan</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif
            <a href="{{ route('notes.shared') }}" class="inline-block text-sm text-indigo-600 hover:underline">Dibagikan ke saya &rarr;</a>

            <form method="POST" action="{{ route('notes.store') }}" enctype="multipart/form-data" class="bg-white p-4 shadow sm:rounded-lg space-y-3">
                @csrf

                <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Judul catatan" class="w-full border-gray-300 rounded-md">

                <select name="course_id" class="w-full border-gray-300 rounded-md">
                    <option value="">Tanpa mata kuliah</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>{{ $course->nama_mk }}</option>
                    @endforeach
                </select>

                <textarea name="isi" rows="5" placeholder="Isi catatan" class="w-full border-gray-300 rounded-md">{{ old('isi') }}</textarea>

                <x-upload-lampiran />

                @if ($errors->any())
                    <ul class="text-sm text-red-600 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif

                <x-primary-button>Simpan</x-primary-button>
            </form>

            <div class="bg-white shadow sm:rounded-lg divide-y">
                @forelse ($notes as $note)
                    <a href="{{ route('notes.show', $note) }}" class="block p-4 hover:bg-gray-50">
                        <p class="font-medium">{{ $note->judul }}</p>
                        <p class="text-sm text-gray-500">
                            {{ $note->course?->nama_mk ?? 'Tanpa mata kuliah' }}
                            · {{ $note->akses }}
                            · {{ $note->created_at->format('d M Y') }}
                            @if ($note->attachments_count) · {{ $note->attachments_count }} lampiran @endif
                        </p>
                    </a>
                @empty
                    <p class="p-4 text-gray-500">Belum ada catatan.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>