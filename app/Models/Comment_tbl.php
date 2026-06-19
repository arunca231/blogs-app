<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment_tbl extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function replies()
    {
        return $this->hasMany(Comment_tbl::class, 'parent_id')
                    ->with('user', 'replies');
    }
}
