@extends('layouts.app')

@section('title', __('app.my_favorites') . ' - ImmoPlus')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-heart me-2 text-danger"></i>
                    {{ __('app.my_favorites') }}
                </h1>
                <div>
                    <a href="{{ route('client.search') }}" class="btn btn-primary">
                        <i class="fas fa-search me-2"></i>{{ __('app.search_properties') }}
                    </a>
                </div>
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
                <a class="nav-link active" href="{{ route('client.favorites') }}">
                    <i class="fas fa-heart me-1"></i>{{ __('app.favorites') }}
                </a>
                <a class="nav-link" href="{{ route('client.search') }}">
                    <i class="fas fa-search me-1"></i>{{ __('app.search') }}
                </a>
                <a class="nav-link" href="{{ route('client.history') }}">
                    <i class="fas fa-history me-1"></i>{{ __('app.history') }}
                </a>
                <a class="nav-link" href="{{ route('client.contacts') }}">
                    <i class="fas fa-envelope me-1"></i>{{ __('app.contacts') }}
                </a>
            </nav>
        </div>
    </div>

    <!-- Propriétés favorites -->
    @if($favorites->count() > 0)
        <div class="row">
            @foreach($favorites as $property)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card property-card h-100">
                        <div class="position-relative">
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
                            
                            <!-- Badge favori -->
                            <div class="position-absolute top-0 end-0 p-2">
                                <button class="btn btn-sm btn-danger" onclick="removeFromFavorites({{ $property->id }})">
                                    <i class="fas fa-heart"></i>
                                </button>
                            </div>
                        </div>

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
                                    @if($property->bedrooms)
                                        <i class="fas fa-bed me-1"></i>{{ $property->bedrooms }} {{ __('app.bedrooms') }} • 
                                    @endif
                                    @if($property->bathrooms)
                                        <i class="fas fa-bath me-1"></i>{{ $property->bathrooms }} {{ __('app.bathrooms') }} • 
                                    @endif
                                    <i class="fas fa-ruler-combined me-1"></i>{{ $property->surface_area }}m²
                                </small>
                            </div>

                            <div class="row align-items-center">
                                <div class="col">
                                    <h5 class="text-primary mb-0">{{ $property->formatted_price }}</h5>
                                    <small class="text-muted">{{ ucfirst($property->transaction_type) }}</small>
                                </div>
                                <div class="col-auto">
                                    <div class="btn-group">
                                        <a href="{{ route('properties.show', $property) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-eye me-1"></i>{{ __('app.view') }}
                                        </a>
                                        <button type="button" class="btn btn-outline-success btn-sm" 
                                                data-bs-toggle="modal" data-bs-target="#contactModal{{ $property->id }}">
                                            <i class="fas fa-envelope me-1"></i>{{ __('app.contact') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal de contact -->
                <div class="modal fade" id="contactModal{{ $property->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">{{ __('app.contact_broker') }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST" action="{{ route('client.contact.broker', $property) }}">
                                @csrf
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <strong>{{ __('app.property') }}:</strong> {{ $property->title }}
                                    </div>
                                    <div class="mb-3">
                                        <strong>{{ __('app.broker') }}:</strong> {{ $property->user->name }}
                                    </div>
                                    <div class="mb-3">
                                        <label for="phone{{ $property->id }}" class="form-label">{{ __('app.phone') }}</label>
                                        <input type="tel" class="form-control" id="phone{{ $property->id }}" name="phone">
                                    </div>
                                    <div class="mb-3">
                                        <label for="message{{ $property->id }}" class="form-label">{{ __('app.message') }}</label>
                                        <textarea class="form-control" id="message{{ $property->id }}" name="message" rows="4" required
                                                  placeholder="{{ __('app.interested_in_property') }}">{{ __('app.default_contact_message', ['property' => $property->title]) }}</textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('app.cancel') }}</button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-paper-plane me-1"></i>{{ __('app.send_message') }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="row">
            <div class="col-12">
                {{ $favorites->links() }}
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <i class="fas fa-heart fa-3x text-muted mb-3"></i>
            <h4>{{ __('app.no_favorites_yet') }}</h4>
            <p class="text-muted">{{ __('app.start_adding_favorites') }}</p>
            <a href="{{ route('client.search') }}" class="btn btn-primary">
                <i class="fas fa-search me-2"></i>{{ __('app.search_properties') }}
            </a>
        </div>
    @endif
</div>

<script>
function removeFromFavorites(propertyId) {
    if (confirm('{{ __("app.confirm_remove_favorite") }}')) {
        // Simulation pour l'instant
        alert('{{ __("app.removed_from_favorites") }}');
        location.reload();
    }
}
</script>
@endsection
