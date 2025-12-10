<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Showtime;
use App\Models\Seat;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'showtime_id'    => 'required|exists:showtimes,id',
            'customer_name'  => 'required|string|max:255',
            'customer_email' => 'nullable|email',
            'customer_phone' => 'nullable|string|max:50',
            'payment_method' => 'required|string|max:50',
            'seats'          => 'required|array|min:1',
            'seats.*'        => 'exists:seats,id',
        ]);

        $showtime = Showtime::findOrFail($validated['showtime_id']);

        return DB::transaction(function () use ($validated, $showtime) {

            $basePrice = $showtime->base_price;
            $seatCount = count($validated['seats']);
            $totalAmount = $basePrice * $seatCount;

            $booking = Booking::create([
                'user_id'        => null,
                'customer_name'  => $validated['customer_name'],
                'customer_email' => $validated['customer_email'] ?? null,
                'customer_phone' => $validated['customer_phone'] ?? null,
                'status'         => 'paid',
                'total_amount'   => $totalAmount,
                'payment_method' => $validated['payment_method'],
            ]);

            foreach ($validated['seats'] as $seatId) {
                // kontrolle nëse vendi është i lirë
                $exists = Ticket::where('showtime_id', $showtime->id)
                    ->where('seat_id', $seatId)
                    ->exists();

                if ($exists) {
                    abort(409, 'Një nga vendet e zgjedhura është shitur ndërkohë. Provo përsëri.');
                }

                Ticket::create([
                    'booking_id' => $booking->id,
                    'showtime_id'=> $showtime->id,
                    'seat_id'    => $seatId,
                    'price'      => $basePrice,
                    'qr_code'    => null,
                ]);
            }

            return redirect()->route('bookings.success', $booking);
        });
    }

    public function success(Booking $booking)
    {
        $booking->load(['tickets.showtime.movie', 'tickets.seat']);
        return view('bookings.success', compact('booking'));
    }
}
