@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">{{ __('app.my_properties') }}</h1>
            <p class="text-muted">{{ __('app.manage_all_properties') }}</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('courtier.properties.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>{{ __('app.add_property') }}
            </a>
            <a href="{{ route('courtier.dashboard') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>{{ __('app.back_to_dashboard') }}
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Statistiques rapides -->
    <div class="row mb-4">
        <div class="col-lg-2 col-md-4 col-6 mb-2">
            <div class="card text-center">
                <div class="card-body py-3">
                    <h4 class="text-primary mb-1">{{ $stats['total'] }}</h4>
                    <small class="text-muted">{{ __('app.total') }}</small>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-6 mb-2">
            <div class="card text-center">
                <div class="card-body py-3">
                    <h4 class="text-success mb-1">{{ $stats['disponible'] }}</h4>
                    <small class="text-muted">{{ __('app.available') }}</small>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-6 mb-2">
            <div class="card text-center">
                <div class="card-body py-3">
                    <h4 class="text-warning mb-1">{{ $stats['vendu'] }}</h4>
                    <small class="text-muted">{{ __('app.sold') }}</small>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-6 mb-2">
            <div class="card text-center">
                <div class="card-body py-3">
                    <h4 class="text-info mb-1">{{ $stats['loue'] }}</h4>
                    <small class="text-muted">{{ __('app.rented') }}</small>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-6 mb-2">
            <div class="card text-center">
                <div class="card-body py-3">
                    <h4 class="text-secondary mb-1">{{ $stats['draft'] }}</h4>
                    <small class="text-muted">{{ __('app.drafts') }}</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('courtier.properties.index') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="search" class="form-label">{{ __('app.search') }}</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               value="{{ request('search') }}" placeholder="{{ __('app.search_properties') }}">
                    </div>
                    <div class="col-md-2">
                        <label for="status" class="form-label">{{ __('app.status') }}</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">{{ __('app.all_status') }}</option>
                            <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>
                                {{ __('app.property_status.draft') }}
                            </option>
                            <option value="disponible" {{ request('status') === 'disponible' ? 'selected' : '' }}>
                                {{ __('app.property_status.disponible') }}
                            </option>
                            <option value="sous_offre" {{ request('status') === 'sous_offre' ? 'selected' : '' }}>
                                {{ __('app.property_status.sous_offre') }}
                            </option>
                            <option value="vendu" {{ request('status') === 'vendu' ? 'selected' : '' }}>
                                {{ __('app.property_status.vendu') }}
                            </option>
                            <option value="loue" {{ request('status') === 'loue' ? 'selected' : '' }}>
                                {{ __('app.property_status.loue') }}
                            </option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="type" class="form-label">{{ __('app.type') }}</label>
                        <select class="form-select" id="type" name="type">
                            <option value="">{{ __('app.all_types') }}</option>
                            <option value="appartement" {{ request('type') === 'appartement' ? 'selected' : '' }}>
                                {{ __('app.property_types.appartement') }}
                            </option>
                            <option value="maison" {{ request('type') === 'maison' ? 'selected' : '' }}>
                                {{ __('app.property_types.maison') }}
                            </option>
                            <option value="terrain" {{ request('type') === 'terrain' ? 'selected' : '' }}>
                                {{ __('app.property_types.terrain') }}
                            </option>
                            <option value="commercial" {{ request('type') === 'commercial' ? 'selected' : '' }}>
                                {{ __('app.property_types.commercial') }}
                            </option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2 align-items-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i>{{ __('app.search') }}
                        </button>
                        <a href="{{ route('courtier.properties.index') }}" class="btn btn-outline-secondary">
                            {{ __('app.clear') }}
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des propriétés -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                {{ $properties->total() }} {{ __('app.properties_found') }}
            </h5>
            <div class="btn-group btn-group-sm">
                <button class="btn btn-outline-secondary active" id="list-view">
                    <i class="fas fa-list"></i>
                </button>
                <button class="btn btn-outline-secondary" id="grid-view">
                    <i class="fas fa-th"></i>
                </button>
            </div>
        </div>
        <div class="card-body p-0">
            @if($properties->count() > 0)
                <!-- Vue liste -->
                <div id="list-container">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ __('app.property') }}</th>
                                    <th>{{ __('app.type') }}</th>
                                    <th>{{ __('app.price') }}</th>
                                    <th>{{ __('app.status') }}</th>
                                    <th>{{ __('app.views') }}</th>
                                    <th>{{ __('app.created_at') }}</th>
                                    <th width="120">{{ __('app.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($properties as $property)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($property->images->count() > 0)
                                                <img src="{{ Storage::url($property->images->first()->image_path) }}" 
                                                     class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" 
                                                     style="width: 50px; height: 50px;">
                                                    <i class="fas fa-home text-muted"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-medium">{{ $property->title }}</div>
                                                <small class="text-muted">
                                                    <i class="fas fa-map-marker-alt me-1"></i>{{ $property->city }}
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ __('app.property_types.' . $property->type) }}
                                        </span>
                                    </td>
                                    <td class="fw-medium">{{ number_format($property->price, 0, ',', ' ') }} €</td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'disponible' => 'success',
                                                'sous_offre' => 'warning',
                                                'vendu' => 'danger',
                                                'loue' => 'info',
                                                'draft' => 'secondary'
                                            ];
                                        @endphp
                                        <span class="badge bg-{{ $statusColors[$property->status] ?? 'secondary' }}">
                                            {{ __('app.property_status.' . $property->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <i class="fas fa-eye text-muted me-1"></i>{{ $property->views }}
                                    </td>
                                    <td>{{ $property->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('courtier.properties.show', $property) }}" 
                                               class="btn btn-outline-primary" title="{{ __('app.view') }}">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('courtier.properties.edit', $property) }}" 
                                               class="btn btn-outline-warning" title="{{ __('app.edit') }}">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger" 
                                                    onclick="confirmDelete({{ $property->id }})" title="{{ __('app.delete') }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Vue grille (cachée par défaut) -->
                <div id="grid-container" class="p-3" style="display: none;">
                    <div class="row">
                        @foreach($properties as $property)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card h-100">
                                @if($property->images->count() > 0)
                                    <img src="{{ Storage::url($property->images->first()->image_path) }}" 
                                         class="card-img-top" style="height: 200px; object-fit: cover;">
                                @else
                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                         style="height: 200px;">
                                        <i class="fas fa-home fa-3x text-muted"></i>
                                    </div>
                                @endif
                                <div class="card-body">
                                    <h6 class="card-title">{{ $property->title }}</h6>
                                    <p class="card-text text-muted small">
                                        <i class="fas fa-map-marker-alt me-1"></i>{{ $property->city }}
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-bold text-primary">{{ number_format($property->price, 0, ',', ' ') }} €</span>
                                        <span class="badge bg-{{ $statusColors[$property->status] ?? 'secondary' }}">
                                            {{ __('app.property_status.' . $property->status) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent">
                                    <div class="btn-group w-100">
                                        <a href="{{ route('courtier.properties.show', $property) }}" 
                                           class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-eye me-1"></i>{{ __('app.view') }}
                                        </a>
                                        <a href="{{ route('courtier.properties.edit', $property) }}" 
                                           class="btn btn-outline-warning btn-sm">
                                            <i class="fas fa-edit me-1"></i>{{ __('app.edit') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Pagination -->
                <div class="p-3 border-top">
                    {{ $properties->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-home fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">{{ __('app.no_properties_found') }}</h5>
                    <p class="text-muted">{{ __('app.try_different_filters') }}</p>
                    <a href="{{ route('courtier.properties.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>{{ __('app.add_first_property') }}
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal de confirmation de suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('app.confirm_delete') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                {{ __('app.confirm_delete_property') }}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('app.cancel') }}</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">{{ __('app.delete') }}</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle entre vue liste et grille
document.getElementById('list-view').addEventListener('click', function() {
    document.getElementById('list-container').style.display = 'block';
    document.getElementById('grid-container').style.display = 'none';
    this.classList.add('active');
    document.getElementById('grid-view').classList.remove('active');
});

document.getElementById('grid-view').addEventListener('click', function() {
    document.getElementById('list-container').style.display = 'none';
    document.getElementById('grid-container').style.display = 'block';
    this.classList.add('active');
    document.getElementById('list-view').classList.remove('active');
});

// Confirmation de suppression
function confirmDelete(propertyId) {
    const deleteForm = document.getElementById('deleteForm');
    deleteForm.action = `/courtier/properties/${propertyId}`;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
@endsection
