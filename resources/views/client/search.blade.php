@extends('layouts.app')

@section('title', __('app.search_properties') . ' - ImmoPlus')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h1 class="h3 mb-4">
                <i class="fas fa-search me-2"></i>
                {{ __('app.search_properties') }}
            </h1>
        </div>
    </div>

    <!-- Formulaire de recherche -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-filter me-2"></i>
                        {{ __('app.search_filters') }}
                    </h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('client.search') }}">
                        <div class="row g-3">
                            <!-- Type de bien -->
                            <div class="col-md-3">
                                <label for="type" class="form-label">{{ __('app.property_type') }}</label>
                                <select name="type" id="type" class="form-select">
                                    <option value="">{{ __('app.all_types') }}</option>
                                    <option value="appartement" {{ request('type') == 'appartement' ? 'selected' : '' }}>{{ __('app.apartment') }}</option>
                                    <option value="maison" {{ request('type') == 'maison' ? 'selected' : '' }}>{{ __('app.house') }}</option>
                                    <option value="terrain" {{ request('type') == 'terrain' ? 'selected' : '' }}>{{ __('app.land') }}</option>
                                    <option value="commercial" {{ request('type') == 'commercial' ? 'selected' : '' }}>{{ __('app.commercial') }}</option>
                                </select>
                            </div>

                            <!-- Type de transaction -->
                            <div class="col-md-3">
                                <label for="transaction_type" class="form-label">{{ __('app.transaction_type') }}</label>
                                <select name="transaction_type" id="transaction_type" class="form-select">
                                    <option value="">{{ __('app.all_transactions') }}</option>
                                    <option value="vente" {{ request('transaction_type') == 'vente' ? 'selected' : '' }}>{{ __('app.sale') }}</option>
                                    <option value="location" {{ request('transaction_type') == 'location' ? 'selected' : '' }}>{{ __('app.rental') }}</option>
                                </select>
                            </div>

                            <!-- Ville -->
                            <div class="col-md-3">
                                <label for="city" class="form-label">{{ __('app.city') }}</label>
                                <input type="text" name="city" id="city" class="form-control" 
                                       value="{{ request('city') }}" placeholder="{{ __('app.enter_city') }}">
                            </div>

                            <!-- Chambres -->
                            <div class="col-md-3">
                                <label for="bedrooms" class="form-label">{{ __('app.min_bedrooms') }}</label>
                                <select name="bedrooms" id="bedrooms" class="form-select">
                                    <option value="">{{ __('app.any') }}</option>
                                    <option value="1" {{ request('bedrooms') == '1' ? 'selected' : '' }}>1+</option>
                                    <option value="2" {{ request('bedrooms') == '2' ? 'selected' : '' }}>2+</option>
                                    <option value="3" {{ request('bedrooms') == '3' ? 'selected' : '' }}>3+</option>
                                    <option value="4" {{ request('bedrooms') == '4' ? 'selected' : '' }}>4+</option>
                                </select>
                            </div>

                            <!-- Prix min -->
                            <div class="col-md-3">
                                <label for="min_price" class="form-label">{{ __('app.min_price') }}</label>
                                <input type="number" name="min_price" id="min_price" class="form-control" 
                                       value="{{ request('min_price') }}" placeholder="0">
                            </div>

                            <!-- Prix max -->
                            <div class="col-md-3">
                                <label for="max_price" class="form-label">{{ __('app.max_price') }}</label>
                                <input type="number" name="max_price" id="max_price" class="form-control" 
                                       value="{{ request('max_price') }}" placeholder="{{ __('app.unlimited') }}">
                            </div>

                            <!-- Surface min -->
                            <div class="col-md-3">
                                <label for="min_surface" class="form-label">{{ __('app.min_surface') }} (m²)</label>
                                <input type="number" name="min_surface" id="min_surface" class="form-control" 
                                       value="{{ request('min_surface') }}" placeholder="0">
                            </div>

                            <!-- Surface max -->
                            <div class="col-md-3">
                                <label for="max_surface" class="form-label">{{ __('app.max_surface') }} (m²)</label>
                                <input type="number" name="max_surface" id="max_surface" class="form-control" 
                                       value="{{ request('max_surface') }}" placeholder="{{ __('app.unlimited') }}">
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="fas fa-search me-2"></i>{{ __('app.search') }}
                                </button>
                                <a href="{{ route('client.search') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-2"></i>{{ __('app.clear') }}
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Résultats de recherche -->
    <div class="row">
        <div class="col-12">
            @if($properties->count() > 0)
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5>{{ $properties->total() }} {{ __('app.properties_found') }}</h5>
                    <div class="d-flex gap-2">
                        <a href="{{ route('client.favorites') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-heart me-1"></i>{{ __('app.my_favorites') }}
                        </a>
                    </div>
                </div>

                <div class="row">
                    @foreach($properties as $property)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card property-card h-100">
                                @if($property->mainImage)
                                    <img src="{{ $property->mainImage->full_image_url }}" 
                                         class="card-img-top" 
                                         alt="{{ $property->title }}"
                                         style="height: 200px; object-fit: cover;">
                                @else
                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                         style="height: 200px;">
                                        <i class="fas fa-home fa-3x text-muted"></i>
                                    </div>
                                @endif

                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">{{ Str::limit($property->title, 50) }}</h5>
                                    <p class="text-muted mb-2">
                                        <i class="fas fa-map-marker-alt me-1"></i>{{ $property->city }}
                                    </p>
                                    <p class="card-text flex-grow-1">
                                        {{ Str::limit($property->description, 100) }}
                                    </p>
                                    
                                    <div class="property-details mb-3">
                                        <small class="text-muted">
                                            <i class="fas fa-bed me-1"></i>{{ $property->bedrooms }} {{ __('app.bedrooms') }} • 
                                            <i class="fas fa-bath me-1"></i>{{ $property->bathrooms }} {{ __('app.bathrooms') }} • 
                                            <i class="fas fa-ruler-combined me-1"></i>{{ $property->surface_area }}m²
                                        </small>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="text-primary mb-0">{{ $property->formatted_price }}</h5>
                                            <small class="text-muted">{{ ucfirst($property->transaction_type) }}</small>
                                        </div>
                                        <div class="btn-group">
                                            <a href="{{ route('properties.show', $property) }}" class="btn btn-primary btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger btn-sm" 
                                                    onclick="toggleFavorite({{ $property->id }})">
                                                <i class="fas fa-heart"></i>
                                            </button>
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
                        {{ $properties->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <h4>{{ __('app.no_properties_found') }}</h4>
                    <p class="text-muted">{{ __('app.try_different_filters') }}</p>
                    <a href="{{ route('client.search') }}" class="btn btn-primary">
                        {{ __('app.clear_filters') }}
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function toggleFavorite(propertyId) {
    // Simulation pour l'instant
    alert('{{ __("app.favorite_feature_coming_soon") }}');
}
</script>
@endsection
