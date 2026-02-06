<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'desc',
        'genre',
        'cover',
        'adult',
        'rating',
        'user_id'
    ];

    protected $casts = [
        'genre' => 'array',
        'adult' => 'boolean',
    ];

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

}
