<?php

namespace App\Http\Controllers;

use App\Models\CinemaHall;
use App\Http\Requests\StoreCinemaHallRequest;
use App\Http\Requests\UpdateCinemaHallRequest;
use GuzzleHttp\Promise\Create;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
class CinemaHallController extends Controller
{
     use AuthorizesRequests;
    public function index()
    {
        return response()->json(CinemaHall::with('seats', 'showtimes')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', CinemaHall::class);
        $validated = $request->validate([
        'name' => 'required|string|max:255',
        'total_seats' => 'required|integer|min:1',
        ]);

        $cinemaHall = CinemaHall::create($validated);
  
        for ($i = 1; $i <= $validated['total_seats']; $i++) {
        Log::info('Creating seat', [
        'seat_number' => $i,
        'seat_type' => 'regular',
    ]);
            $cinemaHall->seats()->create([
                'hall_id' => $cinemaHall->id,
                'seat_number' => $i,
                'seat_type' => 'standard'
            ]);

        }
        
        return response()->json($cinemaHall->load('seats'), 201);
        
    }

    /**
     * Display the specified resource.
     */
    public function show(CinemaHall $cinemaHall)
    {
         return response()->json($cinemaHall->load('seats', 'showtimes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CinemaHall $cinemaHall)
    {
       $this->authorize('update', $cinemaHall);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'total_seats' => 'sometimes|required|integer|min:1',
        ]);

        $cinemaHall->update($validated);

        return response()->json($cinemaHall);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CinemaHall $cinemaHall)
    {
        $this->authorize('delete', $cinemaHall);

        $cinemaHall->delete();

        return response()->json(['message' => 'Cinema hall deleted']);
    }
}
