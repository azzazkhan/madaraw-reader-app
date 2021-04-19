<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'language'
    ];

    public function mangas()
    {
        $this->belongsToMany(Manga::class, 'manga_categories');
    }
}
