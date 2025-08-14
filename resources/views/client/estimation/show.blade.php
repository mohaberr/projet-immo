@extends('layouts.app')

@section('title', __('app.estimation_details') . ' - ImmoPlus')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-calculator me-2"></i>
                    {{ __('app.estimation_details') }}
                </h1>
                <a href="{{ route('client.estimation.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>{{ __('app.back_to_list') }}
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Informations de la propriété -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-home me-2"></i>
                        {{ __('app.property_information') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">{{ __('app.property_type') }}</label>
                            <div><strong>{{ ucfirst($estimation->property_type) }}</strong></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">{{ __('app.surface_area') }}</label>
                            <div><strong>{{ $estimation->surface_area }}m²</strong></div>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label text-muted">{{ __('app.address') }}</label>
                            <div><strong>{{ $estimation->address }}, {{ $estimation->city }}</strong></div>
                        </div>
                        @if($estimation->bedrooms)
                            <div class="col-md-4 mb-3">
                                <label class="form-label text-muted">{{ __('app.bedrooms') }}</label>
                                <div><strong>{{ $estimation->bedrooms }}</strong></div>
                            </div>
                        @endif
                        @if($estimation->bathrooms)
                            <div class="col-md-4 mb-3">
                                <label class="form-label text-muted">{{ __('app.bathrooms') }}</label>
                                <div><strong>{{ $estimation->bathrooms }}</strong></div>
                            </div>
                        @endif
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted">{{ __('app.property_condition') }}</label>
                            <div><strong>{{ ucfirst($estimation->condition) }}</strong></div>
                        </div>
                    </div>
                </div>
            </div>

            @if($estimation->status == 'completed')
                <!-- Résultat de l'estimation -->
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-chart-line me-2"></i>
                            {{ __('app.estimation_result') }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <h2 class="text-success mb-1">{{ number_format($estimation->estimated_value, 0, ',', ' ') }} €</h2>
                            <p class="text-muted">{{ __('app.estimated_market_value') }}</p>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="border p-3 rounded text-center">
                                    <h6 class="text-muted">{{ __('app.minimum_value') }}</h6>
                                    <h5 class="text-primary">{{ number_format($estimation->estimated_min, 0, ',', ' ') }} €</h5>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="border p-3 rounded text-center">
                                    <h6 class="text-muted">{{ __('app.maximum_value') }}</h6>
                                    <h5 class="text-primary">{{ number_format($estimation->estimated_max, 0, ',', ' ') }} €</h5>
                                </div>
                            </div>
                        </div>

                        @if($estimation->expert_notes)
                            <div class="mt-4">
                                <h6>{{ __('app.expert_notes') }}</h6>
                                <div class="bg-light p-3 rounded">
                                    {{ $estimation->expert_notes }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <!-- Estimation en cours -->
                <div class="card mb-4">
                    <div class="card-header bg-warning">
                        <h5 class="mb-0">
                            <i class="fas fa-clock me-2"></i>
                            {{ __('app.estimation_status') }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center">
                            <div class="spinner-border text-warning mb-3" role="status">
                                <span class="visually-hidden">{{ __('app.loading') }}</span>
                            </div>
                            <h5>{{ __('app.estimation_in_progress') }}</h5>
                            <p class="text-muted">{{ __('app.estimation_in_progress_message') }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <!-- Statut et informations -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">{{ __('app.request_information') }}</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label text-muted">{{ __('app.status') }}</label>
                        <div>
                            <span class="badge bg-{{ $estimation->status == 'pending' ? 'warning' : ($estimation->status == 'completed' ? 'success' : 'secondary') }}">
                                @switch($estimation->status)
                                    @case('pending')
                                        {{ __('app.pending') }}
                                        @break
                                    @case('completed')
                                        {{ __('app.completed') }}
                                        @break
                                    @default
                                        {{ ucfirst($estimation->status) }}
                                @endswitch
                            </span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">{{ __('app.requested_on') }}</label>
                        <div><strong>{{ $estimation->created_at->format('d/m/Y H:i') }}</strong></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">{{ __('app.request_id') }}</label>
                        <div><code>#{{ str_pad($estimation->id, 6, '0', STR_PAD_LEFT) }}</code></div>
                    </div>
                </div>
            </div>

            @if($estimation->status == 'completed')
                <!-- Contact expert -->
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">{{ __('app.your_expert') }}</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">{{ $estimation->expert_name }}</h6>
                                <small class="text-muted">{{ __('app.certified_expert') }}</small>
                            </div>
                        </div>
                        <a href="tel:{{ $estimation->expert_phone }}" class="btn btn-outline-primary btn-sm w-100">
                            <i class="fas fa-phone me-2"></i>{{ $estimation->expert_phone }}
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
