<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Workspace;

class WorkspaceMemberController extends Controller
{
    public function store(Request $request, Workspace $workspace)
{
    abort_if((int) $workspace->ketua_id !== (int) $request->user()->id, 403);

    $data = $request->validate([
        'email' => 'required|email|exists:users,email',
    ], [
        'email.exists' => 'Pengguna dengan email itu tidak ditemukan.',
    ]);

    $user = User::where('email', $data['email'])->first();

    if ($workspace->hasMember($user)) {
        return back()->withErrors(['email' => 'Pengguna itu sudah menjadi anggota.']);
    }

    $workspace->members()->attach($user->id);

    return back()->with('status', $user->name.' ditambahkan ke workspace.');
}

public function destroy(Request $request, Workspace $workspace, User $member)
{
    abort_if((int) $workspace->ketua_id !== (int) $request->user()->id, 403);
    abort_if((int) $member->id === (int) $workspace->ketua_id, 422, 'Ketua tidak bisa dikeluarkan.');

    $workspace->members()->detach($member->id);

    return back()->with('status', 'Anggota dikeluarkan.');
}
}
