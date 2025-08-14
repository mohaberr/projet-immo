@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">{{ __('app.edit_property') }}</h1>
                    <p class="text-muted">{{ $property->title }}</p>
                </div>
                <div class="btn-group">
                    <a href="{{ route('courtier.properties.show', $property) }}" class="btn btn-outline-primary">
                        <i class="fas fa-eye me-2"></i>{{ __('app.view_property') }}
                    </a>
                    <a href="{{ route('courtier.properties.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>{{ __('app.back') }}
                    </a>
                </div>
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

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('courtier.properties.update', $property) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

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
                                           id="title" name="title" value="{{ old('title', $property->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="price" class="form-label">{{ __('app.price') }} (€) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('price') is-invalid @enderror" 
                                           id="price" name="price" value="{{ old('price', $property->price) }}" required min="0" step="1000">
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
                                        <option value="appartement" {{ old('type', $property->type) === 'appartement' ? 'selected' : '' }}>
                                            {{ __('app.apartment') }}
                                        </option>
                                        <option value="maison" {{ old('type', $property->type) === 'maison' ? 'selected' : '' }}>
                                            {{ __('app.house') }}
                                        </option>
                                        <option value="terrain" {{ old('type', $property->type) === 'terrain' ? 'selected' : '' }}>
                                            {{ __('app.land') }}
                                        </option>
                                        <option value="commercial" {{ old('type', $property->type) === 'commercial' ? 'selected' : '' }}>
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
                                        <option value="vente" {{ old('transaction_type', $property->transaction_type) === 'vente' ? 'selected' : '' }}>
                                            {{ __('app.transaction_types.vente') }}
                                        </option>
                                        <option value="location" {{ old('transaction_type', $property->transaction_type) === 'location' ? 'selected' : '' }}>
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
                                        <option value="draft" {{ old('status', $property->status) === 'draft' ? 'selected' : '' }}>
                                            {{ __('app.property_status.draft') }}
                                        </option>
                                        <option value="disponible" {{ old('status', $property->status) === 'disponible' ? 'selected' : '' }}>
                                            {{ __('app.property_status.disponible') }}
                                        </option>
                                        <option value="vendu" {{ old('status', $property->status) === 'vendu' ? 'selected' : '' }}>
                                            {{ __('app.property_status.vendu') }}
                                        </option>
                                        <option value="loue" {{ old('status', $property->status) === 'loue' ? 'selected' : '' }}>
                                            {{ __('app.property_status.loue') }}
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
                                      id="description" name="description" rows="4">{{ old('description', $property->description) }}</textarea>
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
                                           id="address" name="address" value="{{ old('address', $property->address) }}" required>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="postal_code" class="form-label">{{ __('app.postal_code') }} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('postal_code') is-invalid @enderror" 
                                           id="postal_code" name="postal_code" value="{{ old('postal_code', $property->postal_code) }}" required>
                                    @error('postal_code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="city" class="form-label">{{ __('app.city') }} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('city') is-invalid @enderror" 
                                           id="city" name="city" value="{{ old('city', $property->city) }}" required>
                                    @error('city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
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
                                           id="surface_area" name="surface_area" value="{{ old('surface_area', $property->surface_area) }}" required min="1">
                                    @error('surface_area')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="bedrooms" class="form-label">{{ __('app.bedrooms') }}</label>
                                    <input type="number" class="form-control @error('bedrooms') is-invalid @enderror" 
                                           id="bedrooms" name="bedrooms" value="{{ old('bedrooms', $property->bedrooms) }}" min="0">
                                    @error('bedrooms')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="bathrooms" class="form-label">{{ __('app.bathrooms') }}</label>
                                    <input type="number" class="form-control @error('bathrooms') is-invalid @enderror" 
                                           id="bathrooms" name="bathrooms" value="{{ old('bathrooms', $property->bathrooms) }}" min="0">
                                    @error('bathrooms')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="year_built" class="form-label">{{ __('app.year_built') }}</label>
                                    <input type="number" class="form-control @error('year_built') is-invalid @enderror" 
                                           id="year_built" name="year_built" value="{{ old('year_built', $property->year_built) }}" 
                                           min="1800" max="{{ date('Y') }}">
                                    @error('year_built')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Équipements -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="garage" name="garage" value="1"
                                           {{ old('garage', $property->garage) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="garage">
                                        {{ __('app.garage') }}
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="garden" name="garden" value="1"
                                           {{ old('garden', $property->garden) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="garden">
                                        {{ __('app.garden') }}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Images actuelles -->
                @if($property->images && $property->images->count() > 0)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">{{ __('app.current_images') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($property->images as $image)
                                <div class="col-md-3 mb-3">
                                    <div class="position-relative">
                                        <img src="{{ Storage::url($image->image_path) }}" 
                                             class="img-thumbnail w-100" 
                                             style="height: 150px; object-fit: cover;">
                                        <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1"
                                                onclick="deleteImage({{ $image->id }})">
                                            <i class="fas fa-times"></i>
                                        </button>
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
                        <h5 class="mb-0">{{ __('app.add_images') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="images" class="form-label">{{ __('app.property_images') }}</label>
                            <input type="file" class="form-control @error('images.*') is-invalid @enderror" 
                                   id="images" name="images[]" accept="image/*" multiple>
                            <div class="form-text">{{ __('app.max_file_size_5mb') }}</div>
                            @error('images.*')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Prévisualisation des nouvelles images -->
                        <div id="image-preview" class="row"></div>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('courtier.properties.show', $property) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>{{ __('app.cancel') }}
                            </a>
                            <div>
                                <button type="submit" name="action" value="save" class="btn btn-success me-2">
                                    <i class="fas fa-save me-2"></i>{{ __('app.save_changes') }}
                                </button>
                                <button type="submit" name="action" value="save_and_view" class="btn btn-primary">
                                    <i class="fas fa-eye me-2"></i>{{ __('app.save_and_view') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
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
                col.className = 'col-md-3 mb-3';
                col.innerHTML = `
                    <div class="position-relative">
                        <img src="${e.target.result}" class="img-thumbnail w-100" style="height: 150px; object-fit: cover;">
                        <span class="badge bg-primary position-absolute top-0 start-0 m-1">Nouveau</span>
                    </div>
                `;
                preview.appendChild(col);
            };
            reader.readAsDataURL(file);
        }
    });
});

// Suppression d'image
function deleteImage(imageId) {
    if (confirm('{{ __("app.confirm_delete_image") }}')) {
        fetch(`{{ route('courtier.properties.images.delete', ['property' => $property->id, 'image' => '__IMAGE_ID__']) }}`.replace('__IMAGE_ID__', imageId), {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('{{ __("app.error_deleting_image") }}');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('{{ __("app.error_deleting_image") }}');
        });
    }
}
</script>
@endpush
@endsection
