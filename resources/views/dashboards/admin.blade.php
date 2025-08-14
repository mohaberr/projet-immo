@extends('layouts.app')

@section('title', __('app.admin_dashboard') . ' - ImmoPlus')

@section('content')
<div class="container">
    <!-- Header du dashboard -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-shield-alt me-2"></i>
                        {{ __('app.admin_dashboard') }}
                    </h1>
                    <p class="text-muted">{{ __('app.platform_overview') }}</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('properties.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>{{ __('app.add_property') }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger" title="{{ __('app.logout') }}">
                            <i class="fas fa-sign-out-alt me-2"></i>{{ __('app.logout') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques globales -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">{{ __('app.properties') }}</h5>
                            <h2 class="mb-0">{{ $stats['total_properties'] }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-home fa-2x"></i>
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
                            <h5 class="card-title">{{ __('app.users') }}</h5>
                            <h2 class="mb-0">{{ $stats['total_users'] }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x"></i>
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
                            <h5 class="card-title">{{ __('app.brokers') }}</h5>
                            <h2 class="mb-0">{{ $stats['total_courtiers'] }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-user-tie fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">{{ __('app.clients') }}</h5>
                            <h2 class="mb-0">{{ $stats['total_clients'] }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-user fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Top Courtiers -->
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-trophy me-2"></i>
                        {{ __('app.top_brokers') }}
                    </h5>
                </div>
                <div class="card-body">
                    @if($topCourtiers->count() > 0)
                        @foreach($topCourtiers as $courtier)
                            <div class="d-flex justify-content-between align-items-center py-2 @if(!$loop->last) border-bottom @endif">
                                <div>
                                    <h6 class="mb-0">{{ $courtier->name }}</h6>
                                    <small class="text-muted">{{ $courtier->email }}</small>
                                </div>
                                <span class="badge bg-primary">
                                    {{ $courtier->properties_count }} {{ __('app.properties') }}
                                </span>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted text-center">{{ __('app.no_active_brokers') }}</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Propriétés récentes -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-building me-2"></i>
                        {{ __('app.recent_properties') }}
                    </h5>
                    <a href="{{ route('properties.index') }}" class="btn btn-outline-primary btn-sm">
                        {{ __('app.view_all') }}
                    </a>
                </div>
                <div class="card-body">
                    @if($recentProperties->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>{{ __('app.property') }}</th>
                                        <th>{{ __('app.broker') }}</th>
                                        <th>{{ __('app.type') }}</th>
                                        <th>{{ __('app.price') }}</th>
                                        <th>{{ __('app.status') }}</th>
                                        <th>{{ __('app.date') }}</th>
                                        <th>{{ __('app.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentProperties as $property)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($property->mainImage)
                                                        <img src="{{ $property->mainImage->full_image_url }}" 
                                                             alt="{{ $property->title }}" 
                                                             class="rounded me-2" 
                                                             style="width: 40px; height: 40px; object-fit: cover;">
                                                    @endif
                                                    <div>
                                                        <h6 class="mb-0 small">{{ Str::limit($property->title, 30) }}</h6>
                                                        <small class="text-muted">{{ $property->city }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">
                                                    {{ $property->user->name }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark">
                                                    {{ ucfirst($property->type) }}
                                                </span>
                                            </td>
                                            <td>
                                                <small>{{ $property->formatted_price }}</small>
                                            </td>
                                            <td>
                                                <span class="badge 
                                                    @switch($property->status)
                                                        @case('disponible') bg-success @break
                                                        @case('sous_offre') bg-warning @break
                                                        @case('vendu') bg-secondary @break
                                                        @case('loue') bg-info @break
                                                    @endswitch">
                                                    {{ ucfirst($property->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <small>{{ $property->created_at->format('d/m/Y') }}</small>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('properties.show', $property) }}" 
                                                       class="btn btn-outline-primary btn-sm">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('properties.edit', $property) }}" 
                                                       class="btn btn-outline-warning btn-sm">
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
                            <h5>{{ __('app.no_properties') }}</h5>
                            <p class="text-muted">{{ __('app.no_properties_added') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Gestion avancée (pour plus tard) -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-cogs me-2"></i>
                        {{ __('app.advanced_management') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center mb-3">
                            <a href="#" class="btn btn-outline-primary btn-lg w-100">
                                <i class="fas fa-users fa-2x d-block mb-2"></i>
                                {{ __('app.manage_users') }}
                            </a>
                        </div>
                        <div class="col-md-3 text-center mb-3">
                            <a href="#" class="btn btn-outline-success btn-lg w-100">
                                <i class="fas fa-chart-bar fa-2x d-block mb-2"></i>
                                {{ __('app.statistics') }}
                            </a>
                        </div>
                        <div class="col-md-3 text-center mb-3">
                            <a href="#" class="btn btn-outline-warning btn-lg w-100">
                                <i class="fas fa-cog fa-2x d-block mb-2"></i>
                                {{ __('app.settings') }}
                            </a>
                        </div>
                        <div class="col-md-3 text-center mb-3">
                            <a href="#" class="btn btn-outline-info btn-lg w-100">
                                <i class="fas fa-file-alt fa-2x d-block mb-2"></i>
                                {{ __('app.reports') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
