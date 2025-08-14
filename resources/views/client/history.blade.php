@extends('layouts.app')

@section('title', __('app.consultation_history') . ' - ImmoPlus')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-history me-2"></i>
                    {{ __('app.consultation_history') }}
                </h1>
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
                <a class="nav-link" href="{{ route('client.favorites') }}">
                    <i class="fas fa-heart me-1"></i>{{ __('app.favorites') }}
                </a>
                <a class="nav-link" href="{{ route('client.search') }}">
                    <i class="fas fa-search me-1"></i>{{ __('app.search') }}
                </a>
                <a class="nav-link active" href="{{ route('client.history') }}">
                    <i class="fas fa-history me-1"></i>{{ __('app.history') }}
                </a>
                <a class="nav-link" href="{{ route('client.contacts') }}">
                    <i class="fas fa-envelope me-1"></i>{{ __('app.contacts') }}
                </a>
            </nav>
        </div>
    </div>

    <!-- Propriétés consultées -->
    @if($viewedProperties->count() > 0)
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">{{ __('app.popular_properties') }}</h5>
                        <small class="text-muted">{{ __('app.properties_most_viewed') }}</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            @foreach($viewedProperties as $property)
                <div class="col-lg-6 mb-4">
                    <div class="card property-card h-100">
                        <div class="row g-0 h-100">
                            <div class="col-md-5">
                                @if($property->mainImage)
                                    <img src="{{ $property->mainImage->full_image_url }}" 
                                         class="img-fluid h-100 w-100" 
                                         alt="{{ $property->title }}"
                                         style="object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center h-100">
                                        <i class="fas fa-home fa-3x text-muted"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-7">
                                <div class="card-body d-flex flex-column h-100">
                                    <h5 class="card-title">{{ Str::limit($property->title, 40) }}</h5>
                                    <p class="text-muted mb-2">
                                        <i class="fas fa-map-marker-alt me-1"></i>{{ $property->city }}
                                    </p>
                                    <p class="card-text flex-grow-1">
                                        {{ Str::limit($property->description, 80) }}
                                    </p>
                                    
                                    <div class="property-details mb-3">
                                        <small class="text-muted">
                                            @if($property->bedrooms)
                                                <i class="fas fa-bed me-1"></i>{{ $property->bedrooms }} • 
                                            @endif
                                            @if($property->bathrooms)
                                                <i class="fas fa-bath me-1"></i>{{ $property->bathrooms }} • 
                                            @endif
                                            <i class="fas fa-ruler-combined me-1"></i>{{ $property->surface_area }}m²
                                        </small>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div>
                                            <h6 class="text-primary mb-0">{{ $property->formatted_price }}</h6>
                                            <small class="text-muted">{{ ucfirst($property->transaction_type) }}</small>
                                        </div>
                                        <div class="text-end">
                                            <small class="text-muted">
                                                <i class="fas fa-eye me-1"></i>{{ $property->views }} {{ __('app.views') }}
                                            </small>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-2">
                                        <a href="{{ route('properties.show', $property) }}" class="btn btn-primary btn-sm flex-grow-1">
                                            <i class="fas fa-eye me-1"></i>{{ __('app.view') }}
                                        </a>
                                        <button type="button" class="btn btn-outline-danger btn-sm" 
                                                onclick="addToFavorites({{ $property->id }})">
                                            <i class="fas fa-heart"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="row">
            <div class="col-12">
                {{ $viewedProperties->links() }}
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <i class="fas fa-history fa-3x text-muted mb-3"></i>
            <h4>{{ __('app.no_history_yet') }}</h4>
            <p class="text-muted">{{ __('app.start_browsing_properties') }}</p>
            <a href="{{ route('client.search') }}" class="btn btn-primary">
                <i class="fas fa-search me-2"></i>{{ __('app.search_properties') }}
            </a>
        </div>
    @endif
</div>

<script>
function addToFavorites(propertyId) {
    // Simulation pour l'instant
    alert('{{ __("app.added_to_favorites") }}');
}
</script>
@endsection
