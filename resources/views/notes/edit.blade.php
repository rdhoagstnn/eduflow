<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Catatan</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('notes.update', $note) }}" enctype="multipart/form-data" class="bg-white p-4 shadow sm:rounded-lg space-y-3">
                @csrf
                @method('PUT')

                <input type="text" name="judul" value="{{ old('judul', $note->judul) }}" placeholder="Judul catatan" class="w-full border-gray-300 rounded-md">

                <select name="course_id" class="w-full border-gray-300 rounded-md">
                    <option value="">Tanpa mata kuliah</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected(old('course_id', $note->course_id) == $course->id)>{{ $course->nama_mk }}</option>
                    @endforeach
                </select>

                <textarea name="isi" rows="8" placeholder="Isi catatan" class="w-full border-gray-300 rounded-md">{{ old('isi', $note->isi) }}</textarea>

                @if ($sisa > 0)
                    <x-upload-lampiran label="Tambah lampiran" :sisa="$sisa" />
                @else
                    <p class="text-sm text-gray-500">Slot lampiran penuh (5 berkas). Hapus salah satu di bawah untuk menambah yang baru.</p>
                @endif

                @if ($errors->any())
                    <ul class="text-sm text-red-600 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif

                <div class="flex items-center gap-4">
                    <x-primary-button>Simpan perubahan</x-primary-button>
                    <a href="{{ route('notes.show', $note) }}" class="text-sm text-gray-600 hover:underline">Batal</a>
                </div>
            </form>

            @if ($note->attachments->isNotEmpty())
                <div class="bg-white p-4 shadow sm:rounded-lg">
                    <h3 class="text-sm font-medium text-gray-700 mb-2">Lampiran saat ini</h3>
                    <ul class="space-y-2">
                        @foreach ($note->attachments as $file)
                            <li class="flex items-center justify-between gap-4 p-3 border rounded-lg">
                                <a href="{{ route('attachments.show', $file) }}" target="_blank" class="text-sm text-gray-800 truncate hover:underline">{{ $file->nama_asli }}</a>

                                <form method="POST" action="{{ route('attachments.destroy', $file) }}" onsubmit="return confirm('Hapus lampiran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-sm text-red-600 hover:underline">Hapus</button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                    <p class="mt-3 text-xs text-gray-500">Menghapus lampiran memuat ulang halaman, jadi simpan perubahan teks dulu sebelum menghapus.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>