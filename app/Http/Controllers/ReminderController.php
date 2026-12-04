<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reminder;


class ReminderController extends Controller
{
    public function dismiss(Request $request, Reminder $reminder)
{
    $task = $reminder->task;

    abort_if((int) $task->user_id !== (int) $request->user()->id, 403);

    $task->reminders()
        ->where('waktu_kirim', '<=', now())
        ->update(['status_kirim' => 'dibaca']);

    return back();
}
}
