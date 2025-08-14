@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header avec bienvenue -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">{{ __('app.courtier_dashboard') }}</h1>
            <p class="text-muted">{{ __('app.welcome') }}, {{ auth()->user()->name }}</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('courtier.properties.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>{{ __('app.add_property') }}
            </a>
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-danger">
                    <i class="fas fa-sign-out-alt me-2"></i>{{ __('app.logout') }}
                </button>
            </form>
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-cog"></i>
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('courtier.profile') }}">
                        <i class="fas fa-user me-2"></i>{{ __('app.my_profile') }}
                    </a></li>
                    <li><a class="dropdown-item" href="{{ route('courtier.reports') }}">
                        <i class="fas fa-chart-bar me-2"></i>{{ __('app.reports') }}
                    </a></li>
                </ul>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h3 class="mb-0">{{ $stats['total_properties'] }}</h3>
                            <p class="mb-0">{{ __('app.total') }}</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-home fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h3 class="mb-0">{{ $stats['available_properties'] }}</h3>
                            <p class="mb-0">{{ __('app.available') }}</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-check-circle fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h3 class="mb-0">{{ $stats['sold_properties'] }}</h3>
                            <p class="mb-0">{{ __('app.sold') }}</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-dollar-sign fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h3 class="mb-0">{{ $stats['rented_properties'] }}</h3>
                            <p class="mb-0">{{ __('app.rented') }}</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-key fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Mes propriétés récentes -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-building me-2"></i>{{ __('app.my_recent_properties') }}
                    </h5>
                    <a href="{{ route('courtier.properties.index') }}" class="btn btn-outline-primary btn-sm">
                        {{ __('app.view_all') }}
                    </a>
                </div>
                <div class="card-body">
                    @if($myProperties->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>{{ __('app.property') }}</th>
                                        <th>{{ __('app.type') }}</th>
                                        <th>{{ __('app.price') }}</th>
                                        <th>{{ __('app.status') }}</th>
                                        <th>{{ __('app.views') }}</th>
                                        <th>{{ __('app.date') }}</th>
                                        <th>{{ __('app.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($myProperties as $property)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($property->images->count() > 0)
                                                    <img src="{{ Storage::url($property->images->first()->image_path) }}" 
                                                         class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                                @else
                                                    <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center" 
                                                         style="width: 40px; height: 40px;">
                                                        <i class="fas fa-home text-muted"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="fw-medium">{{ Str::limit($property->title, 30) }}</div>
                                                    <small class="text-muted">{{ $property->city }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                {{ __('app.property_types.' . $property->type) }}
                                            </span>
                                        </td>
                                        <td class="fw-medium">{{ number_format($property->price, 0, ',', ' ') }} €</td>
                                        <td>
                                            @php
                                                $statusColors = [
                                                    'disponible' => 'success',
                                                    'sous_offre' => 'warning',
                                                    'vendu' => 'danger',
                                                    'loue' => 'info',
                                                    'draft' => 'secondary'
                                                ];
                                            @endphp
                                            <span class="badge bg-{{ $statusColors[$property->status] ?? 'secondary' }}">
                                                {{ __('app.property_status.' . $property->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <i class="fas fa-eye text-muted me-1"></i>{{ $property->views }}
                                        </td>
                                        <td>{{ $property->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('courtier.properties.show', $property) }}" 
                                                   class="btn btn-outline-primary" title="{{ __('app.view') }}">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('courtier.properties.edit', $property) }}" 
                                                   class="btn btn-outline-warning" title="{{ __('app.edit') }}">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-home fa-3x text-muted mb-3"></i>
                            <h6 class="text-muted">{{ __('app.no_properties_yet') }}</h6>
                            <p class="text-muted">{{ __('app.add_first_property_description') }}</p>
                            <a href="{{ route('courtier.properties.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>{{ __('app.add_first_property') }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Actions rapides et informations -->
        <div class="col-lg-4 mb-4">
            <!-- Actions rapides -->
            <div class="card mb-3">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-bolt me-2"></i>{{ __('app.quick_actions') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('courtier.properties.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>{{ __('app.add_property') }}
                        </a>
                        <a href="{{ route('courtier.properties.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-list me-2"></i>{{ __('app.manage_properties') }}
                        </a>
                        <a href="{{ route('courtier.reports') }}" class="btn btn-outline-info">
                            <i class="fas fa-chart-bar me-2"></i>{{ __('app.view_reports') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Informations de profil -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-user-tie me-2"></i>{{ __('app.broker_information') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-user-circle fa-3x text-primary"></i>
                        <h6 class="mt-2">{{ auth()->user()->name }}</h6>
                        <span class="badge bg-primary">{{ __('app.courtier') }}</span>
                    </div>
                    
                    @if(auth()->user()->license_number)
                    <div class="mb-2">
                        <strong>{{ __('app.license_number') }}:</strong><br>
                        <small class="text-muted">{{ auth()->user()->license_number }}</small>
                    </div>
                    @endif
                    
                    <div class="mb-2">
                        <strong>{{ __('app.member_since') }}:</strong><br>
                        <small class="text-muted">{{ auth()->user()->created_at->format('d/m/Y') }}</small>
                    </div>
                    
                    <div class="mt-3">
                        <a href="{{ route('courtier.profile') }}" class="btn btn-outline-primary btn-sm w-100">
                            <i class="fas fa-edit me-2"></i>{{ __('app.edit_profile') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
