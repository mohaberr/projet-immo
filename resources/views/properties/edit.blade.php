@extends('layouts.app')

@section('title', __('app.edit') . ' ' . $property->title . ' - ImmoPlus')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">
                <i class="fas fa-edit me-2"></i>
                {{ __('app.edit_property') }}
            </h1>
            <p class="text-muted">{{ $property->title }}</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <form action="{{ route('properties.update', $property) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <!-- Informations générales -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            {{ __('app.general_information') }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">{{ __('app.listing_title') }} <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" 
                                       value="{{ old('title', $property->title) }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">{{ __('app.property_type') }} <span class="text-danger">*</span></label>
                                <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                                    <option value="">{{ __('app.select_type') }}</option>
                                    <option value="appartement" {{ old('type', $property->type) === 'appartement' ? 'selected' : '' }}>{{ __('app.apartment') }}</option>
                                    <option value="maison" {{ old('type', $property->type) === 'maison' ? 'selected' : '' }}>{{ __('app.house') }}</option>
                                    <option value="terrain" {{ old('type', $property->type) === 'terrain' ? 'selected' : '' }}>{{ __('app.land') }}</option>
                                    <option value="commercial" {{ old('type', $property->type) === 'commercial' ? 'selected' : '' }}>{{ __('app.commercial') }}</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">{{ __('app.transaction_type') }} <span class="text-danger">*</span></label>
                                <select name="transaction_type" class="form-select @error('transaction_type') is-invalid @enderror" required>
                                    <option value="">{{ __('app.select_type') }}</option>
                                    <option value="vente" {{ old('transaction_type', $property->transaction_type) === 'vente' ? 'selected' : '' }}>{{ __('app.sale') }}</option>
                                    <option value="location" {{ old('transaction_type', $property->transaction_type) === 'location' ? 'selected' : '' }}>{{ __('app.rental') }}</option>
                                </select>
                                @error('transaction_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Prix <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" 
                                           value="{{ old('price', $property->price) }}" required min="0" step="0.01">
                                    <span class="input-group-text">€</span>
                                </div>
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">{{ __('app.status') }}</label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror">
                                    <option value="draft" {{ old('status', $property->status) === 'draft' ? 'selected' : '' }}>{{ __('app.draft') }}</option>
                                    <option value="disponible" {{ old('status', $property->status) === 'disponible' ? 'selected' : '' }}>{{ __('app.available') }}</option>
                                    <option value="sous_offre" {{ old('status', $property->status) === 'sous_offre' ? 'selected' : '' }}>{{ __('app.under_offer') }}</option>
                                    <option value="vendu" {{ old('status', $property->status) === 'vendu' ? 'selected' : '' }}>{{ __('app.sold_rented') }}</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label">{{ __('app.description') }}</label>
                                <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                          rows="4">{{ old('description', $property->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Localisation -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            {{ __('app.location') }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">{{ __('app.address') }} <span class="text-danger">*</span></label>
                                <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" 
                                       value="{{ old('address', $property->address) }}" required>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-8">
                                <label class="form-label">{{ __('app.city') }} <span class="text-danger">*</span></label>
                                <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" 
                                       value="{{ old('city', $property->city) }}" required>
                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label">{{ __('app.postal_code') }} <span class="text-danger">*</span></label>
                                <input type="text" name="postal_code" class="form-control @error('postal_code') is-invalid @enderror" 
                                       value="{{ old('postal_code', $property->postal_code) }}" required>
                                @error('postal_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Caractéristiques -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-ruler-combined me-2"></i>
                            {{ __('app.characteristics') }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">{{ __('app.surface_area') }} (m²)</label>
                                <input type="number" name="surface_area" class="form-control @error('surface_area') is-invalid @enderror" 
                                       value="{{ old('surface_area', $property->surface_area) }}" min="0">
                                @error('surface_area')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label">{{ __('app.number_of_bedrooms') }}</label>
                                <input type="number" name="bedrooms" class="form-control @error('bedrooms') is-invalid @enderror" 
                                       value="{{ old('bedrooms', $property->bedrooms) }}" min="0">
                                @error('bedrooms')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label">{{ __('app.number_of_bathrooms') }}</label>
                                <input type="number" name="bathrooms" class="form-control @error('bathrooms') is-invalid @enderror" 
                                       value="{{ old('bathrooms', $property->bathrooms) }}" min="0">
                                @error('bathrooms')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label">{{ __('app.year_built') }}</label>
                                <input type="number" name="year_built" class="form-control @error('year_built') is-invalid @enderror" 
                                       value="{{ old('year_built', $property->year_built) }}" min="1800" max="{{ date('Y') }}">
                                @error('year_built')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-check mt-4">
                                    <input type="checkbox" name="garage" value="1" class="form-check-input" 
                                           {{ old('garage', $property->garage) ? 'checked' : '' }}>
                                    <label class="form-check-label">
                                        <i class="fas fa-car me-2"></i>{{ __('app.garage') }}
                                    </label>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-check mt-4">
                                    <input type="checkbox" name="garden" value="1" class="form-check-input" 
                                           {{ old('garden', $property->garden) ? 'checked' : '' }}>
                                    <label class="form-check-label">
                                        <i class="fas fa-tree me-2"></i>{{ __('app.garden') }}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Images existantes -->
                @if($property->images->count() > 0)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-images me-2"></i>
                            {{ __('app.current_images') }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-2" id="existingImages">
                            @foreach($property->images as $image)
                                <div class="col-6 col-md-4 col-lg-3" id="image-{{ $image->id }}">
                                    <div class="card">
                                        <img src="{{ $image->image_url }}" class="card-img-top" style="height: 100px; object-fit: cover;">
                                        <div class="card-body p-2">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">Image {{ $image->order }}</small>
                                                <button type="button" class="btn btn-sm btn-outline-danger" 
                                                        onclick="removeImage({{ $image->id }})">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <!-- Nouvelles images -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-plus me-2"></i>
                            {{ __('app.add_images') }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">{{ __('app.select_images') }}</label>
                            <input type="file" name="images[]" class="form-control @error('images') is-invalid @enderror" 
                                   multiple accept="image/*">
                            <div class="form-text">{{ __('app.multiple_images_help') }}</div>
                            @error('images')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div id="imagePreview" class="row g-2"></div>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('properties.show', $property) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>{{ __('app.back') }}
                            </a>
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>{{ __('app.save_changes') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Actions rapides -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-cog me-2"></i>
                        {{ __('app.quick_actions') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('properties.show', $property) }}" class="btn btn-outline-info btn-sm">
                            <i class="fas fa-eye me-2"></i>Voir l'annonce
                        </a>
                        
                        @if($property->status === 'disponible')
                            <form action="{{ route('properties.update', $property) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="sous_offre">
                                <button type="submit" class="btn btn-outline-warning btn-sm w-100">
                                    <i class="fas fa-handshake me-2"></i>Marquer "Sous offre"
                                </button>
                            </form>
                        @endif
                        
                        @if(in_array($property->status, ['disponible', 'sous_offre']))
                            <form action="{{ route('properties.update', $property) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="vendu">
                                <button type="submit" class="btn btn-outline-success btn-sm w-100">
                                    <i class="fas fa-check me-2"></i>Marquer "Vendu"
                                </button>
                            </form>
                        @endif
                        
                        <form action="{{ route('properties.destroy', $property) }}" method="POST" 
                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette propriété ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                <i class="fas fa-trash me-2"></i>Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-line me-2"></i>
                        Statistiques
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-end">
                                <h6 class="mb-0">{{ $property->views ?? 0 }}</h6>
                                <small class="text-muted">Vues</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <h6 class="mb-0">{{ $property->contacts ?? 0 }}</h6>
                            <small class="text-muted">Contacts</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const imageInput = document.querySelector('input[name="images[]"]');
    const imagePreview = document.getElementById('imagePreview');

    imageInput.addEventListener('change', function() {
        imagePreview.innerHTML = '';
        
        if (this.files) {
            Array.from(this.files).forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const col = document.createElement('div');
                    col.className = 'col-6 col-md-4 col-lg-3';
                    col.innerHTML = `
                        <div class="card">
                            <img src="${e.target.result}" class="card-img-top" style="height: 100px; object-fit: cover;">
                            <div class="card-body p-2">
                                <small class="text-muted">${file.name}</small>
                            </div>
                        </div>
                    `;
                    imagePreview.appendChild(col);
                };
                reader.readAsDataURL(file);
            });
        }
    });
});

function removeImage(imageId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette image ?')) {
        fetch(`/properties/images/${imageId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById(`image-${imageId}`).remove();
            } else {
                alert('Erreur lors de la suppression de l\'image');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erreur lors de la suppression de l\'image');
        });
    }
}
</script>
@endsection
