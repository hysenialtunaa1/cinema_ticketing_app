<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'duration_minutes',
        'age_rating',
        'poster_url',
        'release_date',
    ];

    public function showtimes()
    {
        return $this->hasMany(Showtime::class);
    }
}
