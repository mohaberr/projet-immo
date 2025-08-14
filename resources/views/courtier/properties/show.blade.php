@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">{{ $property->title }}</h1>
            <p class="text-muted">{{ __('app.property_details') }}</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('courtier.properties.edit', $property) }}" class="btn btn-primary">
                <i class="fas fa-edit me-2"></i>{{ __('app.edit') }}
            </a>
            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deletePropertyModal">
                <i class="fas fa-trash me-2"></i>{{ __('app.delete') }}
            </button>
            <a href="{{ route('courtier.properties.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>{{ __('app.back_to_list') }}
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Images de la propriété -->
        <div class="col-lg-8">
            @if($property->images && $property->images->count() > 0)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">{{ __('app.property_images') }}</h5>
                    </div>
                    <div class="card-body">
                        <!-- Image principale -->
                        <div class="mb-3">
                            <img src="{{ Storage::url($property->images->first()->image_path) }}" 
                                 class="img-fluid rounded" 
                                 alt="{{ $property->title }}"
                                 style="width: 100%; max-height: 400px; object-fit: cover;">
                        </div>
                        
                        <!-- Miniatures -->
                        @if($property->images->count() > 1)
                            <div class="row">
                                @foreach($property->images as $image)
                                    <div class="col-md-3 col-6 mb-2">
                                        <img src="{{ Storage::url($image->image_path) }}" 
                                             class="img-thumbnail w-100" 
                                             alt="{{ $property->title }}"
                                             style="height: 100px; object-fit: cover; cursor: pointer;"
                                             onclick="changeMainImage('{{ Storage::url($image->image_path) }}')">
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <div class="card mb-4">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-image fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">{{ __('app.no_images') }}</h5>
                        <p class="text-muted">{{ __('app.add_images_to_property') }}</p>
                        <a href="{{ route('courtier.properties.edit', $property) }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>{{ __('app.add_images') }}
                        </a>
                    </div>
                </div>
            @endif

            <!-- Description détaillée -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">{{ __('app.description') }}</h5>
                </div>
                <div class="card-body">
                    @if($property->description)
                        <p class="mb-0">{!! nl2br(e($property->description)) !!}</p>
                    @else
                        <p class="text-muted mb-0">{{ __('app.no_description_provided') }}</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Informations de la propriété -->
        <div class="col-lg-4">
            <!-- Status et actions rapides -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">{{ __('app.status_actions') }}</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label text-muted">{{ __('app.current_status') }}</label>
                        <div>
                            @php
                                $statusClass = match($property->status) {
                                    'disponible' => 'success',
                                    'vendu' => 'danger',
                                    'loue' => 'warning',
                                    'draft' => 'secondary',
                                    default => 'primary'
                                };
                            @endphp
                            <span class="badge bg-{{ $statusClass }} fs-6">
                                {{ __('app.' . $property->status) }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        @if($property->status === 'draft')
                            <form action="{{ route('courtier.properties.update-status', $property) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="disponible">
                                <button type="submit" class="btn btn-success btn-sm w-100">
                                    <i class="fas fa-eye me-2"></i>{{ __('app.publish') }}
                                </button>
                            </form>
                        @elseif($property->status === 'disponible')
                            <form action="{{ route('courtier.properties.update-status', $property) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="vendu">
                                <button type="submit" class="btn btn-warning btn-sm w-100">
                                    <i class="fas fa-check me-2"></i>{{ __('app.mark_as_sold') }}
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Informations générales -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">{{ __('app.general_information') }}</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label text-muted small">{{ __('app.type') }}</label>
                                <p class="fw-medium mb-0">{{ __('app.' . $property->type) }}</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label text-muted small">{{ __('app.transaction_type') }}</label>
                                <p class="fw-medium mb-0">{{ __('app.' . $property->transaction_type) }}</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label text-muted small">{{ __('app.price') }}</label>
                                <h4 class="text-primary mb-0">{{ number_format($property->price, 0, ',', ' ') }} €</h4>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label text-muted small">{{ __('app.surface_area') }}</label>
                                <p class="fw-medium mb-0">{{ $property->surface_area }} m²</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label text-muted small">{{ __('app.bedrooms') }}</label>
                                <p class="fw-medium mb-0">{{ $property->bedrooms }}</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label text-muted small">{{ __('app.bathrooms') }}</label>
                                <p class="fw-medium mb-0">{{ $property->bathrooms }}</p>
                            </div>
                        </div>
                        @if($property->year_built)
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label text-muted small">{{ __('app.year_built') }}</label>
                                <p class="fw-medium mb-0">{{ $property->year_built }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Caractéristiques -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">{{ __('app.features') }}</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-car text-{{ $property->garage ? 'success' : 'muted' }} me-2"></i>
                                <span class="small">{{ __('app.garage') }}</span>
                                @if($property->garage)
                                    <i class="fas fa-check text-success ms-auto"></i>
                                @else
                                    <i class="fas fa-times text-muted ms-auto"></i>
                                @endif
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-seedling text-{{ $property->garden ? 'success' : 'muted' }} me-2"></i>
                                <span class="small">{{ __('app.garden') }}</span>
                                @if($property->garden)
                                    <i class="fas fa-check text-success ms-auto"></i>
                                @else
                                    <i class="fas fa-times text-muted ms-auto"></i>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Localisation -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">{{ __('app.location') }}</h6>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <i class="fas fa-map-marker-alt text-primary me-2"></i>
                        <span>{{ $property->address }}</span>
                    </div>
                    <div class="mb-2">
                        <i class="fas fa-city text-primary me-2"></i>
                        <span>{{ $property->city }} {{ $property->postal_code }}</span>
                    </div>
                </div>
            </div>

            <!-- Statistiques -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">{{ __('app.statistics') }}</h6>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <span class="text-muted small">{{ __('app.created_at') }}</span>
                        <div class="fw-medium">{{ $property->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                    <div class="mb-2">
                        <span class="text-muted small">{{ __('app.last_updated') }}</span>
                        <div class="fw-medium">{{ $property->updated_at->format('d/m/Y H:i') }}</div>
                    </div>
                    <div class="mb-0">
                        <span class="text-muted small">{{ __('app.views') }}</span>
                        <div class="fw-medium">{{ $property->views ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de suppression -->
<div class="modal fade" id="deletePropertyModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger">{{ __('app.delete_property') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                    <h5>{{ __('app.confirm_delete') }}</h5>
                    <p class="text-muted">{{ __('app.delete_property_warning') }}</p>
                    <p class="fw-medium">{{ $property->title }}</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('app.cancel') }}</button>
                <form action="{{ route('courtier.properties.destroy', $property) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">{{ __('app.delete_permanently') }}</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function changeMainImage(imageSrc) {
    const mainImage = document.querySelector('.card-body img.img-fluid');
    if (mainImage) {
        mainImage.src = imageSrc;
    }
}
</script>
@endpush
@endsection
