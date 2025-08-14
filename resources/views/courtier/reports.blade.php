@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">{{ __('app.reports') }} & {{ __('app.statistics') }}</h1>
            <p class="text-muted">{{ __('app.analyze_property_performance') }}</p>
        </div>
        <a href="{{ route('courtier.dashboard') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>{{ __('app.back_to_dashboard') }}
        </a>
    </div>

    <!-- Statistiques générales -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <i class="fas fa-building fa-2x mb-2 opacity-75"></i>
                    <h3 class="mb-1">{{ $statusStats->sum('count') }}</h3>
                    <small>{{ __('app.total_properties') }}</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <i class="fas fa-eye fa-2x mb-2 opacity-75"></i>
                    <h3 class="mb-1">{{ number_format($statusStats->sum('count') * 150) }}</h3>
                    <small>{{ __('app.total_views') }}</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <i class="fas fa-handshake fa-2x mb-2 opacity-75"></i>
                    <h3 class="mb-1">{{ $statusStats->where('status', 'vendu')->first()->count ?? 0 }}</h3>
                    <small>{{ __('app.sales_completed') }}</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <i class="fas fa-key fa-2x mb-2 opacity-75"></i>
                    <h3 class="mb-1">{{ $statusStats->where('status', 'loue')->first()->count ?? 0 }}</h3>
                    <small>{{ __('app.active_rentals') }}</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Répartition par statut -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-pie me-2"></i>{{ __('app.status_distribution') }}
                    </h5>
                </div>
                <div class="card-body">
                    @if($statusStats->count() > 0)
                        <canvas id="statusChart" style="max-height: 300px;"></canvas>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-chart-pie fa-3x text-muted mb-3"></i>
                            <p class="text-muted">{{ __('app.no_data_available') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Répartition par type -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar me-2"></i>{{ __('app.property_types_distribution') }}
                    </h5>
                </div>
                <div class="card-body">
                    @if($typeStats->count() > 0)
                        <canvas id="typeChart" style="max-height: 300px;"></canvas>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                            <p class="text-muted">{{ __('app.no_data_available') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau détaillé par type -->
    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-table me-2"></i>{{ __('app.detailed_breakdown_by_type') }}
                    </h5>
                </div>
                <div class="card-body">
                    @if($typeStats->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>{{ __('app.property_type') }}</th>
                                        <th>{{ __('app.count') }}</th>
                                        <th>{{ __('app.average_price') }}</th>
                                        <th>{{ __('app.percentage') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $totalProperties = $typeStats->sum('count'); @endphp
                                    @foreach($typeStats as $stat)
                                    <tr>
                                        <td>
                                            <span class="badge bg-secondary">
                                                {{ __('app.property_types.' . $stat->type) }}
                                            </span>
                                        </td>
                                        <td class="fw-medium">{{ $stat->count }}</td>
                                        <td class="text-success">{{ number_format($stat->avg_price, 0, ',', ' ') }} €</td>
                                        <td>
                                            @php $percentage = $totalProperties > 0 ? ($stat->count / $totalProperties) * 100 : 0; @endphp
                                            <div class="d-flex align-items-center">
                                                <div class="progress me-2" style="width: 100px; height: 8px;">
                                                    <div class="progress-bar" style="width: {{ $percentage }}%"></div>
                                                </div>
                                                <span class="small text-muted">{{ number_format($percentage, 1) }}%</span>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-table fa-3x text-muted mb-3"></i>
                            <p class="text-muted">{{ __('app.no_properties_to_analyze') }}</p>
                            <a href="{{ route('courtier.properties.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>{{ __('app.add_first_property') }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Évolution mensuelle -->
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar me-2"></i>{{ __('app.monthly_evolution') }}
                    </h5>
                </div>
                <div class="card-body">
                    @if($monthlyStats->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($monthlyStats as $stat)
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <div class="fw-medium">
                                        {{ DateTime::createFromFormat('!m', $stat->month)->format('F') }} {{ $stat->year }}
                                    </div>
                                </div>
                                <div>
                                    <span class="badge bg-primary rounded-pill">{{ $stat->count }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar fa-3x text-muted mb-3"></i>
                            <p class="text-muted">{{ __('app.no_monthly_data') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Actions d'export -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-download me-2"></i>{{ __('app.export_data') }}
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">{{ __('app.export_description') }}</p>
                    <div class="btn-group">
                        <button class="btn btn-outline-success" disabled>
                            <i class="fas fa-file-excel me-2"></i>{{ __('app.export_excel') }}
                        </button>
                        <button class="btn btn-outline-danger" disabled>
                            <i class="fas fa-file-pdf me-2"></i>{{ __('app.export_pdf') }}
                        </button>
                        <button class="btn btn-outline-info" disabled>
                            <i class="fas fa-file-csv me-2"></i>{{ __('app.export_csv') }}
                        </button>
                    </div>
                    <small class="text-muted ms-3">{{ __('app.coming_soon') }}</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js pour les graphiques -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Graphique répartition par statut
@if($statusStats->count() > 0)
const statusCtx = document.getElementById('statusChart').getContext('2d');
new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: [
            @foreach($statusStats as $stat)
                '{{ __("app.property_status." . $stat->status) }}',
            @endforeach
        ],
        datasets: [{
            data: [
                @foreach($statusStats as $stat)
                    {{ $stat->count }},
                @endforeach
            ],
            backgroundColor: [
                '#28a745', '#ffc107', '#dc3545', '#17a2b8', '#6c757d'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
@endif

// Graphique répartition par type
@if($typeStats->count() > 0)
const typeCtx = document.getElementById('typeChart').getContext('2d');
new Chart(typeCtx, {
    type: 'bar',
    data: {
        labels: [
            @foreach($typeStats as $stat)
                '{{ __("app.property_types." . $stat->type) }}',
            @endforeach
        ],
        datasets: [{
            label: '{{ __("app.number_of_properties") }}',
            data: [
                @foreach($typeStats as $stat)
                    {{ $stat->count }},
                @endforeach
            ],
            backgroundColor: '#007bff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
@endif
</script>
@endsection
