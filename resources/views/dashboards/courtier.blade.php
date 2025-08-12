@extends('layouts.app')

@section('title', __('app.courtier_dashboard') . ' - ImmoPlus')

@section('content')
<div class="container">
    <!-- Header du dashboard -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-tachometer-alt me-2"></i>
                        {{ __('app.courtier_dashboard') }}
                    </h1>
                    <p class="text-muted">{{ __('app.welcome') }} {{ auth()->user()->name }}</p>
                </div>
                <div>
                    <a href="{{ route('properties.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>{{ __('app.add_property') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">{{ __('app.total') }}</h5>
                            <h2 class="mb-0">{{ $stats['total_properties'] }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-home fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">{{ __('app.sold') }}</h5>
                            <h2 class="mb-0">{{ $stats['sold_properties'] }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-handshake fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">{{ __('app.rented') }}</h5>
                            <h2 class="mb-0">{{ $stats['rented_properties'] }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-key fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">{{ __('app.available') }}</h5>
                            <h2 class="mb-0">{{ $stats['available_properties'] }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mes propriétés -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-building me-2"></i>
                        {{ __('app.my_recent_properties') }}
                    </h5>
                    <a href="{{ route('properties.index') }}?user={{ auth()->id() }}" class="btn btn-outline-primary btn-sm">
                        {{ __('app.view_all') }}
                    </a>
                </div>
                <div class="card-body">
                    @if($myProperties->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>{{ __('app.property') }}</th>
                                        <th>{{ __('app.type') }}</th>
                                        <th>{{ __('app.transaction') }}</th>
                                        <th>{{ __('app.price') }}</th>
                                        <th>{{ __('app.status') }}</th>
                                        <th>{{ __('app.views') }}</th>
                                        <th>{{ __('app.date') }}</th>
                                        <th>{{ __('app.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($myProperties as $property)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($property->mainImage)
                                                        <img src="{{ $property->mainImage->full_image_url }}" 
                                                             alt="{{ $property->title }}" 
                                                             class="rounded me-2" 
                                                             style="width: 50px; height: 50px; object-fit: cover;">
                                                    @endif
                                                    <div>
                                                        <h6 class="mb-0">{{ $property->title }}</h6>
                                                        <small class="text-muted">{{ $property->city }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark">
                                                    {{ ucfirst($property->type) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge 
                                                    @if($property->transaction_type === 'vente') bg-success @else bg-info @endif">
                                                    {{ ucfirst($property->transaction_type) }}
                                                </span>
                                            </td>
                                            <td>{{ $property->formatted_price }}</td>
                                            <td>
                                                <span class="badge 
                                                    @switch($property->status)
                                                        @case('disponible') bg-success @break
                                                        @case('sous_offre') bg-warning @break
                                                        @case('vendu') bg-secondary @break
                                                        @case('loue') bg-info @break
                                                    @endswitch">
                                                    {{ ucfirst($property->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <i class="fas fa-eye me-1"></i>{{ $property->views }}
                                            </td>
                                            <td>{{ $property->created_at->format('d/m/Y') }}</td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('properties.show', $property) }}" 
                                                       class="btn btn-outline-primary btn-sm">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('properties.edit', $property) }}" 
                                                       class="btn btn-outline-warning btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form method="POST" 
                                                          action="{{ route('properties.destroy', $property) }}" 
                                                          class="d-inline"
                                                          onsubmit="return confirm('{{ __('app.confirm_delete_property') }}')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-home fa-3x text-muted mb-3"></i>
                            <h5>{{ __('app.no_properties') }}</h5>
                            <p class="text-muted">{{ __('app.no_properties_yet') }}</p>
                            <a href="{{ route('properties.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>{{ __('app.add_first_property') }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
