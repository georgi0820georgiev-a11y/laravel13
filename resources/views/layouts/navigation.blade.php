<nav class="navbar navbar-expand-lg navbar-dark bg-secondary shadow-sm py-3">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold text-light" href="{{ route('movies.index') }}">MovieShelf</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link text-light {{ request()->routeIs('movies.index') ? 'active' : '' }}" href="{{ route('movies.index') }}">My Library</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-light" href="{{ route('movies.search.tmdb') }}">Discover</a>
                </li>
            </ul>
            <form class="d-flex me-3" role="search" action="{{ route('movies.search.tmdb') }}" method="GET">
                <input class="form-control bg-dark text-light border-info me-2" name="q" type="search" placeholder="Search movies..." value="{{ request('q') }}">
                <button class="btn btn-outline-info" type="submit">Search</button>
            </form>
            @auth
                <div class="dropdown">
                    <button class="btn btn-outline-info dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        {{ Auth::user()->name }} <i class='bx bx-user'></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end bg-dark">
                        <li><a class="dropdown-item text-light" href="{{ route('profile.edit') }}">Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-light">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <a class="btn btn-outline-info me-2" href="{{ route('login') }}">Login</a>
                @if (Route::has('register'))
                    <a class="btn btn-info" href="{{ route('register') }}">Register</a>
                @endif
            @endauth
        </div>
    </div>
</nav>
