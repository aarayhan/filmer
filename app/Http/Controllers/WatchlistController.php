<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class WatchlistController extends Controller
{
    protected $tmdbApiKey = '331984986c1ce95de8aff9df07507a28';

    public function index()
    {
        $movies = Movie::with('genres')->paginate(24);
        $genres = Genre::all();
        $watchlist = Auth::user()->watchlist()->get();

        return view('dashboard', compact('movies', 'genres', 'watchlist'));
    }

    public function catalog(Request $request)
    {
        $genreId = $request->get('genre');

        $response = Http::get('https://api.themoviedb.org/3/movie/popular', [
            'api_key' => $this->tmdbApiKey,
            'language' => 'en-US',
            'page' => $request->get('page', 1),
        ]);

        $movies = $response->json('results') ?: [];

        $genreResponse = Http::get('https://api.themoviedb.org/3/genre/movie/list', [
            'api_key' => $this->tmdbApiKey,
            'language' => 'en-US',
        ]);

        $genres = $genreResponse->json('genres') ?: [];

        $watchlist = Auth::user()->watchlist()->pluck('movie_id')->toArray();

        return view('catalog', compact('movies', 'genres', 'watchlist', 'genreId'));
    }

    public function myWatchlist(Request $request)
    {
        $status = $request->get('status');
        $user = Auth::user();

        $watchlist = $user->watchlist();

        if ($status) {
            $watchlist = $watchlist->wherePivot('status', $status);
        }

        $watchlist = $watchlist->get();

        return view('watchlist', compact('watchlist', 'status'));
    }

    public function addToWatchlist($movieId)
    {
        $user = Auth::user();

        if (! $user->watchlist()->where('movie_id', $movieId)->exists()) {
            $user->watchlist()->attach($movieId, ['status' => 'planning']);
        }

        return back()->with('success', 'Film ditambahkan ke daftar tontonan');
    }

    public function addWithDetails(Request $request)
    {
        $movieData = $request->all();
        $movieId = $movieData['id'];

        $movie = Movie::firstOrCreate(
            ['tmdb_id' => $movieId],
            [
                'title' => $movieData['title'],
                'description' => $movieData['overview'] ?? null,
                'release_year' => isset($movieData['release_date']) ? (int) substr($movieData['release_date'], 0, 4) : null,
                'poster_path' => $movieData['poster_path'] ? 'https://image.tmdb.org/t/p/w500'.$movieData['poster_path'] : null,
            ]
        );

        $user = Auth::user();

        if (! $user->watchlist()->where('movie_id', $movie->id)->exists()) {
            $user->watchlist()->attach($movie->id, ['status' => 'planning']);
        }

        return back()->with('success', 'Film ditambahkan ke daftar tontonan');
    }

    public function updateStatus(Request $request, $movieId)
    {
        $user = Auth::user();

        $user->watchlist()->updateExistingPivot($movieId, [
            'status' => $request->status,
        ]);

        return back()->with('success', 'Status diperbarui');
    }

    public function removeFromWatchlist($movieId)
    {
        $user = Auth::user();
        $user->watchlist()->detach($movieId);

        return back()->with('success', 'Film dihapus dari daftar tontonan');
    }
}
