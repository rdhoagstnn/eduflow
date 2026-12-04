<x-app-layout>
    <x-slot name="dockKiri">
        <button type="button" class="dock-item" :class="{ 'active': jadwalOpen }"
            @click="jadwalOpen = !jadwalOpen; if (window.innerWidth < 768) catatanOpen = false">
            <span class="dock-dot"></span> Jadwal
        </button>
    </x-slot>

    <x-slot name="dockKanan">
        <button type="button" class="dock-item" :class="{ 'active': catatanOpen }"
            @click="catatanOpen = !catatanOpen; if (window.innerWidth < 768) jadwalOpen = false">
            <span class="dock-dot"></span> Catatan
        </button>
    </x-slot>

        <div class="ws-layout">
        {{-- Panel kiri: Jadwal --}}
<aside class="ws-panel ws-panel-left" :class="{ 'open': jadwalOpen }">
    <div class="ws-panel-inner">
        <h3 class="ws-panel-title">Jadwal</h3>

        @php
            $grup = [];

            if ($agenda->has('terlewat')) {
                $grup[] = ['label' => 'Terlewat', 'late' => true, 'tanggal' => null, 'items' => $agenda['terlewat']];
            }

            for ($d = 0; $d < 14; $d++) {
                $tgl = $mulai->copy()->addDays($d);
                $awalan = $d === 0 ? 'Hari ini · ' : ($d === 1 ? 'Besok · ' : '');

                $grup[] = [
                    'label' => $awalan.$tgl->locale('id')->translatedFormat('D, d M'),
                    'late' => false,
                    'tanggal' => $tgl->toDateString(),
                    'items' => $agenda->get($tgl->toDateString(), collect()),
                ];
            }
        @endphp

        @foreach ($grup as $g)
            <div class="ag-day" x-data="{ buka: false }">
                @if ($g['tanggal'])
                    <button type="button" class="ag-day-title ag-day-btn" @click="buka = !buka">
                        <span>{{ $g['label'] }}</span>
                        <span class="ag-plus" x-text="buka ? '−' : '+'">+</span>
                    </button>
                @else
                    <p class="ag-day-title late">{{ $g['label'] }}</p>
                @endif

                @foreach ($g['items'] as $item)
                    <div class="ag-item">
                        <p class="ag-item-title">{{ $item['judul'] }}</p>
                        <p class="ws-item-meta">
                            <span class="ag-tag">{{ $item['jenis'] }}</span>
                            @if ($item['ket']) · {{ $item['ket'] }} @endif
                            @if ($item['jam']) · {{ $item['waktu']->format('H:i') }} @endif
                            @if ($g['late']) · {{ $item['waktu']->format('d M') }} @endif
                        </p>
                    </div>
                @endforeach

                @if ($g['items']->isEmpty())
                    <p class="ws-empty">Belum ada jadwal</p>
                @endif

                @if ($g['tanggal'])
                    <form method="POST" action="{{ route('workspaces.cards.store', $workspace) }}" class="ag-form" x-show="buka" x-transition style="display: none;">
                        @csrf
                        <input type="hidden" name="tenggat" value="{{ $g['tanggal'] }}">

                        <input type="text" name="judul" placeholder="Judul kartu" required maxlength="150" class="rounded-md">

                        <select name="penanggung_jawab_id" class="rounded-md">
                            <option value="">Penanggung jawab</option>
                            @foreach ($workspace->members as $anggota)
                                <option value="{{ $anggota->id }}">{{ $anggota->name }}</option>
                            @endforeach
                        </select>

                        <x-primary-button>Tambah kartu</x-primary-button>
                    </form>
                @endif
            </div>
        @endforeach
    </div>
</aside>

        {{-- Tengah: board --}}
        <section class="ws-board" x-data="{ anggotaOpen: {{ $errors->has('email') ? 'true' : 'false' }} }">
            <div class="ws-board-head">
                <h2 class="ws-board-title">{{ $workspace->nama }}</h2>
                <span class="ws-meta">
                    {{ $workspace->course?->nama_mk ?? 'Tanpa mata kuliah' }}
                    · Ketua: {{ $workspace->ketua->name }}
                </span>
                <div class="ws-head-actions">
                    <button type="button" class="ws-chip" @click="anggotaOpen = !anggotaOpen">
                        Anggota ({{ $workspace->members->count() }})
                    </button>
                </div>
            </div>

            @if (session('status'))
                <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif

            {{-- Anggota (bisa dibuka-tutup) --}}
            <div class="ws-card" x-show="anggotaOpen" x-transition style="display: none;">
                <h3 class="ws-panel-title">Anggota</h3>

                @foreach ($workspace->members as $member)
                    <div class="ws-member">
                        <span>
                            {{ $member->name }}
                            <span class="ws-meta">({{ $member->email }})</span>
                            @if ($member->id === $workspace->ketua_id)
                                <span class="ws-tag">Ketua</span>
                            @endif
                        </span>

                        @if ($isKetua && $member->id !== $workspace->ketua_id)
                            <form method="POST" action="{{ route('workspaces.members.destroy', [$workspace, $member]) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn-link danger">Keluarkan</button>
                            </form>
                        @endif
                    </div>
                @endforeach

                @if ($isKetua)
                    <form method="POST" action="{{ route('workspaces.members.store', $workspace) }}" class="ws-addbar" style="margin-top: 0.75rem;">
                        @csrf
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email anggota baru" class="ws-grow rounded-md">
                        <x-primary-button>Undang</x-primary-button>
                    </form>

                    @error('email')
                        <p class="ws-error" style="margin-top: 0.4rem;">{{ $message }}</p>
                    @enderror

                    <form method="POST" action="{{ route('workspaces.destroy', $workspace) }}" style="margin-top: 1rem;">
                        @csrf
                        @method('DELETE')
                        <button class="btn-link danger">Hapus workspace</button>
                    </form>
                @endif
            </div>


            @error('judul')
                <p class="ws-error">{{ $message }}</p>
            @enderror
            @error('penanggung_jawab_id')
                <p class="ws-error">{{ $message }}</p>
            @enderror
            @error('tenggat')
                <p class="ws-error">{{ $message }}</p>
            @enderror

            {{-- Kolom kanban --}}
            @php
                $daftarKolom = \App\Models\KanbanCard::KOLOM;
            @endphp

            <div class="ws-lists">
                @foreach ($daftarKolom as $i => $kolom)
                    @php
                        $sebelumnya = $daftarKolom[$i - 1] ?? null;
                        $berikutnya = $daftarKolom[$i + 1] ?? null;
                        $kartuKolom = $workspace->cards->where('kolom', $kolom);
                    @endphp

                    <div class="ws-list">
                        <h3 class="ws-list-title">
                            {{ $kolom }} <span class="ws-meta">({{ $kartuKolom->count() }})</span>
                        </h3>

                        <div class="ws-list-body" data-kolom="{{ $kolom }}">
                            @forelse ($kartuKolom as $card)
                                <div class="ws-item" data-move-url="{{ route('workspaces.cards.move', [$workspace, $card]) }}">
                                    <p class="ws-item-title">{{ $card->judul }}</p>

                                    <p class="ws-item-meta">
                                        {{ $card->penanggungJawab?->name ?? 'Belum ada penanggung jawab' }}
                                        @if ($card->tenggat)
                                            · <span class="{{ $card->tenggat->copy()->endOfDay()->isPast() && $kolom !== 'Done' ? 'late' : '' }}">{{ $card->tenggat->format('d M Y') }}</span>
                                        @endif
                                    </p>

                                    <div class="ws-actions">
                                        <div class="ws-actions-group">
                                            @if ($sebelumnya)
                                                <form method="POST" action="{{ route('workspaces.cards.move', [$workspace, $card]) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="kolom" value="{{ $sebelumnya }}">
                                                    <button class="btn-link">&larr; {{ $sebelumnya }}</button>
                                                </form>
                                            @endif

                                            @if ($berikutnya)
                                                <form method="POST" action="{{ route('workspaces.cards.move', [$workspace, $card]) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="kolom" value="{{ $berikutnya }}">
                                                    <button class="btn-link">{{ $berikutnya }} &rarr;</button>
                                                </form>
                                            @endif
                                        </div>

                                        <form method="POST" action="{{ route('workspaces.cards.destroy', [$workspace, $card]) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn-link danger">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <p class="ws-empty">Kosong</p>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Panel kanan: Catatan --}}
{{-- Panel kanan: Catatan --}}
<aside class="ws-panel ws-panel-right" :class="{ 'open': catatanOpen }">
    <div class="ws-panel-inner">
        <h3 class="ws-panel-title">Catatan</h3>

        <form method="POST" action="{{ route('notes.store') }}" enctype="multipart/form-data" class="note-quick">
            @csrf
            <input type="hidden" name="kembali" value="1">

            <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Judul catatan" required maxlength="150" class="rounded-md">

            <select name="course_id" class="rounded-md">
                <option value="">Tanpa mata kuliah</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>{{ $course->nama_mk }}</option>
                @endforeach
            </select>

            <textarea name="isi" rows="3" placeholder="Tulis cepat..." class="rounded-md">{{ old('isi') }}</textarea>

            <input type="file" name="lampiran[]" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip">
            <p class="ws-meta">Lampiran opsional: maksimal 5 berkas, 10 MB per berkas.</p>

            @php
                $errLampiran = collect($errors->get('lampiran'))
                    ->merge(collect($errors->get('lampiran.*'))->flatten())
                    ->unique();
            @endphp
            @foreach ($errLampiran as $pesan)
                <p class="ws-error">{{ $pesan }}</p>
            @endforeach

            <x-primary-button>Simpan</x-primary-button>
        </form>

        <div class="note-list">
            @forelse ($notes as $note)
                <details class="note-item">
                    <summary>
                        <span class="note-title">{{ $note->judul }}</span>
                        <span class="ws-item-meta">
                            {{ $note->course?->nama_mk ?? 'Tanpa mata kuliah' }} · {{ $note->akses }}
                            @if ($note->attachments->isNotEmpty()) · {{ $note->attachments->count() }} lampiran @endif
                        </span>
                    </summary>

                    <div class="note-body">{{ Str::limit($note->isi, 500) }}</div>

                    @foreach ($note->attachments as $lampiran)
                        <p class="ws-item-meta">
                            Lampiran: {{ $lampiran->nama_asli }}
                            ({{ $lampiran->ukuran >= 1048576 ? round($lampiran->ukuran / 1048576, 1).' MB' : round($lampiran->ukuran / 1024).' KB' }})
                        </p>
                    @endforeach

                    <a href="{{ route('notes.show', $note) }}" class="btn-link">Buka penuh &rarr;</a>
                </details>
            @empty
                <p class="ws-empty">Belum ada catatan.</p>
            @endforelse

            <a href="{{ route('notes.index') }}" class="btn-link" style="display: inline-block; margin-top: 0.75rem;">Semua catatan &rarr;</a>
        </div>
    </div>
</aside>
</div>
</x-app-layout>