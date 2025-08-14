@extends('layouts.app')

@section('title', __('app.my_contacts') . ' - ImmoPlus')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-envelope me-2"></i>
                    {{ __('app.my_contacts') }}
                </h1>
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
                <a class="nav-link" href="{{ route('client.favorites') }}">
                    <i class="fas fa-heart me-1"></i>{{ __('app.favorites') }}
                </a>
                <a class="nav-link" href="{{ route('client.search') }}">
                    <i class="fas fa-search me-1"></i>{{ __('app.search') }}
                </a>
                <a class="nav-link" href="{{ route('client.history') }}">
                    <i class="fas fa-history me-1"></i>{{ __('app.history') }}
                </a>
                <a class="nav-link active" href="{{ route('client.contacts') }}">
                    <i class="fas fa-envelope me-1"></i>{{ __('app.contacts') }}
                </a>
            </nav>
        </div>
    </div>

    <!-- Demandes de contact -->
    @if($contactRequests->count() > 0)
        <div class="row">
            @foreach($contactRequests as $contact)
                <div class="col-12 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <h5 class="card-title">{{ $contact->property_title }}</h5>
                                    <p class="text-muted mb-2">
                                        <i class="fas fa-user me-1"></i>{{ __('app.broker') }}: {{ $contact->broker_name }}
                                    </p>
                                    <p class="card-text">{{ $contact->message }}</p>
                                </div>
                                <div class="col-md-4 text-end">
                                    <div class="mb-2">
                                        <span class="badge bg-{{ $contact->status == 'pending' ? 'warning' : ($contact->status == 'responded' ? 'success' : 'secondary') }}">
                                            {{ ucfirst($contact->status) }}
                                        </span>
                                    </div>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>{{ $contact->created_at->format('d/m/Y H:i') }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-5">
            <i class="fas fa-envelope fa-3x text-muted mb-3"></i>
            <h4>{{ __('app.no_contacts_yet') }}</h4>
            <p class="text-muted">{{ __('app.no_broker_contacts') }}</p>
            <a href="{{ route('client.search') }}" class="btn btn-primary">
                <i class="fas fa-search me-2"></i>{{ __('app.find_properties') }}
            </a>
        </div>
    @endif

    <!-- Statistiques -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card bg-light">
                <div class="card-body">
                    <h5 class="card-title">{{ __('app.contact_tips') }}</h5>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="text-center mb-3">
                                <i class="fas fa-search fa-2x text-primary mb-2"></i>
                                <h6>{{ __('app.search_properties') }}</h6>
                                <p class="small text-muted">{{ __('app.search_tip') }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center mb-3">
                                <i class="fas fa-heart fa-2x text-danger mb-2"></i>
                                <h6>{{ __('app.save_favorites') }}</h6>
                                <p class="small text-muted">{{ __('app.favorites_tip') }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center mb-3">
                                <i class="fas fa-envelope fa-2x text-success mb-2"></i>
                                <h6>{{ __('app.contact_brokers') }}</h6>
                                <p class="small text-muted">{{ __('app.contact_tip') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
