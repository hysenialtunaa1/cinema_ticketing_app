<?php

namespace App\Http\Controllers;

use App\Models\Showtime;
use App\Models\Seat;
use App\Models\Ticket;

class ShowtimeController extends Controller
{
    public function seats(Showtime $showtime)
    {
        $showtime->load(['movie', 'auditorium']);

        $seats = Seat::where('auditorium_id', $showtime->auditorium_id)
            ->orderBy('row')
            ->orderBy('seat_number')
            ->get();

        $takenSeatIds = Ticket::where('showtime_id', $showtime->id)
            ->pluck('seat_id')
            ->toArray();

        return view('showtimes.seats', compact('showtime', 'seats', 'takenSeatIds'));
    }
}
