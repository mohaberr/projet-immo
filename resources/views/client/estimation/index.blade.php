@extends('layouts.app')

@section('title', __('app.my_estimations') . ' - ImmoPlus')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-calculator me-2"></i>
                    {{ __('app.my_estimations') }}
                </h1>
                <a href="{{ route('client.estimation.create') }}" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>{{ __('app.new_estimation') }}
                </a>
            </div>
        </div>
    </div>

    <!-- Navigation client -->
    <div class="row mb-4">
        <div class="col-12">
            <nav class="nav nav-pills">
                <a class="nav-link" href="{{ route('client.dashboard') }}">
                    <i class="fas fa-tachometer-alt me-1"></i>{{ __('app.dashboard') }}
                </a>
                <a class="nav-link active" href="{{ route('client.estimation.index') }}">
                    <i class="fas fa-list me-1"></i>{{ __('app.my_estimations') }}
                </a>
                <a class="nav-link" href="{{ route('client.estimation.create') }}">
                    <i class="fas fa-plus me-1"></i>{{ __('app.new_estimation') }}
                </a>
            </nav>
        </div>
    </div>

    @if($estimations->count() > 0)
        <div class="row">
            @foreach($estimations as $estimation)
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">
                                <i class="fas fa-home me-2"></i>
                                {{ ucfirst($estimation->property_type) }}
                            </h6>
                            <span class="badge bg-{{ $estimation->status == 'pending' ? 'warning' : ($estimation->status == 'completed' ? 'success' : 'secondary') }}">
                                @switch($estimation->status)
                                    @case('pending')
                                        {{ __('app.pending') }}
                                        @break
                                    @case('completed')
                                        {{ __('app.completed') }}
                                        @break
                                    @default
                                        {{ ucfirst($estimation->status) }}
                                @endswitch
                            </span>
                        </div>
                        <div class="card-body">
                            <p class="text-muted mb-2">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                {{ $estimation->address }}, {{ $estimation->city }}
                            </p>
                            <div class="row mb-3">
                                <div class="col-6">
                                    <small class="text-muted">{{ __('app.surface_area') }}</small>
                                    <div><strong>{{ $estimation->surface_area }}m²</strong></div>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">{{ __('app.requested_on') }}</small>
                                    <div><strong>{{ $estimation->created_at->format('d/m/Y') }}</strong></div>
                                </div>
                            </div>
                            
                            @if($estimation->status == 'completed' && $estimation->estimated_value)
                                <div class="alert alert-success">
                                    <h6 class="mb-1">{{ __('app.estimated_value') }}</h6>
                                    <h4 class="mb-0 text-success">{{ number_format($estimation->estimated_value, 0, ',', ' ') }} €</h4>
                                </div>
                            @else
                                <div class="alert alert-info">
                                    <i class="fas fa-clock me-2"></i>{{ __('app.estimation_in_progress') }}
                                </div>
                            @endif
                        </div>
                        <div class="card-footer">
                            <div class="d-flex justify-content-between">
                                <small class="text-muted">
                                    <i class="fas fa-calendar me-1"></i>
                                    {{ $estimation->created_at->diffForHumans() }}
                                </small>
                                <a href="{{ route('client.estimation.show', $estimation->id) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i>{{ __('app.view_details') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-5">
            <i class="fas fa-calculator fa-3x text-muted mb-3"></i>
            <h4>{{ __('app.no_estimations_yet') }}</h4>
            <p class="text-muted">{{ __('app.start_by_requesting_estimation') }}</p>
            <a href="{{ route('client.estimation.create') }}" class="btn btn-success">
                <i class="fas fa-plus me-2"></i>{{ __('app.request_first_estimation') }}
            </a>
        </div>
    @endif
</div>
@endsection
