@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">{{ __('app.add_new_property') }}</h1>
                    <p class="text-muted">{{ __('app.create_new_listing') }}</p>
                </div>
                <a href="{{ route('courtier.properties.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>{{ __('app.back') }}
                </a>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('courtier.properties.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Informations générales -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">{{ __('app.general_information') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="title" class="form-label">{{ __('app.listing_title') }} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                           id="title" name="title" value="{{ old('title') }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="price" class="form-label">{{ __('app.price') }} (€) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('price') is-invalid @enderror" 
                                           id="price" name="price" value="{{ old('price') }}" required min="0" step="1000">
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="type" class="form-label">{{ __('app.property_type') }} <span class="text-danger">*</span></label>
                                    <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                        <option value="">{{ __('app.select_type') }}</option>
                                        <option value="appartement" {{ old('type') === 'appartement' ? 'selected' : '' }}>
                                            {{ __('app.apartment') }}
                                        </option>
                                        <option value="maison" {{ old('type') === 'maison' ? 'selected' : '' }}>
                                            {{ __('app.house') }}
                                        </option>
                                        <option value="terrain" {{ old('type') === 'terrain' ? 'selected' : '' }}>
                                            {{ __('app.land') }}
                                        </option>
                                        <option value="commercial" {{ old('type') === 'commercial' ? 'selected' : '' }}>
                                            {{ __('app.commercial') }}
                                        </option>
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="transaction_type" class="form-label">{{ __('app.transaction_type') }} <span class="text-danger">*</span></label>
                                    <select class="form-select @error('transaction_type') is-invalid @enderror" id="transaction_type" name="transaction_type" required>
                                        <option value="">{{ __('app.select_transaction_type') }}</option>
                                        <option value="vente" {{ old('transaction_type') === 'vente' ? 'selected' : '' }}>
                                            {{ __('app.transaction_types.vente') }}
                                        </option>
                                        <option value="location" {{ old('transaction_type') === 'location' ? 'selected' : '' }}>
                                            {{ __('app.transaction_types.location') }}
                                        </option>
                                    </select>
                                    @error('transaction_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="status" class="form-label">{{ __('app.status') }} <span class="text-danger">*</span></label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                        <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>
                                            {{ __('app.property_status.draft') }}
                                        </option>
                                        <option value="disponible" {{ old('status') === 'disponible' ? 'selected' : '' }}>
                                            {{ __('app.property_status.disponible') }}
                                        </option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">{{ __('app.description') }}</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="4">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Localisation -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">{{ __('app.location') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="address" class="form-label">{{ __('app.address') }} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('address') is-invalid @enderror" 
                                           id="address" name="address" value="{{ old('address') }}" required>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="postal_code" class="form-label">{{ __('app.postal_code') }} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('postal_code') is-invalid @enderror" 
                                           id="postal_code" name="postal_code" value="{{ old('postal_code') }}" required>
                                    @error('postal_code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="city" class="form-label">{{ __('app.city') }} <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('city') is-invalid @enderror" 
                                   id="city" name="city" value="{{ old('city') }}" required>
                            @error('city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Caractéristiques -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">{{ __('app.characteristics') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="surface_area" class="form-label">{{ __('app.surface_area') }} (m²) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('surface_area') is-invalid @enderror" 
                                           id="surface_area" name="surface_area" value="{{ old('surface_area') }}" required min="0">
                                    @error('surface_area')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="bedrooms" class="form-label">{{ __('app.number_of_bedrooms') }}</label>
                                    <input type="number" class="form-control @error('bedrooms') is-invalid @enderror" 
                                           id="bedrooms" name="bedrooms" value="{{ old('bedrooms') }}" min="0">
                                    @error('bedrooms')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="bathrooms" class="form-label">{{ __('app.number_of_bathrooms') }}</label>
                                    <input type="number" class="form-control @error('bathrooms') is-invalid @enderror" 
                                           id="bathrooms" name="bathrooms" value="{{ old('bathrooms') }}" min="0">
                                    @error('bathrooms')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="year_built" class="form-label">{{ __('app.year_built') }}</label>
                                    <input type="number" class="form-control @error('year_built') is-invalid @enderror" 
                                           id="year_built" name="year_built" value="{{ old('year_built') }}" 
                                           min="1800" max="{{ date('Y') }}">
                                    @error('year_built')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="garage" name="garage" value="1" 
                                           {{ old('garage') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="garage">
                                        {{ __('app.garage') }}
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="garden" name="garden" value="1" 
                                           {{ old('garden') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="garden">
                                        {{ __('app.garden') }}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Images -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">{{ __('app.images') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="images" class="form-label">{{ __('app.select_images') }}</label>
                            <input type="file" class="form-control @error('images') is-invalid @enderror" 
                                   id="images" name="images[]" multiple accept="image/*">
                            <div class="form-text">{{ __('app.multiple_images_help') }}</div>
                            @error('images')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div id="image-preview" class="row"></div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('courtier.properties.index') }}" class="btn btn-outline-secondary">
                        {{ __('app.cancel') }}
                    </a>
                    <div>
                        <button type="submit" name="status" value="draft" class="btn btn-outline-primary me-2">
                            <i class="fas fa-save me-2"></i>{{ __('app.save_as_draft') }}
                        </button>
                        <button type="submit" name="status" value="disponible" class="btn btn-primary">
                            <i class="fas fa-upload me-2"></i>{{ __('app.publish') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Conseils -->
        <div class="col-lg-4">
            <div class="card sticky-top" style="top: 100px;">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-lightbulb me-2"></i>{{ __('app.tips') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="text-primary">{{ __('app.catchy_title') }}</h6>
                        <p class="small text-muted">{{ __('app.catchy_title_help') }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="text-primary">{{ __('app.detailed_description') }}</h6>
                        <p class="small text-muted">{{ __('app.detailed_description_help') }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="text-primary">{{ __('app.quality_photos') }}</h6>
                        <p class="small text-muted">{{ __('app.quality_photos_help') }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="text-primary">{{ __('app.attractive_price') }}</h6>
                        <p class="small text-muted">{{ __('app.attractive_price_help') }}</p>
                    </div>
                    
                    <hr>
                    
                    <div class="text-center">
                        <h6 class="text-info">{{ __('app.need_help') }}</h6>
                        <p class="small text-muted">{{ __('app.contact_support_team') }}</p>
                        <a href="#" class="btn btn-outline-info btn-sm">
                            <i class="fas fa-headset me-2"></i>{{ __('app.contact_us') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Prévisualisation des images
document.getElementById('images').addEventListener('change', function(e) {
    const preview = document.getElementById('image-preview');
    preview.innerHTML = '';
    
    Array.from(e.target.files).forEach((file, index) => {
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const col = document.createElement('div');
                col.className = 'col-md-3 mb-2';
                col.innerHTML = `
                    <div class="card">
                        <img src="${e.target.result}" class="card-img-top" style="height: 100px; object-fit: cover;">
                        <div class="card-body p-2">
                            <small class="text-muted">${file.name}</small>
                        </div>
                    </div>
                `;
                preview.appendChild(col);
            };
            reader.readAsDataURL(file);
        }
    });
});
</script>
@endsection
