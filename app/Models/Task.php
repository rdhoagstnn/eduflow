<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['course_id', 'judul', 'tipe', 'tenggat', 'selesai'];

    protected function casts(): array
    {
        return [
            'tenggat' => 'datetime',
            'selesai' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function reminders()
{
    return $this->hasMany(Reminder::class);
}
}
