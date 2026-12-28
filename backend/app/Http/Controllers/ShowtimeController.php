<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;
use App\Models\Showtime;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
class ShowtimeController extends Controller
{
     use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Showtime::class);
        $showtimes = Showtime::with(['movie', 'hall'])->get();
        return response()->json($showtimes);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            $user = $request->user();
    Log::info('User info:', ['id' => $user->id ?? null, 'role' => $user->role ?? null]);
         $this->authorize('create', Showtime::class);

        $validated = $request->validate([
            'movie_id' => 'required|exists:movies,id',
            'hall_id' => 'required|exists:cinema_halls,id',
            'show_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);
        $showtime = Showtime::create($validated);

        return response()->json($showtime->load(['movie', 'hall']), 201);
    }


    public function show(Showtime $showtime)
    {
        $this->authorize('view', $showtime);

        return response()->json($showtime->load(['movie', 'hall']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Showtime $showtime)
    {
        $this->authorize('update', $showtime);

        $validated = $request->validate([
            'movie_id' => 'sometimes|exists:movies,id',
            'hall_id' => 'sometimes|exists:cinema_halls,id',
            'show_date' => 'sometimes|date',
            'start_time' => 'sometimes|date_format:H:i',
            'end_time' => 'sometimes|date_format:H:i|after:start_time',
        ]);

        $showtime->update($validated);

        return response()->json($showtime->load(['movie', 'hall']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Showtime $showtime)
    {
        $this->authorize('delete', $showtime);

        $showtime->delete();

        return response()->json(['message' => 'Showtime deleted.']);
    }
}
