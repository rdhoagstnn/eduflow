<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KanbanCard extends Model
{
    public const KOLOM = ['To Do', 'Doing', 'Done'];

    protected $fillable = ['penanggung_jawab_id', 'judul', 'kolom', 'tenggat'];

    protected function casts(): array
    {
        return [
            'tenggat' => 'datetime',
        ];
    }

    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    public function penanggungJawab()
    {
        return $this->belongsTo(User::class, 'penanggung_jawab_id');
    }
}
