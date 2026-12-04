<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $fillable = ['course_id', 'judul', 'isi', 'akses'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function attachments()
    {
        return $this->hasMany(NoteAttachment::class);
    }

    public function shares()
{
    return $this->hasMany(NoteShare::class);
}

public function canBeViewedBy(User $user): bool
{
    return (int) $this->user_id === (int) $user->id
        || $this->shares()
            ->where('penerima_id', $user->id)
            ->whereNull('dicabut_at')
            ->exists();
}
}
