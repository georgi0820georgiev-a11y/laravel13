<x-app-layout>
    <div class="container text-center py-4">
        <h1 class="fw-bold text-info">MovieShelf</h1>
        <h6 class="fw-light text-secondary">Edit movie details</h6>
    </div>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card bg-secondary text-light border-0 rounded-4">
                    <div class="card-body">
                        <h2 class="card-title text-info mb-4">Edit Movie: {{ $movie->title }}</h2>

                        <form method="POST" action="{{ route('movies.update', $movie->id) }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="title" class="form-label text-info">Title *</label>
                                <input type="text" name="title" id="title" class="form-control bg-dark text-light border-info" value="{{ $movie->title }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label text-info">Description</label>
                                <textarea name="description" id="description" rows="4" class="form-control bg-dark text-light border-info">{{ $movie->description }}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="genre" class="form-label text-info">Genre</label>
                                    <input type="text" name="genre" id="genre" class="form-control bg-dark text-light border-info" value="{{ $movie->genre }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="year" class="form-label text-info">Year</label>
                                    <input type="number" name="year" id="year" class="form-control bg-dark text-light border-info" value="{{ $movie->year }}" min="1900" max="{{ date('Y') + 5 }}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="rating" class="form-label text-info">Your Rating (1-10)</label>
                                    <input type="number" name="rating" id="rating" class="form-control bg-dark text-light border-info" value="{{ $movie->rating }}" min="1" max="10" step="0.1">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-check mt-4">
                                        <input type="checkbox" name="watched" id="watched" class="form-check-input" {{ $movie->watched ? 'checked' : '' }}>
                                        <label for="watched" class="form-check-label text-info">I've watched this movie</label>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-2 mt-4">
                                <button type="submit" class="btn btn-outline-info flex-fill">Update Movie</button>
                                <a href="{{ route('movies.show', $movie->id) }}" class="btn btn-outline-secondary">Cancel</a>
                            </div>
                        </form>

                        <hr class="border-info my-4">

                        <div class="text-center">
                            <form method="POST" action="{{ route('movies.destroy', $movie->id) }}" onsubmit="return confirm('Are you sure you want to delete this movie?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">Delete Movie</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>