<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $tasks = $user->tasks()->with('course')->orderBy('selesai')->orderBy('tenggat')->get();
        $courses = $user->courses()->orderBy('nama_mk')->get();

        return view('tasks.index', compact('tasks', 'courses'));
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'judul' => 'required|string|max:150',
        'tipe' => 'required|in:tugas,ujian',
        'tenggat' => 'required|date',
        'course_id' => ['nullable', Rule::exists('courses', 'id')->where('user_id', $request->user()->id)],
    ]);

    $task = $request->user()->tasks()->create($data);

    $waktuPengingat = [
        $task->tenggat->copy()->subDays(3),
        $task->tenggat->copy()->subDay(),
        $task->tenggat->copy()->subHours(2),
    ];

    foreach ($waktuPengingat as $waktu) {
        if ($waktu->isFuture()) {
            $task->reminders()->create(['waktu_kirim' => $waktu]);
        }
    }

    return redirect()->route('tasks.index')->with('status', 'Tugas ditambahkan.');
}

    public function toggle(Request $request, Task $task)
    {
        abort_if($task->user_id !== $request->user()->id, 403);

        $task->update(['selesai' => ! $task->selesai]);

        return back();
    }

    public function destroy(Request $request, Task $task)
    {
        abort_if($task->user_id !== $request->user()->id, 403);

        $task->delete();

        return redirect()->route('tasks.index')->with('status', 'Tugas dihapus.');
    }
}