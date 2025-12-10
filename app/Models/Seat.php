<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{
    use HasFactory;

    protected $fillable = [
        'auditorium_id',
        'row',
        'seat_number',
    ];

    public function auditorium()
    {
        return $this->belongsTo(Auditorium::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function getLabelAttribute()
    {
        return $this->row . $this->seat_number; // p.sh. A5, B10
    }
}
