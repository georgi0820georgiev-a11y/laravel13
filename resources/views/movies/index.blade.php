<x-app-layout>
    <div class="container text-center py-4">
        <h1 class="fw-bold text-info">MovieShelf</h1>
        <h6 class="fw-light text-secondary">Your movie library is here</h6>
    </div>

    <div class="container mt-4">
        @auth
            <!-- Authenticated User: Show Personal Library -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="text-info fw-bold">My Library</h3>
            </div>
        @else
            
        @endauth

        @if($movies->count() > 0)
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 mb-5">
                @foreach($movies as $movie)
                <div class="col">
                    <div class="card bg-secondary text-light shadow-sm border-0 rounded-4 h-100">
                        <div class="card-body d-flex flex-column">
                            <h5 class="fw-bold card-title">
                                {{ $movie->title }}
                                @if($movie->favorite)
                                    <span class="text-warning">★</span>
                                @endif
                            </h5>
                            <p class="text-light small mb-2">
                                @if($movie->year) {{ $movie->year }} @endif
                                @if($movie->genre) | {{ $movie->genre }} @endif
                            </p>
                            @if($movie->description)
                                <p class="text-light small flex-grow-1">{{ Str::limit($movie->description, 100) }}</p>
                            @endif
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <small class="text-info">{{ $movie->comments_count }} comments</small>
                                    @if($movie->watched)
                                        <span class="badge bg-success">Watched</span>
                                    @else
                                        <span class="badge bg-secondary">Not Watched</span>
                                    @endif
                                </div>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('movies.show', $movie->id) }}" class="btn btn-sm btn-outline-info flex-fill">View</a>
                                    <a href="{{ route('movies.edit', $movie->id) }}" class="btn btn-sm btn-outline-light flex-fill">Edit</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
           
        @endif

        <!-- Trending Movies Section -->
        @if(isset($trending) && isset($trending['results']) && count($trending['results']) > 0)
        <div class="mt-5">
            <h4 class="mb-3 text-info fw-bold">Trending This Week:</h4>
            <hr class="border border-3 opacity-75 rounded-pill border-info mb-4">

            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                @foreach(array_slice($trending['results'], 0, 8) as $movie)
                <div class="col">
                    <div class="card bg-secondary text-light shadow border-0 rounded-4 h-100">
                        @if($movie['poster_path'])
                            <img src="https://image.tmdb.org/t/p/w500{{ $movie['poster_path'] }}" class="card-img-top rounded-top-4" alt="{{ $movie['title'] }}">
                        @else
                            <div class="card-img-top bg-dark rounded-top-4 d-flex align-items-center justify-content-center" style="height: 300px;">
                                <span class="text-secondary">No Poster</span>
                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="fw-bold">{{ $movie['title'] }}</h5>
                            <p class="text-light small">{{ Str::limit($movie['overview'] ?? '', 100) }}</p>
                            <div class="d-flex gap-1">
                                <a href="{{ route('movies.show.tmdb', $movie['id']) }}" class="btn btn-sm btn-outline-info flex-fill">View Details</a>
                                @auth
                                    <form method="POST" action="{{ route('movies.import.tmdb', $movie['id'])}}" class="flex-fill">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success w-100">Add to Library</button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-sm btn-success flex-fill">Login to Add</a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <!-- Footer -->
    <div class="container mt-5">
        <hr class="border border-3 opacity-75 rounded-pill border-info">
        <p class="text-light text-center">
            MovieShelf is an online movie library designed to make discovering new movies fast, easy, and enjoyable.
            Our site provides access to thousands of titles, current trends, and detailed information about each movie – including rating, genre, description, and poster.
            Our mission is to offer a convenient and modern platform through which users can search, discover, and organize their favorite movies.
            We strive to create practical and intuitive solutions that improve the user experience and facilitate access to quality film content.
        </p>
        <hr class="border border-3 opacity-75 rounded-pill border-info">
    </div>

    <footer class="mt-4">
        <div class="fw-light">
            <p class="text-center text-secondary">© {{ date('Y') }} MovieShelf</p>
        </div>
    </footer>
</x-app-layout>