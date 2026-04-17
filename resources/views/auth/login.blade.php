<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    @if (session('warning'))
        <div class="alert alert-warning bg-warning text-dark border-0 mb-4">
            {{ session('warning') }}
        </div>
    @endif

    <h3 class="mb-4 text-center text-info fw-bold">Welcome Back</h3>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-3">
            <label for="email" class="form-label">{{ __('Email Address') }}</label>
            <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label">{{ __('Password') }}</label>
            <input id="password" class="form-control" type="password" name="password" required autocomplete="current-password">
            @error('password')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="mb-3 form-check d-flex justify-content-center">
            <input class="form-check-input" id="remember_me" type="checkbox" name="remember">
            <label class="form-check-label text-secondary" for="remember_me">{{ __('Remember me') }}</label>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-info fw-bold py-2">{{ __('Log in') }}</button>
        </div>

        <div class="text-center mt-4">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-info text-decoration-none small">{{ __('Forgot your password?') }}</a>
                <br>
            @endif
            <p class="text-secondary mt-3">{{ __('Don\'t have an account?') }} <a href="{{ route('register') }}" class="fw-bold">{{ __('Register here') }}</a></p>
        </div>
    </form>
</x-guest-layout>
