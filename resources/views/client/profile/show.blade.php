@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">{{ __('app.my_profile') }}</h1>
                    <p class="text-muted">{{ __('app.manage_profile_information') }}</p>
                </div>
                <a href="{{ route('client.dashboard') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>{{ __('app.back_to_dashboard') }}
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row">
                <!-- Informations du profil -->
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">{{ __('app.profile_information') }}</h5>
                            <a href="{{ route('client.profile.edit') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-edit me-1"></i>{{ __('app.edit_profile') }}
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">{{ __('app.name') }}</label>
                                        <p class="fw-medium">{{ $user->name }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">{{ __('app.email') }}</label>
                                        <p class="fw-medium">{{ $user->email }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">{{ __('app.phone') }}</label>
                                        <p class="fw-medium">{{ $user->phone ?? __('app.not_provided') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">{{ __('app.member_since') }}</label>
                                        <p class="fw-medium">{{ $user->created_at->format('d/m/Y') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">{{ __('app.address') }}</label>
                                        <p class="fw-medium">
                                            @if($user->address)
                                                {{ $user->address }}
                                                @if($user->city || $user->postal_code)
                                                    <br>
                                                    {{ $user->postal_code }} {{ $user->city }}
                                                @endif
                                            @else
                                                {{ __('app.not_provided') }}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions et sécurité -->
                <div class="col-md-4">
                    <!-- Actions rapides -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">{{ __('app.quick_actions') }}</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="{{ route('client.profile.edit') }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-user-edit me-2"></i>{{ __('app.edit_profile') }}
                                </a>
                                <a href="{{ route('client.profile.change-password') }}" class="btn btn-outline-warning btn-sm">
                                    <i class="fas fa-key me-2"></i>{{ __('app.change_password') }}
                                </a>
                                <a href="{{ route('client.favorites') }}" class="btn btn-outline-info btn-sm">
                                    <i class="fas fa-heart me-2"></i>{{ __('app.my_favorites') }}
                                </a>
                                <a href="{{ route('client.estimation.index') }}" class="btn btn-outline-success btn-sm">
                                    <i class="fas fa-calculator me-2"></i>{{ __('app.my_estimations') }}
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Statistiques -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">{{ __('app.my_statistics') }}</h6>
                        </div>
                        <div class="card-body">
                            <div class="text-center">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="border-end">
                                            <h4 class="text-primary mb-0">0</h4>
                                            <small class="text-muted">{{ __('app.favorites') }}</small>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <h4 class="text-success mb-0">0</h4>
                                        <small class="text-muted">{{ __('app.estimations') }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Zone de danger -->
                    <div class="card border-danger">
                        <div class="card-header bg-danger text-white">
                            <h6 class="mb-0">{{ __('app.danger_zone') }}</h6>
                        </div>
                        <div class="card-body">
                            <p class="small text-muted mb-3">{{ __('app.delete_account_warning') }}</p>
                            <button type="button" class="btn btn-outline-danger btn-sm w-100" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                                <i class="fas fa-trash me-2"></i>{{ __('app.delete_account') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmation de suppression -->
<div class="modal fade" id="deleteAccountModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('app.confirm_delete_account') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('client.profile.delete-account') }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        {{ __('app.delete_account_confirmation') }}
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">{{ __('app.password') }}</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                        <div class="form-text">{{ __('app.enter_password_to_confirm') }}</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('app.cancel') }}</button>
                    <button type="submit" class="btn btn-danger">{{ __('app.delete_account') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
