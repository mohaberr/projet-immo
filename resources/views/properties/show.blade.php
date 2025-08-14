@extends('layouts.app')

@section('title', $property->title . ' - ImmoPlus')

@section('content')
<div class="container">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('app.home') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('properties.index') }}">{{ __('app.properties') }}</a></li>
            <li class="breadcrumb-item active">{{ $property->title }}</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Images -->
        <div class="col-lg-8 mb-4">
            @if($property->images->count() > 0)
                <div id="propertyCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        @foreach($property->images as $index => $image)
                            <button type="button" data-bs-target="#propertyCarousel" data-bs-slide-to="{{ $index }}" 
                                    class="{{ $index === 0 ? 'active' : '' }}"></button>
                        @endforeach
                    </div>
                    
                    <div class="carousel-inner rounded">
                        @foreach($property->images as $index => $image)
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                <img src="{{ $image->image_url }}" class="d-block w-100" 
                                     alt="{{ $property->title }}" style="height: 400px; object-fit: cover;">
                            </div>
                        @endforeach
                    </div>
                    
                    <button class="carousel-control-prev" type="button" data-bs-target="#propertyCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#propertyCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>
            @else
                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 400px;">
                    <div class="text-center text-muted">
                        <i class="fas fa-camera fa-3x mb-3"></i>
                        <p>{{ __('app.no_images_available') }}</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- Informations principales -->
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">{{ $property->formatted_price }}</h4>
                    <small>
                        <i class="fas fa-tag me-1"></i>
                        {{ ucfirst($property->transaction_type) }}
                    </small>
                </div>
                <div class="card-body">
                    <h5 class="card-title">{{ $property->title }}</h5>
                    
                    <div class="mb-3">
                        <i class="fas fa-map-marker-alt text-danger me-2"></i>
                        <span>{{ $property->address }}, {{ $property->city }}</span>
                    </div>

                    <div class="row g-2 mb-3">
                        @if($property->bedrooms)
                            <div class="col-4 text-center">
                                <div class="border rounded p-2">
                                    <i class="fas fa-bed text-primary d-block mb-1"></i>
                                    <small>{{ $property->bedrooms }} {{ __('app.bedrooms_short') }}</small>
                                </div>
                            </div>
                        @endif
                        
                        @if($property->bathrooms)
                            <div class="col-4 text-center">
                                <div class="border rounded p-2">
                                    <i class="fas fa-bath text-primary d-block mb-1"></i>
                                    <small>{{ $property->bathrooms }} {{ __('app.bathrooms_short') }}</small>
                                </div>
                            </div>
                        @endif
                        
                        @if($property->surface_area)
                            <div class="col-4 text-center">
                                <div class="border rounded p-2">
                                    <i class="fas fa-ruler-combined text-primary d-block mb-1"></i>
                                    <small>{{ $property->surface_area }}m²</small>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <span class="badge bg-info">{{ ucfirst($property->type) }}</span>
                        <span class="badge bg-{{ $property->status === 'disponible' ? 'success' : ($property->status === 'vendu' ? 'secondary' : 'warning') }}">
                            {{ ucfirst($property->status) }}
                        </span>
                    </div>

                    <!-- Contact Agent -->
                    <div class="border-top pt-3">
                        <h6 class="mb-2">{{ __('app.responsible_agent') }}</h6>
                        <div class="d-flex align-items-center mb-2">
                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-2" 
                                 style="width: 40px; height: 40px;">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <div>
                                <div class="fw-bold">{{ $property->user->name }}</div>
                                <small class="text-muted">{{ __('app.courtier') }}</small>
                            </div>
                        </div>
                        
                        @if($property->user->phone)
                            <a href="tel:{{ $property->user->phone }}" class="btn btn-outline-primary btn-sm w-100 mb-2">
                                <i class="fas fa-phone me-2"></i>{{ $property->user->phone }}
                            </a>
                        @endif
                        
                        <button class="btn btn-primary btn-sm w-100" data-bs-toggle="modal" data-bs-target="#contactModal">
                            <i class="fas fa-envelope me-2"></i>{{ __('app.contact_agent') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Description et détails -->
    <div class="row mt-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>{{ __('app.description') }}
                    </h5>
                </div>
                <div class="card-body">
                    @if($property->description)
                        <p>{{ $property->description }}</p>
                    @else
                        <p class="text-muted">{{ __('app.no_description_available') }}</p>
                    @endif
                </div>
            </div>

            <!-- Caractéristiques détaillées -->
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>{{ __('app.characteristics') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <strong>{{ __('app.type') }} :</strong> {{ ucfirst($property->type) }}
                                </li>
                                <li class="mb-2">
                                    <strong>{{ __('app.transaction') }} :</strong> {{ ucfirst($property->transaction_type) }}
                                </li>
                                @if($property->surface_area)
                                    <li class="mb-2">
                                        <strong>{{ __('app.surface') }} :</strong> {{ $property->surface_area }} m²
                                    </li>
                                @endif
                                @if($property->bedrooms)
                                    <li class="mb-2">
                                        <strong>{{ __('app.bedrooms') }} :</strong> {{ $property->bedrooms }}
                                    </li>
                                @endif
                                @if($property->bathrooms)
                                    <li class="mb-2">
                                        <strong>{{ __('app.bathrooms') }} :</strong> {{ $property->bathrooms }}
                                    </li>
                                @endif
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                @if($property->year_built)
                                    <li class="mb-2">
                                        <strong>{{ __('app.year_built') }} :</strong> {{ $property->year_built }}
                                    </li>
                                @endif
                                @if($property->garage)
                                    <li class="mb-2">
                                        <strong>{{ __('app.garage') }} :</strong> 
                                        <i class="fas fa-check text-success"></i> {{ __('app.yes') }}
                                    </li>
                                @endif
                                @if($property->garden)
                                    <li class="mb-2">
                                        <strong>{{ __('app.garden') }} :</strong> 
                                        <i class="fas fa-check text-success"></i> {{ __('app.yes') }}
                                    </li>
                                @endif
                                <li class="mb-2">
                                    <strong>{{ __('app.status') }} :</strong> 
                                    <span class="badge bg-{{ $property->status === 'disponible' ? 'success' : ($property->status === 'vendu' ? 'secondary' : 'warning') }}">
                                        {{ ucfirst($property->status) }}
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Localisation -->
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-map-marked-alt me-2"></i>{{ __('app.location') }}
                    </h5>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <i class="fas fa-map-marker-alt text-danger me-2"></i>
                        {{ $property->address }}
                    </p>
                    <p class="mb-0">
                        <i class="fas fa-city text-primary me-2"></i>
                        {{ $property->city }}, {{ $property->postal_code }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Propriétés similaires -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-home me-2"></i>{{ __('app.similar_properties') }}
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted text-center">
                        {{ __('app.coming_soon') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de contact -->
<div class="modal fade" id="contactModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('app.contact_agent') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label">{{ __('app.your_name') }}</label>
                        <input type="text" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('app.your_email') }}</label>
                        <input type="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('app.your_phone') }}</label>
                        <input type="tel" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('app.message') }}</label>
                        <textarea class="form-control" rows="4" placeholder="{{ __('app.interested_in_property') }}"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('app.cancel') }}</button>
                <button type="button" class="btn btn-primary">{{ __('app.send') }}</button>
            </div>
        </div>
    </div>
</div>
@endsection
