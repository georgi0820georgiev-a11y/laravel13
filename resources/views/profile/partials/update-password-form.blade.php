<div>
    <h5 class="text-info fw-bold mb-3">{{ __('Update Password') }}</h5>
    <p class="text-secondary small mb-4">{{ __('Ensure your account is using a long, random password to stay secure.') }}</p>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="mb-3">
            <label for="update_password_current_password" class="form-label text-info">{{ __('Current Password') }}</label>
            <input id="update_password_current_password" name="current_password" type="password" class="form-control bg-dark text-light border-info" autocomplete="current-password">
            @error('updatePassword.current_password')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="update_password_password" class="form-label text-info">{{ __('New Password') }}</label>
            <input id="update_password_password" name="password" type="password" class="form-control bg-dark text-light border-info" autocomplete="new-password">
            @error('updatePassword.password')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="update_password_password_confirmation" class="form-label text-info">{{ __('Confirm Password') }}</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control bg-dark text-light border-info" autocomplete="new-password">
            @error('updatePassword.password_confirmation')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex align-items-center gap-2">
            <button type="submit" class="btn btn-info fw-bold">{{ __('Update Password') }}</button>
            @if (session('status') === 'password-updated')
                <span class="text-success small" id="password-status">{{ __('✓ Password updated successfully') }}</span>
                <script>
                    setTimeout(() => {
                        document.getElementById('password-status').style.display = 'none';
                    }, 2000);
                </script>
            @endif
        </div>
    </form>
</div