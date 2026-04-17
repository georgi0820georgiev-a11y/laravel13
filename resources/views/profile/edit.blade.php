<x-app-layout>
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-lg bg-dark text-light">
                    <div class="card-header bg-secondary border-0 py-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="mb-0 text-info fw-bold">{{ __('Account Settings') }}</h2>
                                <p class="text-secondary small mt-2 mb-0">{{ __('Manage your profile, password, and account.') }}</p>
                            </div>
                            <a href="{{ route('movies.index') }}" class="btn btn-outline-info btn-sm">{{ __('Back to Movies') }}</a>
                        </div>
                    </div>
                    <div class="card-body p-5">
                        <div class="row g-5">
                            <div class="col-12">
                                @include('profile.partials.update-profile-information-form')
                            </div>
                            <div class="col-12">
                                <hr class="border-secondary">
                            </div>
                            <div class="col-12">
                                @include('profile.partials.update-password-form')
                            </div>
                            <div class="col-12">
                                <hr class="border-secondary">
                            </div>
                            <div class="col-12">
                                @include('profile.partials.delete-user-form')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>