<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\TMDBService;

class MovieController extends Controller
{
   
    public function index()
    {
        $movies = collect();
        $trending = null;

        if ($user = Auth::user()) {
           
            $movies = $user->movies()->withCount('comments')->get();
        } else {
         
            $tmdbService = new TMDBService();
            $trending = $tmdbService->getTrendingMovies();
        }

        return view('movies.index', compact('movies', 'trending'));
    }

    
    public function create()
    {
        return view('movies.create');
    }

  
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable|string|max:1000',
            'genre' => 'nullable|string|max:255',
            'year' => 'nullable|integer',
            'rating' => 'nullable|integer|min:1|max:10',
        ]);

        Movie::create([
            'title' => $request->title,
            'description' => $request->description,
            'genre' => $request->genre,
            'year' => $request->year,
            'rating' => $request->rating,
            'watched' => $request->has('watched'),
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('movies.index');
    }

  
    public function show(Movie $movie)
    {
     
        if (Auth::check() && $movie->user_id === Auth::id()) {
          
            $movie->load('comments.user');
            $isOwner = true;
        } else {
          
            $movie->load('comments.user');
            $isOwner = false;
        }

        return view('movies.show', compact('movie', 'isOwner'));
    }

  
    public function edit(Movie $movie)
    {
        $this->ensureMovieBelongsToCurrentUser($movie);

        return view('movies.edit', compact('movie'));
    }

    
    public function update(Request $request, Movie $movie)
    {
        $this->ensureMovieBelongsToCurrentUser($movie);

        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable|string|max:1000',
            'genre' => 'nullable|string|max:255',
            'year' => 'nullable|integer',
            'rating' => 'nullable|integer|min:1|max:10',
        ]);

        $movie->update([
            'title' => $request->title,
            'description' => $request->description,
            'genre' => $request->genre,
            'year' => $request->year,
            'rating' => $request->rating,
            'watched' => $request->has('watched'),
        ]);

        return redirect()->route('movies.index');
    }

 
    public function destroy(Movie $movie)
    {
        $this->ensureMovieBelongsToCurrentUser($movie);

        $movie->delete();
        return redirect()->route('movies.index');
    }

    public function toggleFavorite(Movie $movie)
    {
        $this->ensureMovieBelongsToCurrentUser($movie);

        $movie->update([
            'favorite' => ! $movie->favorite,
        ]);

        return redirect()->route('movies.show', $movie);
    }

    private function ensureMovieBelongsToCurrentUser(Movie $movie): void
    {
        abort_unless($movie->user_id === Auth::id(), 403);
    }

    public function searchTMDB(Request $request)
    {
        $query = $request->get('q');
        $page = (int) $request->get('page', 1);
        $tmdbService = new TMDBService();

        if ($query) {
            $results = $tmdbService->searchMovies($query, $page);
        } else {
            $results = $tmdbService->getPopularMovies($page);
        }

        return view('movies.search_tmdb', compact('results', 'query'));
    }

    public function showTMDB($tmdbId)
    {
        $tmdbService = new TMDBService();
        $movie = $tmdbService->getMovieDetails($tmdbId);

        if (isset($movie['error'])) {
            return redirect()->route('movies.search.tmdb')->with('error', $movie['error']);
        }

        return view('movies.show_tmdb', compact('movie'));
    }

    public function importFromTMDB($tmdbId)
    {
        // This method is now protected by auth middleware in routes
        $tmdbService = new TMDBService();
        $tmdbMovie = $tmdbService->getMovieDetails($tmdbId);

        if (isset($tmdbMovie['error'])) {
            return redirect()->route('movies.search.tmdb')->with('error', $tmdbMovie['error']);
        }

        
        $existingMovie = Movie::where('title', $tmdbMovie['title'])
            ->where('year', date('Y', strtotime($tmdbMovie['release_date'] ?? '')))
            ->where('user_id', Auth::id())
            ->first();

        if ($existingMovie) {
            return redirect()->route('movies.show', $existingMovie)->with('info', 'This movie is already in your library.');
        }

        $movie = Movie::create([
            'title' => $tmdbMovie['title'],
            'description' => $tmdbMovie['overview'] ?? '',
            'genre' => collect($tmdbMovie['genres'] ?? [])->pluck('name')->join(', '),
            'year' => $tmdbMovie['release_date'] ? date('Y', strtotime($tmdbMovie['release_date'])) : null,
            'rating' => null, // User can set their own rating
            'watched' => false,
            'favorite' => false,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('movies.show', $movie)->with('success', 'Movie added to your library from TMDB!');
    }
}
