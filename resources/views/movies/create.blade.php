<x-app-layout>
    <div class="container text-center py-4">
        <h1 class="fw-bold text-info">MovieShelf</h1>
        <h6 class="fw-light text-secondary">Add a new movie to your library</h6>
    </div>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card bg-secondary text-light border-0 rounded-4">
                    <div class="card-body">
                        <h2 class="card-title text-info mb-4">Add New Movie</h2>

                        <form method="POST" action="{{ route('movies.store') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="title" class="form-label text-info">Title *</label>
                                <input type="text" name="title" id="title" class="form-control bg-dark text-light border-info" placeholder="Enter movie title" required>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label text-info">Description</label>
                                <textarea name="description" id="description" rows="4" class="form-control bg-dark text-light border-info" placeholder="Enter movie description"></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="genre" class="form-label text-info">Genre</label>
                                    <input type="text" name="genre" id="genre" class="form-control bg-dark text-light border-info" placeholder="e.g. Action, Comedy, Drama">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="year" class="form-label text-info">Year</label>
                                    <input type="number" name="year" id="year" class="form-control bg-dark text-light border-info" placeholder="Release year" min="1900" max="{{ date('Y') + 5 }}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="rating" class="form-label text-info">Your Rating (1-10)</label>
                                    <input type="number" name="rating" id="rating" class="form-control bg-dark text-light border-info" placeholder="Rate this movie" min="1" max="10" step="0.1">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-check mt-4">
                                        <input type="checkbox" name="watched" id="watched" class="form-check-input">
                                        <label for="watched" class="form-check-label text-info">I've watched this movie</label>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-2 mt-4">
                                <button type="submit" class="btn btn-outline-info flex-fill">Add to Library</button>
                                <a href="{{ route('movies.index') }}" class="btn btn-outline-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>