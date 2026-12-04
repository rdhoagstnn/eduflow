<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;
use App\Models\User;
use App\Models\NoteShare;

class NoteShareController extends Controller
{
    public function store(Request $request, Note $note)
{
    abort_if((int) $note->user_id !== (int) $request->user()->id, 403);

    $data = $request->validate([
        'email' => 'required|email|exists:users,email',
    ], [
        'email.exists' => 'Pengguna dengan email itu tidak ditemukan.',
    ]);

    $penerima = User::where('email', $data['email'])->first();

    if ($penerima->id === $request->user()->id) {
        return back()->withErrors(['email' => 'Kamu tidak perlu membagikan catatan ke diri sendiri.']);
    }

    $note->shares()->updateOrCreate(
        ['penerima_id' => $penerima->id],
        ['dicabut_at' => null]
    );

    $note->update(['akses' => 'Dibagikan']);

    return back()->with('status', 'Catatan dibagikan ke '.$penerima->name.'.');
}

public function destroy(Request $request, Note $note, NoteShare $share)
{
    abort_if((int) $note->user_id !== (int) $request->user()->id, 403);
    abort_if($share->note_id !== $note->id, 404);

    $share->update(['dicabut_at' => now()]);

    if (! $note->shares()->whereNull('dicabut_at')->exists()) {
        $note->update(['akses' => 'Pribadi']);
    }

    return back()->with('status', 'Akses dicabut.');
}
}
