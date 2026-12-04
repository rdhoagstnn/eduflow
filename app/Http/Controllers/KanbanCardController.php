<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KanbanCard;
use App\Models\Workspace;
use Illuminate\Validation\Rule;

class KanbanCardController extends Controller
{
    public function store(Request $request, Workspace $workspace)
{
    abort_unless($workspace->hasMember($request->user()), 403);

    $data = $request->validate([
        'judul' => 'required|string|max:150',
        'penanggung_jawab_id' => ['nullable', Rule::exists('workspace_members', 'user_id')->where('workspace_id', $workspace->id)],
        'tenggat' => 'nullable|date',
    ]);

    $workspace->cards()->create($data);

    return back()->with('status', 'Kartu ditambahkan.');
}

public function move(Request $request, Workspace $workspace, KanbanCard $card)
{
    abort_unless($workspace->hasMember($request->user()), 403);
    abort_if((int) $card->workspace_id !== (int) $workspace->id, 404);

    $data = $request->validate([
        'kolom' => ['required', Rule::in(KanbanCard::KOLOM)],
    ]);

    $card->update($data);

    if ($request->expectsJson()) {
    return response()->json(['kolom' => $card->kolom]);
}

return back();
}

public function destroy(Request $request, Workspace $workspace, KanbanCard $card)
{
    abort_unless($workspace->hasMember($request->user()), 403);
    abort_if((int) $card->workspace_id !== (int) $workspace->id, 404);

    $card->delete();

    return back()->with('status', 'Kartu dihapus.');
}
}
