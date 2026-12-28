<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\Movie;
use App\Http\Requests\StoreMovieRequest;
use App\Http\Requests\UpdateMovieRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class MovieController extends Controller

{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $movie = Movie::all();
        return response()->json($movie, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          $user = $request->user();
        Log::info('User role: ' . $user->role);
        $this->authorize('create', Movie::class);
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'duration_minutes' => 'required|numeric',
            'genre' => 'required',
            'rating' => 'required',
            'price' => 'required',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg|max:7168'
        ]);

        if ($request->hasFile('image_url')) {
            $path = $request->file('image_url')->store('public/posters');
            $iamgeUrl = Storage::url($path);
        } else {
            $iamgeUrl = null;
        }

        $movie = Movie::create([
                'title' => $request->title,
                'description' => $request->description,
                'duration_minutes' => $request->duration_minutes,
                'genre' => $request->genre,
                'rating' => $request->rating,
                'price' => $request->price,
                'image_url' => $iamgeUrl,
        ]);

        return response()->json($movie, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        return $movie;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Movie $movie)
    {
        $this->authorize('update', $movie);
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'duration_minutes' => 'required|numeric',
            'genre' => 'required',
            'rating' => 'required',
            'price' => 'required',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg|max:7168'
        ]);

        if ($request->hasFile('image_url')) {
            $path = $request->file('image_url')->store('public/posters');
            $iamgeUrl = Storage::url($path);
        } else {
            $iamgeUrl = null;
        }

        $movie->update([
                'title' => $request->title,
                'description' => $request->description,
                'duration_minutes' => $request->duration_minutes,
                'genre' => $request->genre,
                'rating' => $request->rating,
                'price' => $request->price,
                'image_url' => $iamgeUrl,
        ]);

        return response()->json($movie, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Movie $movie)
    {
        $this->authorize('delete', $movie);
        $movie->delete();
        return response(['message' => 'Movie deleted successfully'],200);
    }
}
