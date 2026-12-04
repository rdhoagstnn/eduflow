<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\NoteAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class NoteController extends Controller
{
    private const MAKS_LAMPIRAN = 5;

    public function index(Request $request)
    {
        $user = $request->user();

        $notes = $user->notes()->with('course')->withCount('attachments')->latest()->get();
        $courses = $user->courses()->orderBy('nama_mk')->get();

        return view('notes.index', compact('notes', 'courses'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request, self::MAKS_LAMPIRAN);

        $note = $request->user()->notes()->create(Arr::except($data, 'lampiran'));
        $this->simpanLampiran($request, $note);
    
        if ($request->boolean('kembali')) {
    return back()->with('status', 'Catatan disimpan.');
}
        return redirect()->route('notes.show', $note)->with('status', 'Catatan disimpan.');
    }

    public function show(Request $request, Note $note)
{
    abort_unless($note->canBeViewedBy($request->user()), 403);

    $isOwner = (int) $note->user_id === (int) $request->user()->id;

    $note->load([
        'course',
        'user',
        'shares' => fn ($q) => $q->whereNull('dicabut_at')->with('penerima'),
    ]);

    return view('notes.show', compact('note', 'isOwner'));
}

    public function edit(Request $request, Note $note)
    {
        abort_if($note->user_id !== $request->user()->id, 403);

        $note->load('attachments');
        $courses = $request->user()->courses()->orderBy('nama_mk')->get();
        $sisa = max(0, self::MAKS_LAMPIRAN - $note->attachments->count());

        return view('notes.edit', compact('note', 'courses', 'sisa'));
    }

    public function update(Request $request, Note $note)
    {
        abort_if($note->user_id !== $request->user()->id, 403);

        $sisa = max(0, self::MAKS_LAMPIRAN - $note->attachments()->count());
        $data = $this->validasi($request, $sisa);

        $note->update(Arr::except($data, 'lampiran'));
        $this->simpanLampiran($request, $note);

        return redirect()->route('notes.show', $note)->with('status', 'Catatan diperbarui.');
    }

    public function destroy(Request $request, Note $note)
    {
        abort_if($note->user_id !== $request->user()->id, 403);

        Storage::deleteDirectory("lampiran/{$note->id}");
        $note->delete();

        return redirect()->route('notes.index')->with('status', 'Catatan dihapus.');
    }

    public function attachment(Request $request, NoteAttachment $attachment)
{
    abort_unless($attachment->note->canBeViewedBy($request->user()), 403);

    return Storage::response($attachment->path, $attachment->nama_asli);
}

    public function destroyAttachment(Request $request, NoteAttachment $attachment)
    {
        abort_if($attachment->note->user_id !== $request->user()->id, 403);

        Storage::delete($attachment->path);
        $attachment->delete();

        return back()->with('status', 'Lampiran dihapus.');
    }

    private function validasi(Request $request, int $sisa): array
    {
        return $request->validate([
            'judul' => 'required|string|max:150',
            'isi' => 'nullable|string',
            'course_id' => ['nullable', Rule::exists('courses', 'id')->where('user_id', $request->user()->id)],
            'lampiran' => ['nullable', 'array', 'max:' . $sisa],
            'lampiran.*' => ['file', 'max:10240', 'mimes:pdf,jpg,jpeg,png,doc,docx,ppt,pptx,xls,xlsx,zip'],
        ], [
            'lampiran.max' => 'Total lampiran per catatan maksimal ' . self::MAKS_LAMPIRAN . ' berkas.',
            'lampiran.*.uploaded' => 'Lampiran gagal diunggah. Coba lagi dengan berkas lain atau periksa pengaturan upload PHP.',
            'lampiran.*.max' => 'Ukuran tiap lampiran maksimal 10 MB.',
            'lampiran.*.mimes' => 'Format lampiran harus pdf, jpg, png, doc, docx, ppt, pptx, xls, xlsx, atau zip.',
        ]);
    }

    private function simpanLampiran(Request $request, Note $note): void
    {
        foreach ($request->file('lampiran', []) as $file) {
            $note->attachments()->create([
                'nama_asli' => $file->getClientOriginalName(),
                'mime' => $file->getClientMimeType(),
                'ukuran' => $file->getSize(),
                'path' => $file->store("lampiran/{$note->id}"),
            ]);
        }
    }

    public function shared(Request $request)
{
    $notes = Note::with(['user', 'course'])
        ->whereHas('shares', fn ($q) => $q
            ->where('penerima_id', $request->user()->id)
            ->whereNull('dicabut_at'))
        ->latest()
        ->get();

    return view('notes.shared', compact('notes'));
}
}