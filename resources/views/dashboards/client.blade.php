@extends('layouts.app')

@section('title', __('app.dashboard') . ' ' . __('app.client') . ' - ImmoPlus')

@section('content')
<div class="container">
    <!-- Header du dashboard -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-user me-2"></i>
                        {{ __('app.client_space') }}
                    </h1>
                    <p class="text-muted">{{ __('app.welcome') }} {{ auth()->user()->name }}</p>
                </div>
                <div>
                    <a href="{{ route('client.search') }}" class="btn btn-primary me-2">
                        <i class="fas fa-search me-2"></i>{{ __('app.search_properties') }}
                    </a>
                    <a href="{{ route('client.favorites') }}" class="btn btn-outline-primary me-2">
                        <i class="fas fa-heart me-2"></i>{{ __('app.my_favorites') }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="fas fa-sign-out-alt me-2"></i>{{ __('app.logout') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions rapides -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-search fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">{{ __('app.search_properties') }}</h5>
                    <p class="card-text">{{ __('app.find_perfect_property') }}</p>
                    <a href="{{ route('client.search') }}" class="btn btn-primary">
                        {{ __('app.start_search') }}
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-heart fa-3x text-danger mb-3"></i>
                    <h5 class="card-title">{{ __('app.my_favorites') }}</h5>
                    <p class="card-text">{{ __('app.manage_favorite_properties') }}</p>
                    <a href="{{ route('client.favorites') }}" class="btn btn-outline-danger">
                        {{ __('app.view_favorites') }}
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-history fa-3x text-info mb-3"></i>
                    <h5 class="card-title">{{ __('app.consultation_history') }}</h5>
                    <p class="card-text">{{ __('app.view_consulted_properties') }}</p>
                    <a href="{{ route('client.history') }}" class="btn btn-outline-info">
                        {{ __('app.view_history') }}
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-envelope fa-3x text-success mb-3"></i>
                    <h5 class="card-title">{{ __('app.my_contacts') }}</h5>
                    <p class="card-text">{{ __('app.manage_broker_contacts') }}</p>
                    <a href="{{ route('client.contacts') }}" class="btn btn-outline-success">
                        {{ __('app.view_contacts') }}
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-calculator fa-3x text-success mb-3"></i>
                    <h5 class="card-title">{{ __('app.estimation') }}</h5>
                    <p class="card-text">{{ __('app.estimate_property_value') }}</p>
                    <a href="{{ route('client.estimation.create') }}" class="btn btn-success">
                        {{ __('app.request_estimation') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Propriétés recommandées -->
    @if($favoriteProperties->count() > 0)
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-heart me-2"></i>
                        {{ __('app.recommended_properties') }}
                    </h5>
                    <a href="{{ route('properties.index') }}" class="btn btn-outline-primary btn-sm">
                        {{ __('app.view_all') }}
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($favoriteProperties as $property)
                            <div class="col-lg-4 col-md-6 mb-4">
                                @include('components.property-card', ['property' => $property])
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Conseils et actualités -->
    <div class="row mt-4">
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-lightbulb me-2"></i>
                        {{ __('app.real_estate_tips') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="fas fa-home me-2 text-primary"></i>
                                        {{ __('app.how_to_choose_home') }}
                                    </h6>
                                    <p class="card-text small">
                                        {{ __('app.essential_criteria_search') }}
                                    </p>
                                    <a href="#" class="btn btn-sm btn-outline-primary">{{ __('app.read_more') }}</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="fas fa-percentage me-2 text-success"></i>
                                        {{ __('app.negotiate_purchase_price') }}
                                    </h6>
                                    <p class="card-text small">
                                        {{ __('app.strategies_best_price') }}
                                    </p>
                                    <a href="#" class="btn btn-sm btn-outline-success">{{ __('app.read_more') }}</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="fas fa-file-contract me-2 text-info"></i>
                                        {{ __('app.real_estate_purchase_steps') }}
                                    </h6>
                                    <p class="card-text small">
                                        {{ __('app.from_search_to_signature') }}
                                    </p>
                                    <a href="#" class="btn btn-sm btn-outline-info">{{ __('app.read_more') }}</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="fas fa-chart-line me-2 text-warning"></i>
                                        {{ __('app.market_trends') }}
                                    </h6>
                                    <p class="card-text small">
                                        {{ __('app.price_analysis_market') }}
                                    </p>
                                    <a href="#" class="btn btn-sm btn-outline-warning">{{ __('app.read_more') }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informations de profil -->
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-user-circle me-2"></i>
                        {{ __('app.my_profile') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-user-circle fa-4x text-muted"></i>
                        <h6 class="mt-2">{{ auth()->user()->name }}</h6>
                        <span class="badge bg-primary">{{ ucfirst(auth()->user()->role) }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>{{ __('app.email') }}:</strong><br>
                        <small class="text-muted">{{ auth()->user()->email }}</small>
                    </div>
                    
                    @if(auth()->user()->phone)
                    <div class="mb-3">
                        <strong>{{ __('app.phone') }}:</strong><br>
                        <small class="text-muted">{{ auth()->user()->phone }}</small>
                    </div>
                    @endif
                    
                    <div class="mb-3">
                        <strong>{{ __('app.member_since') }}:</strong><br>
                        <small class="text-muted">{{ auth()->user()->created_at->format('d/m/Y') }}</small>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <a href="{{ route('client.profile') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-edit me-2"></i>{{ __('app.edit_profile') }}
                        </a>
                        <a href="{{ route('client.profile') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-cog me-2"></i>{{ __('app.settings') }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="mt-2">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                <i class="fas fa-sign-out-alt me-2"></i>{{ __('app.logout') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
