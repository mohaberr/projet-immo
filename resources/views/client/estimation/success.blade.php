@extends('layouts.app')

@section('title', __('app.estimation_request_sent') . ' - ImmoPlus')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="text-center py-5">
                <i class="fas fa-check-circle fa-5x text-success mb-4"></i>
                <h1 class="h3 mb-3">{{ __('app.estimation_request_sent') }}</h1>
                <p class="lead text-muted mb-4">{{ __('app.estimation_request_success_message') }}</p>
                
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">{{ __('app.what_happens_next') }}</h5>
                        <div class="row text-start">
                            <div class="col-12 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <span class="fw-bold">1</span>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">{{ __('app.expert_review') }}</h6>
                                        <small class="text-muted">{{ __('app.expert_review_description') }}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <span class="fw-bold">2</span>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">{{ __('app.market_analysis') }}</h6>
                                        <small class="text-muted">{{ __('app.market_analysis_description') }}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <span class="fw-bold">3</span>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">{{ __('app.receive_estimation') }}</h6>
                                        <small class="text-muted">{{ __('app.receive_estimation_description') }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-3 justify-content-center">
                    <a href="{{ route('client.estimation.index') }}" class="btn btn-primary">
                        <i class="fas fa-list me-2"></i>{{ __('app.view_my_estimations') }}
                    </a>
                    <a href="{{ route('client.dashboard') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-home me-2"></i>{{ __('app.back_to_dashboard') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
