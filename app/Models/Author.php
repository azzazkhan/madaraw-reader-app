<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;

    protected $fillable = [
        'readable_name', 'original_name', 'bio', 'url', 'meta'
    ];

    protected $casts = [
        'meta' => 'array'
    ];

    public function mangas()
    {
        return $this->hasMany(Manga::class);
    }
}
