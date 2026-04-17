<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Movie $movie)
    {
        abort_unless($movie->user_id === Auth::id(), 403);

        $request->validate([
            'body' => 'required|string|max:1000',
        ]);

        $movie->comments()->create([
            'body' => $request->body,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('movies.show', $movie)->with('success', 'Comment added.');
    }
}
