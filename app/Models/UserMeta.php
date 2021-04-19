<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use User;

class UserMeta extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'users_meta';

    protected $fillable = [
        'meta_key', 'meta_value'
    ];

    protected $casts = [
        /**
         * Cast JSON data to associative array
         *
         * @link https://laravel.com/docs/8.x/eloquent-mutators#array-and-json-casting
         */
        'meta_value' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
