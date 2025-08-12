@extends('layouts.app')

@section('title', __('app.properties') . ' - ImmoPlus')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">
                <i class="fas fa-building me-2"></i>
                {{ __('app.all_properties') }}
            </h1>
            <p class="text-muted">{{ $properties->total() }} {{ __('app.properties_found') }}</p>
        </div>
    </div>

    <!-- Filtres -->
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
                    <form method="GET" action="{{ route('properties.index') }}">
                        <div class="row g-3">
                            <div class="col-md-2">
                                <label class="form-label">{{ __('app.property_type') }}</label>
                                <select name="type" class="form-select">
                                    <option value="">{{ __('app.all_types') }}</option>
                                    <option value="appartement" {{ request('type') === 'appartement' ? 'selected' : '' }}>{{ __('app.property_types.appartement') }}</option>
                                    <option value="maison" {{ request('type') === 'maison' ? 'selected' : '' }}>{{ __('app.property_types.maison') }}</option>
                                    <option value="terrain" {{ request('type') === 'terrain' ? 'selected' : '' }}>{{ __('app.property_types.terrain') }}</option>
                                    <option value="commercial" {{ request('type') === 'commercial' ? 'selected' : '' }}>{{ __('app.property_types.commercial') }}</option>
                                </select>
                            </div>
                            
                            <div class="col-md-2">
                                <label class="form-label">{{ __('app.transaction') }}</label>
                                <select name="transaction_type" class="form-select">
                                    <option value="">{{ __('app.all_transactions') }}</option>
                                    <option value="vente" {{ request('transaction_type') === 'vente' ? 'selected' : '' }}>{{ __('app.transaction_types.vente') }}</option>
                                    <option value="location" {{ request('transaction_type') === 'location' ? 'selected' : '' }}>{{ __('app.transaction_types.location') }}</option>
                                </select>
                            </div>
                            
                            <div class="col-md-2">
                                <label class="form-label">{{ __('app.city') }}</label>
                                <input type="text" name="city" class="form-control" placeholder="{{ __('app.city') }}" value="{{ request('city') }}">
                            </div>
                            
                            <div class="col-md-2">
                                <label class="form-label">{{ __('app.min_price') }}</label>
                                <input type="number" name="min_price" class="form-control" placeholder="€" value="{{ request('min_price') }}">
                            </div>
                            
                            <div class="col-md-2">
                                <label class="form-label">{{ __('app.max_price') }}</label>
                                <input type="number" name="max_price" class="form-control" placeholder="€" value="{{ request('max_price') }}">
                            </div>
                            
                            <div class="col-md-2">
                                <label class="form-label">{{ __('app.min_bedrooms') }}</label>
                                <select name="bedrooms" class="form-select">
                                    <option value="">{{ __('app.all_bedrooms') }}</option>
                                    <option value="1" {{ request('bedrooms') == '1' ? 'selected' : '' }}>1+</option>
                                    <option value="2" {{ request('bedrooms') == '2' ? 'selected' : '' }}>2+</option>
                                    <option value="3" {{ request('bedrooms') == '3' ? 'selected' : '' }}>3+</option>
                                    <option value="4" {{ request('bedrooms') == '4' ? 'selected' : '' }}>4+</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row mt-3">
                            <div class="col-12 text-end">
                                <a href="{{ route('properties.index') }}" class="btn btn-outline-secondary me-2">
                                    <i class="fas fa-undo me-2"></i>{{ __('app.reset') }}
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search me-2"></i>{{ __('app.search') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Résultats -->
    @if($properties->count() > 0)
        <div class="row">
            @foreach($properties as $property)
                <div class="col-lg-4 col-md-6 mb-4">
                    @include('components.property-card', ['property' => $property])
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-center">
                    {{ $properties->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-home fa-4x text-muted mb-4"></i>
                    <h4>{{ __('app.no_properties_found') }}</h4>
                    <p class="text-muted">{{ __('app.try_modify_search') }}</p>
                    <a href="{{ route('properties.index') }}" class="btn btn-primary">
                        {{ __('app.view_all_properties') }}
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
