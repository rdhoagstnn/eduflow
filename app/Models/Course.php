<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['nama_mk'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
