<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{

public function store(Request $request)
{
    $data = $request->validate([
        'nama_mk' => 'required|string|max:100',
    ]);

    $request->user()->courses()->create($data);

    // di dalam store():
return redirect()->route('dashboard')->with('status', 'Mata kuliah ditambahkan.');

// di dalam destroy():
return redirect()->route('dashboard')->with('status', 'Mata kuliah dihapus.');
}

public function destroy(Request $request, Course $course)
{
    abort_if($course->user_id !== $request->user()->id, 403);

    $course->delete();

    return redirect()->route('dashboard')->with('status', 'Mata kuliah dihapus.');
}
}
