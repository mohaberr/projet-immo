@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">{{ __('app.my_profile') }}</h1>
                    <p class="text-muted">{{ __('app.manage_broker_profile') }}</p>
                </div>
                <a href="{{ route('courtier.dashboard') }}" class="btn btn-outline-secondary">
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
                            <h5 class="mb-0">{{ __('app.broker_information') }}</h5>
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                                <i class="fas fa-edit me-1"></i>{{ __('app.edit_profile') }}
                            </button>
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
                                        <label class="form-label text-muted">{{ __('app.license_number') }}</label>
                                        <p class="fw-medium">{{ $user->license_number ?? __('app.not_provided') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">{{ __('app.member_since') }}</label>
                                        <p class="fw-medium">{{ $user->created_at->format('d/m/Y') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">{{ __('app.status') }}</label>
                                        <span class="badge bg-{{ $user->is_active ? 'success' : 'danger' }}">
                                            {{ $user->is_active ? __('app.active') : __('app.inactive') }}
                                        </span>
                                    </div>
                                </div>
                                @if($user->bio)
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">{{ __('app.bio') }}</label>
                                        <p class="fw-medium">{{ $user->bio }}</p>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Statistiques des propriétés -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="mb-0">{{ __('app.property_statistics') }}</h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-md-3">
                                    <div class="border-end">
                                        <h3 class="text-primary mb-1">{{ $stats['total_properties'] }}</h3>
                                        <small class="text-muted">{{ __('app.total_properties') }}</small>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="border-end">
                                        <h3 class="text-success mb-1">{{ $stats['active_properties'] }}</h3>
                                        <small class="text-muted">{{ __('app.active_properties') }}</small>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="border-end">
                                        <h3 class="text-warning mb-1">{{ $stats['sold_properties'] }}</h3>
                                        <small class="text-muted">{{ __('app.sold_properties') }}</small>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <h3 class="text-info mb-1">{{ number_format($stats['total_views']) }}</h3>
                                    <small class="text-muted">{{ __('app.total_views') }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions et paramètres -->
                <div class="col-md-4">
                    <!-- Actions rapides -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">{{ __('app.quick_actions') }}</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                                    <i class="fas fa-user-edit me-2"></i>{{ __('app.edit_profile') }}
                                </button>
                                <button class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                                    <i class="fas fa-key me-2"></i>{{ __('app.change_password') }}
                                </button>
                                <a href="{{ route('courtier.properties.index') }}" class="btn btn-outline-info btn-sm">
                                    <i class="fas fa-building me-2"></i>{{ __('app.manage_properties') }}
                                </a>
                                <a href="{{ route('courtier.reports') }}" class="btn btn-outline-success btn-sm">
                                    <i class="fas fa-chart-bar me-2"></i>{{ __('app.view_reports') }}
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Activité récente -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">{{ __('app.recent_activity') }}</h6>
                        </div>
                        <div class="card-body">
                            <div class="text-center text-muted">
                                <i class="fas fa-clock fa-2x mb-3"></i>
                                <p class="small">{{ __('app.no_recent_activity') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Informations de contact -->
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">{{ __('app.contact_information') }}</h6>
                        </div>
                        <div class="card-body">
                            @if($user->phone)
                            <div class="mb-2">
                                <i class="fas fa-phone text-primary me-2"></i>
                                <span>{{ $user->phone }}</span>
                            </div>
                            @endif
                            <div class="mb-2">
                                <i class="fas fa-envelope text-primary me-2"></i>
                                <span>{{ $user->email }}</span>
                            </div>
                            @if($user->address)
                            <div class="mb-2">
                                <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                <span>{{ $user->address }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal d'édition du profil -->
<div class="modal fade" id="editProfileModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('app.edit_profile') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('courtier.profile.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">{{ __('app.name') }} <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ $user->name }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">{{ __('app.email') }} <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ $user->email }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="phone" class="form-label">{{ __('app.phone') }}</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="{{ $user->phone }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="license_number" class="form-label">{{ __('app.license_number') }}</label>
                                <input type="text" class="form-control" id="license_number" name="license_number" value="{{ $user->license_number }}">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="bio" class="form-label">{{ __('app.bio') }}</label>
                                <textarea class="form-control" id="bio" name="bio" rows="3">{{ $user->bio }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('app.cancel') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('app.save_changes') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal de changement de mot de passe -->
<div class="modal fade" id="changePasswordModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('app.change_password') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('courtier.profile.update-password') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="current_password" class="form-label">{{ __('app.current_password') }} <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">{{ __('app.new_password') }} <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password" name="password" required minlength="8">
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">{{ __('app.confirm_new_password') }} <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('app.cancel') }}</button>
                    <button type="submit" class="btn btn-warning">{{ __('app.update_password') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
