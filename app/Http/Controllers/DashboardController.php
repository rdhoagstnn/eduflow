<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KanbanCard;

class DashboardController extends Controller
{
    public function index(Request $request)
{
    $user = $request->user();
    $hariIni = now()->startOfDay();

    $workspaceIds = $user->workspaces()->pluck('workspaces.id');

    // Kartu yang ditugaskan ke saya, di semua workspace yang saya ikuti
    $milikku = KanbanCard::with('workspace')
        ->whereIn('workspace_id', $workspaceIds)
        ->where('penanggung_jawab_id', $user->id);

    $stats = [
        'belum' => (clone $milikku)->where('kolom', '!=', 'Done')->count(),
        'lewat' => (clone $milikku)->where('kolom', '!=', 'Done')
            ->whereNotNull('tenggat')
            ->where('tenggat', '<', $hariIni)
            ->count(),
        'selesai' => (clone $milikku)->where('kolom', 'Done')->count(),
    ];

    $upcoming = (clone $milikku)->where('kolom', '!=', 'Done')
        ->whereNotNull('tenggat')
        ->orderBy('tenggat')
        ->take(5)
        ->get();

    // Pengingat: yang sudah terlewat, atau tenggatnya dalam 3 hari ke depan
    $reminders = (clone $milikku)->where('kolom', '!=', 'Done')
        ->whereNotNull('tenggat')
        ->where('tenggat', '<=', now()->addDays(2)->endOfDay())
        ->orderBy('tenggat')
        ->get();

    $courses = $user->courses()->orderBy('nama_mk')->get();

    return view('dashboard', compact('stats', 'upcoming', 'reminders', 'courses', 'hariIni'));
}
}
