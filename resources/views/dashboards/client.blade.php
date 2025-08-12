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
                    <a href="{{ route('properties.index') }}" class="btn btn-primary me-2">
                        <i class="fas fa-search me-2"></i>{{ __('app.search_property') }}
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
                    <h5 class="card-title">{{ __('app.search') }}</h5>
                    <p class="card-text">{{ __('app.find_perfect_property') }}</p>
                    <a href="{{ route('properties.index') }}" class="btn btn-primary">
                        {{ __('app.start_search') }}
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-star fa-3x text-warning mb-3"></i>
                    <h5 class="card-title">{{ __('app.my_favorites') }}</h5>
                    <p class="card-text">{{ __('app.find_favorite_properties') }}</p>
                    <a href="#" class="btn btn-warning">
                        {{ __('app.view_favorites') }}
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
                    <a href="#" class="btn btn-success">
                        {{ __('app.request_estimation') }}
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-envelope fa-3x text-info mb-3"></i>
                    <h5 class="card-title">{{ __('app.contact') }}</h5>
                    <p class="card-text">{{ __('app.contact_experts') }}</p>
                    <a href="#" class="btn btn-info">
                        Nous contacter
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
                        Propriétés Recommandées
                    </h5>
                    <a href="{{ route('properties.index') }}" class="btn btn-outline-primary btn-sm">
                        Voir toutes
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
                        Conseils Immobiliers
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="fas fa-home me-2 text-primary"></i>
                                        Comment bien choisir son logement ?
                                    </h6>
                                    <p class="card-text small">
                                        Les critères essentiels à prendre en compte lors de votre recherche.
                                    </p>
                                    <a href="#" class="btn btn-sm btn-outline-primary">Lire plus</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="fas fa-percentage me-2 text-success"></i>
                                        Négocier le prix d'achat
                                    </h6>
                                    <p class="card-text small">
                                        Stratégies pour obtenir le meilleur prix lors de votre achat.
                                    </p>
                                    <a href="#" class="btn btn-sm btn-outline-success">Lire plus</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="fas fa-file-contract me-2 text-info"></i>
                                        Les étapes d'un achat immobilier
                                    </h6>
                                    <p class="card-text small">
                                        De la recherche à la signature, toutes les étapes détaillées.
                                    </p>
                                    <a href="#" class="btn btn-sm btn-outline-info">Lire plus</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="fas fa-chart-line me-2 text-warning"></i>
                                        Tendances du marché
                                    </h6>
                                    <p class="card-text small">
                                        Analyse des prix et évolutions du marché immobilier.
                                    </p>
                                    <a href="#" class="btn btn-sm btn-outline-warning">Lire plus</a>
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
                        Mon Profil
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-user-circle fa-4x text-muted"></i>
                        <h6 class="mt-2">{{ auth()->user()->name }}</h6>
                        <span class="badge bg-primary">{{ ucfirst(auth()->user()->role) }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Email:</strong><br>
                        <small class="text-muted">{{ auth()->user()->email }}</small>
                    </div>
                    
                    @if(auth()->user()->phone)
                    <div class="mb-3">
                        <strong>Téléphone:</strong><br>
                        <small class="text-muted">{{ auth()->user()->phone }}</small>
                    </div>
                    @endif
                    
                    <div class="mb-3">
                        <strong>Membre depuis:</strong><br>
                        <small class="text-muted">{{ auth()->user()->created_at->format('d/m/Y') }}</small>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <a href="#" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-edit me-2"></i>Modifier le profil
                        </a>
                        <a href="#" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-cog me-2"></i>Paramètres
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="mt-2">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                <i class="fas fa-sign-out-alt me-2"></i>Se déconnecter
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
