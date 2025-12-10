<?php

namespace App\Http\Controllers;

use App\Models\Movie;

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movie::orderBy('release_date', 'desc')->get();

        return view('movies.index', compact('movies'));
    }

    public function show(Movie $movie)
    {
        $movie->load(['showtimes.auditorium']);

        $showtimesByDate = $movie->showtimes
            ->sortBy('start_time')
            ->groupBy(function ($showtime) {
                return $showtime->start_time->format('Y-m-d');
            });

        return view('movies.show', compact('movie', 'showtimesByDate'));
    }
}
