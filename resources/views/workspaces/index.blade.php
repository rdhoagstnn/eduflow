<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Workspace</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('workspaces.store') }}" class="bg-white p-4 shadow sm:rounded-lg space-y-3">
                @csrf
                <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama workspace (misal: Kelompok Web Lanjutan)" class="w-full border-gray-300 rounded-md">

                <select name="course_id" class="w-full border-gray-300 rounded-md">
                    <option value="">Tanpa mata kuliah</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>{{ $course->nama_mk }}</option>
                    @endforeach
                </select>

                @if ($errors->any())
                    <ul class="text-sm text-red-600 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif

                <x-primary-button>Buat workspace</x-primary-button>
            </form>

            <div class="bg-white shadow sm:rounded-lg divide-y">
                @forelse ($workspaces as $workspace)
                    <a href="{{ route('workspaces.show', $workspace) }}" class="block p-4 hover:bg-gray-50">
                        <p class="font-medium">{{ $workspace->nama }}</p>
                        <p class="text-sm text-gray-500">
                            {{ $workspace->course?->nama_mk ?? 'Tanpa mata kuliah' }}
                            · {{ $workspace->members_count }} anggota
                            · {{ $workspace->ketua_id == auth()->id() ? 'Ketua' : 'Anggota' }}
                        </p>
                    </a>
                @empty
                    <p class="p-4 text-gray-500">Belum ada workspace.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>