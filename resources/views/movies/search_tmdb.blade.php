<x-app-layout>
    <div class="container text-center py-4">
        <h1 class="fw-bold text-info">MovieShelf</h1>
        <h6 class="fw-light text-secondary">Discover new movies</h6>
    </div>

    <div class="container mt-4">
        
        @if(isset($results['results']) && count($results['results']) > 0)
            <h3 class="text-info mb-4">
                @if($query)
                    Search Results for: <strong>{{ $query }}</strong>
                @else
                    Popular Movies
                @endif
            </h3>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                @foreach($results['results'] as $movie)
                <div class="col">
                    <div class="card bg-secondary text-light shadow border-0 rounded-4 h-100">
                        @if($movie['poster_path'])
                            <img src="https://image.tmdb.org/t/p/w500{{ $movie['poster_path'] }}" class="card-img-top rounded-top-4" alt="{{ $movie['title'] }}">
                        @else
                            <div class="card-img-top bg-dark rounded-top-4 d-flex align-items-center justify-content-center" style="height: 300px;">
                                <span class="text-secondary">No Poster</span>
                            </div>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="fw-bold">{{ $movie['title'] }}</h5>
                            <p class="text-light small">
                                @if($movie['release_date'])
                                    {{ date('Y', strtotime($movie['release_date'])) }}
                                @endif
                                @if($movie['vote_average'])
                                    | Rating: {{ number_format($movie['vote_average'], 1) }}/10
                                @endif
                            </p>
                            <p class="text-light small flex-grow-1">{{ Str::limit($movie['overview'] ?? '', 100) }}</p>
                            <div class="mt-auto d-flex gap-1">
                                <a href="{{ route('movies.show.tmdb', $movie['id']) }}" class="btn btn-sm btn-outline-info flex-fill">View Details</a>
                                @auth
                                    <form method="POST" action="{{ route('movies.import.tmdb', $movie['id'])}}" class="flex-fill">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success w-100">Add to Library</button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-success flex-fill">Login to Add</a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            @if($results['total_pages'] > 1)
                <div class="d-flex justify-content-center mt-4">
                    <nav aria-label="Movie pagination">
                        <ul class="pagination">
                            @if($results['page'] > 1)
                                <li class="page-item">
                                    <a class="page-link bg-dark text-light border-info" href="{{ route('movies.search.tmdb', ['q' => $query, 'page' => $results['page'] - 1]) }}">Previous</a>
                                </li>
                            @endif

                            <li class="page-item disabled">
                                <span class="page-link bg-secondary text-light">Page {{ $results['page'] }} of {{ $results['total_pages'] }}</span>
                            </li>

                            @if($results['page'] < $results['total_pages'])
                                <li class="page-item">
                                    <a class="page-link bg-dark text-light border-info" href="{{ route('movies.search.tmdb', ['q' => $query, 'page' => $results['page'] + 1]) }}">Next</a>
                                </li>
                            @endif
                        </ul>
                    </nav>
                </div>
            @endif
        @elseif(isset($results['error']))
            <div class="alert alert-danger bg-danger text-light border-0">
                {{ $results['error'] }}
            </div>
        @else
            <div class="text-center py-5">
                <h4 class="text-info mb-3">No movies found</h4>
                <p class="text-secondary">Try a different search term or browse popular movies.</p>
            </div>
        @endif
    </div>
</x-app-layout>

<a href="{{ route('movies.index') }}">Back to My Movies</a>