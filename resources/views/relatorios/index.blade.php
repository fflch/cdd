@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="fs-3 fw-bold text-dark">Estatísticas e Relatórios</h1>
</div>

<div class="row">
    @foreach($reports as $report)
    <div class="col-lg-6 col-xl-4 col-md-6 col-sm-12 mb-4">
        <div class="card h-100">
            <div class="card-body d-flex flex-column">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <i class="fa {{ $report['icon'] }} fs-1"
                       style="color:{{ $report['color'] === 'primary' ? '#2563eb' : ($report['color'] === 'success' ? '#059669' : ($report['color'] === 'info' ? '#0284c7' : ($report['color'] === 'warning' ? '#d97706' : '#dc2626'))) }};"></i>
                    <a href="{{ route($report['route']) }}" class="btn btn-sm btn-outline-primary">
                        <i class="fa fa-eye"></i> Visualizar
                    </a>
                </div>
                <h4 class="fw-semibold text-secondary mb-1">{{ $report['title'] }}</h4>
                <p class="text-muted mb-0">{{ $report['description'] }}</p>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="card">
            <div class="card-header">
                <h3 class="card-title fw-semibold text-secondary mb-0">Sobre os Relatórios</h3>
            </div>
            <div class="card-body">
                <p class="text-muted mb-4">
                    <i class="fa fa-info-circle text-primary"></i>
                    <strong>Sistema de Estatísticas CDD</strong> — Todos os relatórios podem ser exportados em PDF com a logo institucional.
                </p>
                <div class="row">
                    <div class="col-md-4">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fa fa-file-pdf text-danger fs-3 me-3"></i>
                            <div>
                                <h6 class="fw-semibold text-secondary mb-0">Exportação PDF</h6>
                                <small class="text-muted">Disponível em todos os relatórios</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fa fa-filter text-info fs-3 me-3"></i>
                            <div>
                                <h6 class="fw-semibold text-secondary mb-0">Filtros Avançados</h6>
                                <small class="text-muted">Personalize suas análises</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fa fa-chart-line text-success fs-3 me-3"></i>
                            <div>
                                <h6 class="fw-semibold text-secondary mb-0">Visualizações</h6>
                                <small class="text-muted">Gráficos e tabelas interativas</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
