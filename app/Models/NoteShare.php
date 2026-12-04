<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NoteShare extends Model
{
    protected $fillable = ['note_id', 'penerima_id', 'dicabut_at'];

    protected function casts(): array
    {
        return [
            'dicabut_at' => 'datetime',
        ];
    }

    public function note()
    {
        return $this->belongsTo(Note::class);
    }

    public function penerima()
    {
        return $this->belongsTo(User::class, 'penerima_id');
    }
}
