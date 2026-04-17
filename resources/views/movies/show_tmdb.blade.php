<x-app-layout>
    <div class="container text-center py-4">
        <h1 class="fw-bold text-info">MovieShelf</h1>
        <h6 class="fw-light text-secondary">Movie details</h6>
    </div>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-4 mb-4">
                @if($movie['poster_path'])
                    <img src="https://image.tmdb.org/t/p/w400{{ $movie['poster_path'] }}" alt="{{ $movie['title'] }}" class="img-fluid rounded-4 shadow">
                @else
                    <div class="bg-secondary rounded-4 d-flex align-items-center justify-content-center" style="height: 600px;">
                        <span class="text-secondary">No Poster Available</span>
                    </div>
                @endif
            </div>

            <div class="col-md-8">
                <div class="card bg-secondary text-light border-0 rounded-4">
                    <div class="card-body">
                        <h1 class="card-title fw-bold mb-3">{{ $movie['title'] }}</h1>

                        <div class="row mb-3">
                            <div class="col-sm-6">
                                <p class="mb-2">
                                    <strong class="text-info">Release Date:</strong>
                                    {{ $movie['release_date'] ? date('F j, Y', strtotime($movie['release_date'])) : 'Unknown' }}
                                </p>
                                <p class="mb-2">
                                    <strong class="text-info">Genres:</strong>
                                    {{ collect($movie['genres'] ?? [])->pluck('name')->join(', ') }}
                                </p>
                            </div>
                            <div class="col-sm-6">
                                <p class="mb-2">
                                    <strong class="text-info">Rating:</strong>
                                    {{ $movie['vote_average'] ? number_format($movie['vote_average'], 1) : 'N/A' }}/10
                                    @if($movie['vote_count'])
                                        ({{ number_format($movie['vote_count']) }} votes)
                                    @endif
                                </p>
                                <p class="mb-2">
                                    <strong class="text-info">Runtime:</strong>
                                    {{ $movie['runtime'] ? $movie['runtime'] . ' minutes' : 'Unknown' }}
                                </p>
                            </div>
                        </div>

                        <h4 class="text-info mb-3">Overview</h4>
                        <p class="card-text mb-4">{{ $movie['overview'] }}</p>

                        @if($movie['production_companies'] && count($movie['production_companies']) > 0)
                            <h4 class="text-info mb-3">Production Companies</h4>
                            <div class="mb-4">
                                @foreach($movie['production_companies'] as $company)
                                    <span class="badge bg-info text-dark me-2 mb-2">{{ $company['name'] }}</span>
                                @endforeach
                            </div>
                        @endif

                        <div class="d-flex gap-2 mt-4">
                            @auth
                                <form method="POST" action="{{ route('movies.import.tmdb', $movie['id']) }}" class="flex-fill">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-lg w-100">Add to My Library</button>
                                </form>
                            @else
                                <div class="flex-fill">
                                    <a href="{{ route('login') }}" class="btn btn-success btn-lg w-100">Login to Add to Library</a>
                                </div>
                            @endauth
                            <a href="{{ route('movies.search.tmdb') }}" class="btn btn-outline-info">Back to Search</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>