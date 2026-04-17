<x-app-layout>
    <div class="container text-center py-4">
        <h1 class="fw-bold text-info">MovieShelf</h1>
        <h6 class="fw-light text-secondary">Movie details</h6>
    </div>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-4 mb-4">
                <!-- Placeholder for poster - could be added later -->
                <div class="bg-secondary rounded-4 d-flex align-items-center justify-content-center" style="height: 400px;">
                    <div class="text-center">
                        <i class='bx bx-movie-play' style="font-size: 4rem; color: #0dcaf0;"></i>
                        <p class="text-secondary mt-2">Movie Poster</p>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card bg-secondary text-light border-0 rounded-4 mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h1 class="card-title fw-bold mb-0">{{ $movie->title }}</h1>
                            @if($movie->favorite)
                                <span class="text-warning fs-4">★</span>
                            @endif
                        </div>

                        <div class="row mb-3">
                            <div class="col-sm-6">
                                @if($movie->year)
                                    <p class="mb-2"><strong class="text-info">Year:</strong> {{ $movie->year }}</p>
                                @endif
                                @if($movie->genre)
                                    <p class="mb-2"><strong class="text-info">Genre:</strong> {{ $movie->genre }}</p>
                                @endif
                            </div>
                            <div class="col-sm-6">
                                @if($movie->rating)
                                    <p class="mb-2"><strong class="text-info">Rating:</strong> {{ $movie->rating }}/10</p>
                                @endif
                                <p class="mb-2">
                                    <strong class="text-info">Status:</strong>
                                    <span class="badge {{ $movie->watched ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $movie->watched ? 'Watched' : 'Not Watched' }}
                                    </span>
                                </p>
                            </div>
                        </div>

                        @if($movie->description)
                            <h4 class="text-info mb-3">Description</h4>
                            <p class="card-text mb-4">{{ $movie->description }}</p>
                        @endif

                        @if($isOwner)
                            <div class="d-flex gap-2 mb-3">
                                <form method="POST" action="{{ route('movies.favorite', $movie->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn {{ $movie->favorite ? 'btn-warning' : 'btn-outline-warning' }}">
                                        {{ $movie->favorite ? '★ Remove from Favorites' : '☆ Add to Favorites' }}
                                    </button>
                                </form>
                                <a href="{{ route('movies.edit', $movie->id) }}" class="btn btn-outline-light">Edit Movie</a>
                            </div>
                        @else
                            <div class="mb-3">
                                <p class="text-secondary">
                                    @auth
                                        This movie is not in your library.
                                        <a href="{{ route('movies.import.tmdb', $movie->id) }}" class="text-info">Add it to your collection</a>
                                    @else
                                        <a href="{{ route('login') }}" class="text-info">Login</a> to add this movie to your library and interact with it.
                                    @endauth
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Comments Section -->
                <div class="card bg-secondary text-light border-0 rounded-4">
                    <div class="card-body">
                        <h4 class="text-info mb-4">Comments ({{ $movie->comments->count() }})</h4>

                        @if(session('success'))
                            <div class="alert alert-success bg-success text-light border-0 mb-4">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if($movie->comments->isEmpty())
                            <p class="text-secondary mb-4">No comments yet. Be the first to add one!</p>
                        @else
                            <div class="mb-4">
                                @foreach($movie->comments as $comment)
                                <div class="border-bottom border-info pb-3 mb-3">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <strong class="text-info">{{ $comment->user->name }}</strong>
                                        <small class="text-secondary">{{ $comment->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-0">{{ $comment->body }}</p>
                                </div>
                                @endforeach
                            </div>
                        @endif

                        @if($isOwner)
                            <form method="POST" action="{{ route('movies.comments.store', $movie->id) }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="body" class="form-label text-info">Add a Comment</label>
                                    <textarea name="body" id="body" rows="4" class="form-control bg-dark text-light border-info" placeholder="Share your thoughts about this movie..." required></textarea>
                                </div>
                                <button type="submit" class="btn btn-outline-info">Post Comment</button>
                            </form>
                        @else
                            <div class="text-center py-3">
                                <p class="text-secondary mb-3">
                                    @auth
                                        Only the movie owner can add comments.
                                    @else
                                        <a href="{{ route('login') }}" class="text-info">Login</a> to add comments and interact with movies.
                                    @endauth
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('movies.index') }}" class="btn btn-outline-info">← Back to My Library</a>
        </div>
    </div>
</x-app-layout>