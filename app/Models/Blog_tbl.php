<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog_tbl extends Model
{
    public function comments()
    {
        return $this->hasMany(Comment_tbl::class, 'blog_id');
    }
}
