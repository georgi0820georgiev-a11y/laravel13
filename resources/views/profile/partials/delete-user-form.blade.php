<div>
    <h5 class="text-danger fw-bold mb-3">{{ __('Delete Account') }}</h5>
    <p class="text-secondary small mb-4">{{ __('Once your account is deleted, all of its resources and data will be permanently deleted.') }}</p>

    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
        {{ __('Delete Account') }}
    </button>

    <!-- Delete Account Modal -->
    <div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-light border-danger">
                <div class="modal-header border-danger">
                    <h5 class="modal-title text-danger fw-bold" id="deleteAccountLabel">{{ __('Delete Your Account?') }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-secondary mb-3">{{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm deletion.') }}</p>

                    <form method="post" action="{{ route('profile.destroy') }}">
                        @csrf
                        @method('delete')

                        <div class="mb-3">
                            <label for="password" class="form-label text-danger">{{ __('Password') }}</label>
                            <input id="password" name="password" type="password" class="form-control bg-dark text-light border-danger" placeholder="{{ __('Enter your password') }}" required>
                            @error('userDeletion.password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                            <button type="submit" class="btn btn-danger fw-bold">{{ __('Delete Account') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

