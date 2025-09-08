<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name'];

    public const CREATED_AT = null;
    public const UPDATED_AT = null;

    public function posts()
    {
        return $this->belongsToMany(Post::class, 'category_post');
    }
}
