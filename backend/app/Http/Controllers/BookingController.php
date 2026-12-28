<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Showtime;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
class BookingController extends Controller
{
     use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
     public function index()
    {
        $this->authorize('viewAny', Booking::class);

        $bookings = Booking::with(['user', 'showtime.movie', 'seats'])->get();
        return response()->json($bookings);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Booking::class);

        $validated = $request->validate([
            'showtime_id' => 'required|exists:showtimes,id',
            'seat_ids' => 'required|array|min:1',
            'seat_ids.*' => 'exists:seats,id',
        ]);

        $showtime = Showtime::with('movie')->findOrFail($validated['showtime_id']);
        $alreadyBooked = Booking::where('showtime_id', $showtime->id)
            ->whereHas('seats', fn ($query) => $query->whereIn('seats.id', $validated['seat_ids']))
            ->exists();

        if ($alreadyBooked) {
            return response()->json(['message' => 'One or more seats are already booked.'], 409);
        }

        $moviePrice = $showtime->movie->price;

        $totalPrice = $moviePrice * count($validated['seat_ids']);

        $booking = Booking::create([
            'user_id' => $request->user()->id,
            'showtime_id' => $showtime->id,
            'total_price' => $totalPrice,
        ]);

        $booking->seats()->attach($validated['seat_ids']);

        return response()->json($booking->load('seats', 'showtime.movie'), 201);
    }

    public function show(Booking $booking)
    {
        $this->authorize('view', $booking);

        return response()->json($booking->load('user', 'showtime.movie', 'seats'));
    }

    public function update(Request $request, Booking $booking)
    {
        $this->authorize('update', $booking);

        $validated = $request->validate([
            'seat_ids' => 'sometimes|array|min:1',
            'seat_ids.*' => 'exists:seats,id',
        ]);

        if (isset($validated['seat_ids'])) {
            $booking->seats()->sync($validated['seat_ids']);

            $moviePrice = $booking->showtime->movie->price;
            $booking->total_price = $moviePrice * count($validated['seat_ids']);
            $booking->save();
        }

        return response()->json($booking->load('seats', 'showtime.movie'));
    }

    public function destroy(Booking $booking)
    {
        $this->authorize('delete', $booking);

        $booking->seats()->detach();
        $booking->delete();

        return response()->json(['message' => 'Booking deleted successfully.']);
    }

    public function myBookings(Request $request)
    {
        $bookings = $request->user()
            ->bookings()
            ->with(['seats', 'showtime.movie'])
            ->get();

        return response()->json($bookings);
    }
}
