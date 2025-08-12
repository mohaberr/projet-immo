@extends('layouts.app')

@section('title', __('app.site_title'))

@section('content')
<!-- Hero Section -->
<section class="hero-section bg-primary text-white py-5 mb-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">{{ __('app.find_dream_home') }}</h1>
                <p class="lead mb-4">{{ __('app.properties_available', ['count' => $stats['total_properties']]) }}</p>
                
                <!-- Barre de recherche -->
                <div class="search-bar bg-white p-4 rounded shadow">
                    <form action="{{ route('properties.index') }}" method="GET" class="row g-3">
                        <div class="col-md-3">
                            <select name="type" class="form-select">
                                <option value="">{{ __('app.property_type') }}</option>
                                <option value="appartement">{{ __('app.property_types.appartement') }}</option>
                                <option value="maison">{{ __('app.property_types.maison') }}</option>
                                <option value="terrain">{{ __('app.property_types.terrain') }}</option>
                                <option value="commercial">{{ __('app.property_types.commercial') }}</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="transaction_type" class="form-select">
                                <option value="">{{ __('app.transaction') }}</option>
                                <option value="vente">{{ __('app.transaction_types.vente') }}</option>
                                <option value="location">{{ __('app.transaction_types.location') }}</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="city" class="form-control" placeholder="{{ __('app.city') }}">
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-2"></i>{{ __('app.search') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                     alt="{{ __('app.modern_house') }}" class="img-fluid rounded shadow" style="max-height: 400px;">
            </div>
        </div>
    </div>
</section>

<!-- Statistiques -->
<section class="stats-section py-5 bg-light">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="stat-card">
                    <i class="fas fa-home fa-3x text-primary mb-3"></i>
                    <h3 class="fw-bold">{{ $stats['total_properties'] }}</h3>
                    <p class="text-muted">{{ __('app.properties_available_count') }}</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="stat-card">
                    <i class="fas fa-handshake fa-3x text-success mb-3"></i>
                    <h3 class="fw-bold">{{ $stats['total_sales'] }}</h3>
                    <p class="text-muted">{{ __('app.sales_completed') }}</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="stat-card">
                    <i class="fas fa-key fa-3x text-info mb-3"></i>
                    <h3 class="fw-bold">{{ $stats['total_rentals'] }}</h3>
                    <p class="text-muted">{{ __('app.active_rentals') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Propriétés en vedette -->
@if($featuredProperties->count() > 0)
<section class="featured-properties py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2 class="display-5 fw-bold">{{ __('app.featured_properties') }}</h2>
                <p class="lead text-muted">{{ __('app.featured_properties_desc') }}</p>
            </div>
        </div>
        
        <div class="row">
            @foreach($featuredProperties as $property)
                <div class="col-lg-4 col-md-6 mb-4">
                    @include('components.property-card', ['property' => $property])
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Propriétés récentes -->
@if($recentProperties->count() > 0)
<section class="recent-properties py-5 bg-light">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2 class="display-5 fw-bold">{{ __('app.latest_properties') }}</h2>
                <p class="lead text-muted">{{ __('app.latest_properties_desc') }}</p>
            </div>
        </div>
        
        <div class="row">
            @foreach($recentProperties as $property)
                <div class="col-lg-3 col-md-6 mb-4">
                    @include('components.property-card', ['property' => $property])
                </div>
            @endforeach
        </div>
        
        <div class="text-center mt-4">
            <a href="{{ route('properties.index') }}" class="btn btn-primary btn-lg">
                {{ __('app.view_all_properties') }} <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>
@endif

<!-- Services -->
<section class="services py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="display-5 fw-bold">{{ __('app.our_services') }}</h2>
                <p class="lead text-muted">{{ __('app.our_services_desc') }}</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="service-card text-center p-4 h-100 border rounded shadow-sm">
                    <i class="fas fa-home fa-3x text-primary mb-3"></i>
                    <h4>{{ __('app.real_estate_sale') }}</h4>
                    <p class="text-muted">{{ __('app.real_estate_sale_desc') }}</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="service-card text-center p-4 h-100 border rounded shadow-sm">
                    <i class="fas fa-key fa-3x text-success mb-3"></i>
                    <h4>{{ __('app.rental') }}</h4>
                    <p class="text-muted">{{ __('app.rental_management_desc') }}</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="service-card text-center p-4 h-100 border rounded shadow-sm">
                    <i class="fas fa-calculator fa-3x text-info mb-3"></i>
                    <h4>{{ __('app.estimation') }}</h4>
                    <p class="text-muted">{{ __('app.estimation_desc') }}</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="service-card text-center p-4 h-100 border rounded shadow-sm">
                    <i class="fas fa-handshake fa-3x text-warning mb-3"></i>
                    <h4>{{ __('app.advice') }}</h4>
                    <p class="text-muted">{{ __('app.advice_desc') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="cta-section bg-primary text-white py-5">
    <div class="container text-center">
        <h2 class="display-5 fw-bold mb-4">{{ __('app.ready_to_start') }}</h2>
        <p class="lead mb-4">{{ __('app.join_satisfied_clients') }}</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('properties.index') }}" class="btn btn-light btn-lg">
                <i class="fas fa-search me-2"></i>{{ __('app.browse_properties') }}
            </a>
            <a href="{{ route('register', 'courtier') }}" class="btn btn-outline-light btn-lg">
                <i class="fas fa-user-tie me-2"></i>{{ __('app.become_broker') }}
            </a>
        </div>
    </div>
</section>
@endsection
