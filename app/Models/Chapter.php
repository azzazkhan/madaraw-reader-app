<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chapter extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'chapter_no', 'images', 'images_count'
    ];

    protected $casts = [
        'images' => 'array'
    ];

    public function manga()
    {
        return $this->belongsTo(Manga::class);
    }
}
