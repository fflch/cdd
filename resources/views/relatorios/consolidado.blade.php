@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="fs-3 fw-bold text-dark">Relatório Consolidado Geral</h1>
</div>

<div class="row mb-3">
    <div class="col-12">
        <a href="{{ route('relatorios.export-pdf', 'consolidado') }}" class="btn btn-outline-danger">
            <i class="fa fa-file-pdf"></i> Exportar PDF
        </a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-3">
        <div class="card">
            <div class="card-body d-flex align-items-center" style="gap:12px;">
                <i class="fa fa-book fs-1 text-primary"></i>
                <div>
                    <div class="text-muted">Total de Termos</div>
                    <div class="fs-3 fw-bold text-dark">{{ number_format($stats['total_termos']) }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-3">
        <div class="card">
            <div class="card-body d-flex align-items-center" style="gap:12px;">
                <i class="fa fa-list-ol fs-1 text-success"></i>
                <div>
                    <div class="text-muted">Total de CDDs</div>
                    <div class="fs-3 fw-bold text-dark">{{ number_format($stats['total_cdds']) }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-3">
        <div class="card">
            <div class="card-body d-flex align-items-center" style="gap:12px;">
                <i class="fa fa-link fs-1 text-primary"></i>
                <div>
                    <div class="text-muted">Remissivas</div>
                    <div class="fs-3 fw-bold text-dark">{{ number_format($stats['total_remissivas']) }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-3">
        <div class="card">
            <div class="card-body d-flex align-items-center" style="gap:12px;">
                <i class="fa fa-users fs-1 text-primary"></i>
                <div>
                    <div class="text-muted">Usuários Ativos</div>
                    <div class="fs-3 fw-bold text-dark">{{ number_format($stats['usuarios_ativos']) }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title fw-semibold text-secondary mb-0">Status de Normalização</h3>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-6">
                        <div class="fs-3 fw-bold text-success">{{ number_format($stats['termos_normalizados']) }}</div>
                        <div class="text-muted">Termos Normalizados</div>
                    </div>
                    <div class="col-6">
                        <div class="fs-3 fw-bold text-primary">{{ $stats['taxa_normalizacao'] }}%</div>
                        <div class="text-muted">Taxa de Normalização</div>
                    </div>
                </div>
                <div class="progress" style="height:20px;">
                    <div class="progress-bar bg-success" style="width: {{ $stats['taxa_normalizacao'] }}%;font-size:12px;font-weight:600;">
                        {{ $stats['taxa_normalizacao'] }}%
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title fw-semibold text-secondary mb-0">Categorias Mais Populares</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="fw-semibold text-secondary">Categoria</th>
                                <th class="fw-semibold text-secondary text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categorias as $cat)
                            <tr>
                                <td class="fw-medium text-dark">{{ $cat->categoria ?: 'Sem categoria' }}</td>
                                <td class="text-end fw-bold text-primary">{{ $cat->total }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title fw-semibold text-secondary mb-0">Resumo Mensal</h3>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <i class="fa fa-calendar fs-1 text-primary mb-2"></i>
                        <div class="fs-3 fw-bold text-dark">{{ number_format($stats['termos_ultimo_mes']) }}</div>
                        <div class="text-muted">Termos no Último Mês</div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <i class="fa fa-check-circle fs-1 text-success mb-2"></i>
                        <div class="fs-3 fw-bold text-dark">{{ number_format($stats['termos_enviados_sibi']) }}</div>
                        <div class="text-muted">Enviados ao SIBI</div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <i class="fa fa-user-check fs-1 text-info mb-2"></i>
                        <div class="fs-3 fw-bold text-dark">{{ number_format($stats['total_usuarios']) }}</div>
                        <div class="text-muted">Total de Usuários</div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <i class="fa fa-database fs-1 text-warning mb-2"></i>
                        <div class="fs-3 fw-bold text-dark">{{ number_format($stats['total_termos'] + $stats['total_cdds'] + $stats['total_remissivas']) }}</div>
                        <div class="text-muted">Total de Registros</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
