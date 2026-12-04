<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Workspace;
use Illuminate\Validation\Rule;

class WorkspaceController extends Controller
{
    public function index(Request $request)
{
    $user = $request->user();

    $workspaces = $user->workspaces()
        ->with('course')
        ->withCount('members')
        ->latest('workspaces.created_at')
        ->get();

    $courses = $user->courses()->orderBy('nama_mk')->get();

    return view('workspaces.index', compact('workspaces', 'courses'));
}

public function store(Request $request)
{
    $data = $request->validate([
        'nama' => 'required|string|max:100',
        'course_id' => ['nullable', Rule::exists('courses', 'id')->where('user_id', $request->user()->id)],
    ]);

    $workspace = Workspace::create([
        'ketua_id' => $request->user()->id,
        'nama' => $data['nama'],
        'course_id' => $data['course_id'] ?? null,
    ]);

    $workspace->members()->attach($request->user()->id);

    return redirect()->route('workspaces.show', $workspace)->with('status', 'Workspace dibuat.');
}

public function show(Request $request, Workspace $workspace)
{
    abort_unless($workspace->hasMember($request->user()), 403);

    $workspace->load(['ketua', 'course', 'members', 'cards.penanggungJawab']);

    $isKetua = (int) $workspace->ketua_id === (int) $request->user()->id;

    // Agenda: kartu workspace ini, 14 hari ke depan ditambah yang terlewat
    $mulai = now()->startOfDay();
    $akhir = now()->addDays(13)->endOfDay();

    $agenda = $workspace->cards
        ->filter(fn ($card) => $card->tenggat && $card->kolom !== 'Done' && $card->tenggat->lte($akhir))
        ->map(fn ($card) => [
            'judul' => $card->judul,
            'waktu' => $card->tenggat,
            'jam' => false,
            'jenis' => 'Kartu',
            'ket' => $card->penanggungJawab?->name,
        ])
        ->sortBy('waktu')
        ->groupBy(fn ($item) => $item['waktu']->copy()->endOfDay()->lt($mulai)
            ? 'terlewat'
            : $item['waktu']->toDateString());

    $notes = $request->user()->notes()->with(['course', 'attachments'])->latest()->take(20)->get();
    $courses = $request->user()->courses()->orderBy('nama_mk')->get();

    return view('workspaces.show', compact('workspace', 'isKetua', 'agenda', 'mulai', 'notes', 'courses'));
}

public function destroy(Request $request, Workspace $workspace)
{
    abort_if((int) $workspace->ketua_id !== (int) $request->user()->id, 403);

    $workspace->delete();

    return redirect()->route('workspaces.index')->with('status', 'Workspace dihapus.');
}
}
