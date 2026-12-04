<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workspace extends Model
{
    protected $fillable = ['ketua_id', 'course_id', 'nama'];

    public function ketua()
    {
        return $this->belongsTo(User::class, 'ketua_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'workspace_members');
    }

    public function cards()
    {
        return $this->hasMany(KanbanCard::class)->oldest();
    }
    public function hasMember(User $user): bool
    {
        return $this->members()->where('users.id', $user->id)->exists();
    }
}
