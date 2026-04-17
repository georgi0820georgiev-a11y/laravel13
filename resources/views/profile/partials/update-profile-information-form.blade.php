<div>
    <h5 class="text-info fw-bold mb-3">{{ __('Profile Information') }}</h5>
    <p class="text-secondary small mb-4">{{ __('Update your name and email address.') }}</p>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        <div class="mb-3">
            <label for="name" class="form-label text-info">{{ __('Name') }}</label>
            <input id="name" name="name" type="text" class="form-control bg-dark text-light border-info" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            @error('name')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label text-info">{{ __('Email Address') }}</label>
            <input id="email" name="email" type="email" class="form-control bg-dark text-light border-info" value="{{ old('email', $user->email) }}" required autocomplete="username">
            @error('email')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="alert alert-warning bg-warning bg-opacity-10 border-warning text-warning mt-3 small">
                    <p class="mb-0">{{ __('Your email address is unverified.') }}</p>
                    <button form="send-verification" type="submit" class="btn btn-link btn-sm text-warning p-0 mt-2">{{ __('Click here to re-send the verification email.') }}</button>
                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-success mb-0">{{ __('A new verification link has been sent to your email address.') }}</p>
                    @endif
                </div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-2">
            <button type="submit" class="btn btn-info fw-bold">{{ __('Save Changes') }}</button>
            @if (session('status') === 'profile-updated')
                <span class="text-success small" id="status-message">{{ __('✓ Saved successfully') }}</span>
                <script>
                    setTimeout(() => {
                        document.getElementById('status-message').style.display = 'none';
                    }, 2000);
                </script>
            @endif
        </div>
    </form>
</div>

