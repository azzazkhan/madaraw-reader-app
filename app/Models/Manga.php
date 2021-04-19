<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Manga extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'title', 'slug', 'description', 'summary', 'completed',
        'posted_by', 'author', 'assets', 'last_modified'
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array
     */
    protected $attributes = [
        'views' => 0
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'assets' => 'array',
        'last_modified' => 'datetime',
    ];

    public function chapters()
    {
        return $this->hasMany(Chapter::class, 'manga_id');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'manga_categories', 'manga_id', 'category_id');
    }
}
