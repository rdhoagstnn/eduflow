<?php

use App\Http\Controllers\ReminderController;
use App\Http\Controllers\KanbanCardController;
use App\Http\Controllers\WorkspaceController;
use App\Http\Controllers\WorkspaceMemberController;
use App\Http\Controllers\NoteShareController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get("/", function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');

    Route::get('/notes', [NoteController::class, 'index'])->name('notes.index');
    Route::post('/notes', [NoteController::class, 'store'])->name('notes.store');
    Route::get('/notes/shared', [NoteController::class, 'shared'])->name('notes.shared');
    Route::get('/notes/{note}', [NoteController::class, 'show'])->name('notes.show');
    Route::delete('/notes/{note}', [NoteController::class, 'destroy'])->name('notes.destroy');

    Route::get('/attachments/{attachment}', [NoteController::class, 'attachment'])->name('attachments.show');

    Route::get('/notes/{note}/edit', [NoteController::class, 'edit'])->name('notes.edit');
    Route::put('/notes/{note}', [NoteController::class, 'update'])->name('notes.update');
    Route::delete('/attachments/{attachment}', [NoteController::class, 'destroyAttachment'])->name('attachments.destroy');
    
    Route::post('/notes/{note}/shares', [NoteShareController::class, 'store'])->name('notes.shares.store');
    Route::delete('/notes/{note}/shares/{share}', [NoteShareController::class, 'destroy'])->name('notes.shares.destroy');
    
    Route::get('/workspaces', [WorkspaceController::class, 'index'])->name('workspaces.index');
    Route::post('/workspaces', [WorkspaceController::class, 'store'])->name('workspaces.store');
    Route::get('/workspaces/{workspace}', [WorkspaceController::class, 'show'])->name('workspaces.show');
    Route::delete('/workspaces/{workspace}', [WorkspaceController::class, 'destroy'])->name('workspaces.destroy');

    Route::post('/workspaces/{workspace}/members', [WorkspaceMemberController::class, 'store'])->name('workspaces.members.store');
    Route::delete('/workspaces/{workspace}/members/{member}', [WorkspaceMemberController::class, 'destroy'])->name('workspaces.members.destroy');
    
    Route::post('/workspaces/{workspace}/cards', [KanbanCardController::class, 'store'])->name('workspaces.cards.store');
    Route::patch('/workspaces/{workspace}/cards/{card}/move', [KanbanCardController::class, 'move'])->name('workspaces.cards.move');
    Route::delete('/workspaces/{workspace}/cards/{card}', [KanbanCardController::class, 'destroy'])->name('workspaces.cards.destroy');
    
    });

    Route::get('/tes-upload', function () {
    return '<form method="POST" action="/tes-upload" enctype="multipart/form-data">'
        . csrf_field()
        . '<input type="file" name="berkas"> <button>Kirim</button></form>';
});

Route::post('/tes-upload', function () {
    $tmp = ini_get('upload_tmp_dir') ?: sys_get_temp_dir();

    return [
        'FILES' => $_FILES,
        'upload_tmp_dir' => ini_get('upload_tmp_dir'),
        'tmp_ada' => is_dir($tmp),
        'tmp_bisa_ditulis' => is_writable($tmp),
        'upload_max_filesize' => ini_get('upload_max_filesize'),
        'post_max_size' => ini_get('post_max_size'),
    ];
});
require __DIR__.'/auth.php';