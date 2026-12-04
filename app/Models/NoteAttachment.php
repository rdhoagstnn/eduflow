<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NoteAttachment extends Model
{
    protected $fillable = ['nama_asli', 'path', 'mime', 'ukuran'];

    public function note()
    {
        return $this->belongsTo(Note::class);
    }
}
