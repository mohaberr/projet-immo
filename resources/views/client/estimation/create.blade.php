@extends('layouts.app')

@section('title', __('app.request_estimation') . ' - ImmoPlus')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-calculator me-2"></i>
                    {{ __('app.request_estimation') }}
                </h1>
                <a href="{{ route('client.dashboard') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>{{ __('app.back_to_dashboard') }}
                </a>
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
                <a class="nav-link" href="{{ route('client.estimation.index') }}">
                    <i class="fas fa-list me-1"></i>{{ __('app.my_estimations') }}
                </a>
                <a class="nav-link active" href="{{ route('client.estimation.create') }}">
                    <i class="fas fa-plus me-1"></i>{{ __('app.new_estimation') }}
                </a>
            </nav>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-home me-2"></i>
                        {{ __('app.property_information') }}
                    </h5>
                    <small class="text-muted">{{ __('app.estimation_form_description') }}</small>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('client.estimation.store') }}">
                        @csrf
                        
                        <!-- Type de bien -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="property_type" class="form-label">{{ __('app.property_type') }} *</label>
                                <select name="property_type" id="property_type" class="form-select @error('property_type') is-invalid @enderror" required>
                                    <option value="">{{ __('app.select_type') }}</option>
                                    <option value="appartement" {{ old('property_type') == 'appartement' ? 'selected' : '' }}>{{ __('app.apartment') }}</option>
                                    <option value="maison" {{ old('property_type') == 'maison' ? 'selected' : '' }}>{{ __('app.house') }}</option>
                                    <option value="terrain" {{ old('property_type') == 'terrain' ? 'selected' : '' }}>{{ __('app.land') }}</option>
                                    <option value="commercial" {{ old('property_type') == 'commercial' ? 'selected' : '' }}>{{ __('app.commercial') }}</option>
                                </select>
                                @error('property_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="surface_area" class="form-label">{{ __('app.surface_area') }} (m²) *</label>
                                <input type="number" name="surface_area" id="surface_area" 
                                       class="form-control @error('surface_area') is-invalid @enderror" 
                                       value="{{ old('surface_area') }}" required min="1">
                                @error('surface_area')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Adresse -->
                        <div class="row mb-3">
                            <div class="col-md-8">
                                <label for="address" class="form-label">{{ __('app.address') }} *</label>
                                <input type="text" name="address" id="address" 
                                       class="form-control @error('address') is-invalid @enderror" 
                                       value="{{ old('address') }}" required>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="postal_code" class="form-label">{{ __('app.postal_code') }} *</label>
                                <input type="text" name="postal_code" id="postal_code" 
                                       class="form-control @error('postal_code') is-invalid @enderror" 
                                       value="{{ old('postal_code') }}" required>
                                @error('postal_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="city" class="form-label">{{ __('app.city') }} *</label>
                            <input type="text" name="city" id="city" 
                                   class="form-control @error('city') is-invalid @enderror" 
                                   value="{{ old('city') }}" required>
                            @error('city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Détails du bien -->
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="bedrooms" class="form-label">{{ __('app.bedrooms') }}</label>
                                <select name="bedrooms" id="bedrooms" class="form-select">
                                    <option value="">{{ __('app.not_applicable') }}</option>
                                    <option value="1" {{ old('bedrooms') == '1' ? 'selected' : '' }}>1</option>
                                    <option value="2" {{ old('bedrooms') == '2' ? 'selected' : '' }}>2</option>
                                    <option value="3" {{ old('bedrooms') == '3' ? 'selected' : '' }}>3</option>
                                    <option value="4" {{ old('bedrooms') == '4' ? 'selected' : '' }}>4</option>
                                    <option value="5" {{ old('bedrooms') == '5' ? 'selected' : '' }}>5+</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="bathrooms" class="form-label">{{ __('app.bathrooms') }}</label>
                                <select name="bathrooms" id="bathrooms" class="form-select">
                                    <option value="">{{ __('app.not_applicable') }}</option>
                                    <option value="1" {{ old('bathrooms') == '1' ? 'selected' : '' }}>1</option>
                                    <option value="2" {{ old('bathrooms') == '2' ? 'selected' : '' }}>2</option>
                                    <option value="3" {{ old('bathrooms') == '3' ? 'selected' : '' }}>3</option>
                                    <option value="4" {{ old('bathrooms') == '4' ? 'selected' : '' }}>4+</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="construction_year" class="form-label">{{ __('app.construction_year') }}</label>
                                <input type="number" name="construction_year" id="construction_year" 
                                       class="form-control @error('construction_year') is-invalid @enderror" 
                                       value="{{ old('construction_year') }}" min="1800" max="{{ date('Y') }}">
                                @error('construction_year')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- État du bien -->
                        <div class="mb-3">
                            <label for="condition" class="form-label">{{ __('app.property_condition') }} *</label>
                            <select name="condition" id="condition" class="form-select @error('condition') is-invalid @enderror" required>
                                <option value="">{{ __('app.select_condition') }}</option>
                                <option value="excellent" {{ old('condition') == 'excellent' ? 'selected' : '' }}>{{ __('app.excellent') }}</option>
                                <option value="good" {{ old('condition') == 'good' ? 'selected' : '' }}>{{ __('app.good') }}</option>
                                <option value="average" {{ old('condition') == 'average' ? 'selected' : '' }}>{{ __('app.average') }}</option>
                                <option value="needs_work" {{ old('condition') == 'needs_work' ? 'selected' : '' }}>{{ __('app.needs_work') }}</option>
                            </select>
                            @error('condition')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label">{{ __('app.additional_information') }}</label>
                            <textarea name="description" id="description" rows="4" 
                                      class="form-control @error('description') is-invalid @enderror"
                                      placeholder="{{ __('app.estimation_description_placeholder') }}">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Contact -->
                        <hr>
                        <h6>{{ __('app.contact_information') }}</h6>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="contact_phone" class="form-label">{{ __('app.phone') }}</label>
                                <input type="tel" name="contact_phone" id="contact_phone" 
                                       class="form-control @error('contact_phone') is-invalid @enderror" 
                                       value="{{ old('contact_phone') }}">
                                @error('contact_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="preferred_contact_time" class="form-label">{{ __('app.preferred_contact_time') }}</label>
                                <select name="preferred_contact_time" id="preferred_contact_time" class="form-select">
                                    <option value="">{{ __('app.no_preference') }}</option>
                                    <option value="morning" {{ old('preferred_contact_time') == 'morning' ? 'selected' : '' }}>{{ __('app.morning') }}</option>
                                    <option value="afternoon" {{ old('preferred_contact_time') == 'afternoon' ? 'selected' : '' }}>{{ __('app.afternoon') }}</option>
                                    <option value="evening" {{ old('preferred_contact_time') == 'evening' ? 'selected' : '' }}>{{ __('app.evening') }}</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('client.dashboard') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>{{ __('app.cancel') }}
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-paper-plane me-2"></i>{{ __('app.send_estimation_request') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
