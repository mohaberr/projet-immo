@extends('layouts.app')

@section('title', __('app.add_property') . ' - ImmoPlus')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">
                <i class="fas fa-plus-circle me-2"></i>
                {{ __('app.add_new_property') }}
            </h1>
            <p class="text-muted">{{ __('app.create_new_listing') }}</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <form action="{{ route('properties.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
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
                                       value="{{ old('title') }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">{{ __('app.property_type') }} <span class="text-danger">*</span></label>
                                <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                                    <option value="">{{ __('app.select_type') }}</option>
                                    <option value="appartement" {{ old('type') === 'appartement' ? 'selected' : '' }}>{{ __('app.apartment') }}</option>
                                    <option value="maison" {{ old('type') === 'maison' ? 'selected' : '' }}>{{ __('app.house') }}</option>
                                    <option value="terrain" {{ old('type') === 'terrain' ? 'selected' : '' }}>{{ __('app.land') }}</option>
                                    <option value="commercial" {{ old('type') === 'commercial' ? 'selected' : '' }}>{{ __('app.commercial') }}</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">{{ __('app.transaction_type') }} <span class="text-danger">*</span></label>
                                <select name="transaction_type" class="form-select @error('transaction_type') is-invalid @enderror" required>
                                    <option value="">{{ __('app.select_transaction_type') }}</option>
                                    <option value="vente" {{ old('transaction_type') === 'vente' ? 'selected' : '' }}>{{ __('app.sale') }}</option>
                                    <option value="location" {{ old('transaction_type') === 'location' ? 'selected' : '' }}>{{ __('app.rental') }}</option>
                                </select>
                                @error('transaction_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label">{{ __('app.price') }} <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" 
                                           value="{{ old('price') }}" required min="0" step="0.01">
                                    <span class="input-group-text">€</span>
                                </div>
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label">{{ __('app.description') }}</label>
                                <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                          rows="4">{{ old('description') }}</textarea>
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
                                       value="{{ old('address') }}" required>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-8">
                                <label class="form-label">{{ __('app.city') }} <span class="text-danger">*</span></label>
                                <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" 
                                       value="{{ old('city') }}" required>
                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label">{{ __('app.postal_code') }} <span class="text-danger">*</span></label>
                                <input type="text" name="postal_code" class="form-control @error('postal_code') is-invalid @enderror" 
                                       value="{{ old('postal_code') }}" required>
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
                                       value="{{ old('surface_area') }}" min="0">
                                @error('surface_area')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label">{{ __('app.number_of_bedrooms') }}</label>
                                <input type="number" name="bedrooms" class="form-control @error('bedrooms') is-invalid @enderror" 
                                       value="{{ old('bedrooms') }}" min="0">
                                @error('bedrooms')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label">{{ __('app.number_of_bathrooms') }}</label>
                                <input type="number" name="bathrooms" class="form-control @error('bathrooms') is-invalid @enderror" 
                                       value="{{ old('bathrooms') }}" min="0">
                                @error('bathrooms')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label">{{ __('app.year_built') }}</label>
                                <input type="number" name="year_built" class="form-control @error('year_built') is-invalid @enderror" 
                                       value="{{ old('year_built') }}" min="1800" max="{{ date('Y') }}">
                                @error('year_built')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-check mt-4">
                                    <input type="checkbox" name="garage" value="1" class="form-check-input" 
                                           {{ old('garage') ? 'checked' : '' }}>
                                    <label class="form-check-label">
                                        <i class="fas fa-car me-2"></i>{{ __('app.garage') }}
                                    </label>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-check mt-4">
                                    <input type="checkbox" name="garden" value="1" class="form-check-input" 
                                           {{ old('garden') ? 'checked' : '' }}>
                                    <label class="form-check-label">
                                        <i class="fas fa-tree me-2"></i>{{ __('app.garden') }}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Images -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-images me-2"></i>
                            {{ __('app.images') }}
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
                            <a href="{{ route('dashboard.courtier') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>{{ __('app.back') }}
                            </a>
                            <div>
                                <button type="submit" name="status" value="draft" class="btn btn-outline-primary me-2">
                                    <i class="fas fa-save me-2"></i>{{ __('app.save_as_draft') }}
                                </button>
                                <button type="submit" name="status" value="disponible" class="btn btn-primary">
                                    <i class="fas fa-check me-2"></i>{{ __('app.publish') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Aide -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-lightbulb me-2"></i>
                        {{ __('app.tips') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6>{{ __('app.catchy_title') }}</h6>
                        <p class="small text-muted">{{ __('app.catchy_title_help') }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <h6>{{ __('app.detailed_description') }}</h6>
                        <p class="small text-muted">{{ __('app.detailed_description_help') }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <h6>{{ __('app.quality_photos') }}</h6>
                        <p class="small text-muted">{{ __('app.quality_photos_help') }}</p>
                    </div>
                    
                    <div class="mb-0">
                        <h6>{{ __('app.attractive_price') }}</h6>
                        <p class="small text-muted">{{ __('app.attractive_price_help') }}</p>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-phone me-2"></i>
                        {{ __('app.need_help') }}
                    </h5>
                </div>
                <div class="card-body text-center">
                    <p class="mb-2">{{ __('app.contact_support_team') }}</p>
                    <a href="tel:+33123456789" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-phone me-2"></i>01 23 45 67 89
                    </a>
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
</script>
@endsection
