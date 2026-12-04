<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    @php
        $label = function ($tgl) use ($hariIni) {
            if ($tgl->lt($hariIni)) {
                return 'terlewat';
            }
            if ($tgl->isSameDay($hariIni)) {
                return 'hari ini';
            }
            if ($tgl->isSameDay($hariIni->copy()->addDay())) {
                return 'besok';
            }
            return $tgl->locale('id')->translatedFormat('d M');
        };
    @endphp

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif

            @if ($reminders->isNotEmpty())
                <div class="bg-amber-50 border border-amber-200 sm:rounded-lg p-4 space-y-2">
                    <h3 class="font-medium text-amber-800">Pengingat</h3>

                    @foreach ($reminders as $card)
                        <p class="text-sm text-amber-900">
                            <span class="font-medium">{{ $card->judul }}</span>
                            ({{ $card->workspace->nama }}) · tenggat {{ $label($card->tenggat) }}
                        </p>
                    @endforeach
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white p-4 shadow sm:rounded-lg">
                    <p class="text-sm text-gray-500">Belum selesai</p>
                    <p class="text-2xl font-semibold">{{ $stats['belum'] }}</p>
                </div>
                <div class="bg-white p-4 shadow sm:rounded-lg">
                    <p class="text-sm text-gray-500">Lewat tenggat</p>
                    <p class="text-2xl font-semibold text-red-600">{{ $stats['lewat'] }}</p>
                </div>
                <div class="bg-white p-4 shadow sm:rounded-lg">
                    <p class="text-sm text-gray-500">Selesai</p>
                    <p class="text-2xl font-semibold text-green-600">{{ $stats['selesai'] }}</p>
                </div>
            </div>

            <div class="bg-white shadow sm:rounded-lg">
                <div class="p-4 border-b">
                    <h3 class="font-medium">Deadline terdekat</h3>
                </div>

                <div class="divide-y">
                    @forelse ($upcoming as $card)
                        <a href="{{ route('workspaces.show', $card->workspace_id) }}" class="block p-4 hover:bg-gray-50">
                            <p class="font-medium">{{ $card->judul }}</p>
                            <p class="text-sm {{ $card->tenggat->lt($hariIni) ? 'text-red-600' : 'text-gray-500' }}">
                                {{ $card->workspace->nama }} · {{ $label($card->tenggat) }}
                            </p>
                        </a>
                    @empty
                        <p class="p-4 text-gray-500">Tidak ada deadline. Santai dulu!</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white shadow sm:rounded-lg">
                <div class="p-4 border-b">
                    <h3 class="font-medium">Mata Kuliah</h3>
                </div>

                <form method="POST" action="{{ route('courses.store') }}" class="flex gap-3 p-4">
                    @csrf
                    <input type="text" name="nama_mk" value="{{ old('nama_mk') }}" placeholder="Nama mata kuliah" required maxlength="100" class="flex-1 border-gray-300 rounded-md">
                    <x-primary-button>Tambah</x-primary-button>
                </form>

                @error('nama_mk')
                    <p class="px-4 pb-3 text-sm text-red-600">{{ $message }}</p>
                @enderror

                <div class="divide-y">
                    @forelse ($courses as $course)
                        <div class="flex items-center justify-between p-4">
                            <span>{{ $course->nama_mk }}</span>

                            <form method="POST" action="{{ route('courses.destroy', $course) }}">
                                @csrf
                                @method('DELETE')
                                <button class="text-sm text-red-600 hover:underline">Hapus</button>
                            </form>
                        </div>
                    @empty
                        <p class="p-4 text-gray-500">Belum ada mata kuliah.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>