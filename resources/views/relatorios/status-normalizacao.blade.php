@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="fs-3 fw-bold text-dark">Status de Normalização</h1>
</div>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title fw-semibold text-secondary mb-0">Normalização de Termos</h3>
            </div>
            <div class="card-body">
                <div class="row text-center mb-3">
                    <div class="col-6">
                        <div class="fs-1 fw-bold text-success">{{ number_format($normalizados) }}</div>
                        <div class="text-muted">Normalizados</div>
                    </div>
                    <div class="col-6">
                        <div class="fs-1 fw-bold text-warning">{{ number_format($naoNormalizados) }}</div>
                        <div class="text-muted">Não Normalizados</div>
                    </div>
                </div>
                <div class="progress" style="height:24px;">
                    <div class="progress-bar bg-success" style="width: {{ $taxaNormalizacao }}%;font-size:13px;font-weight:600;">
                        {{ $taxaNormalizacao }}%
                    </div>
                </div>
                <div class="text-center mt-3">
                    <span class="fw-semibold text-dark">Taxa de Normalização: {{ $taxaNormalizacao }}%</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title fw-semibold text-secondary mb-0">Envio ao SIBI</h3>
            </div>
            <div class="card-body">
                <div class="row text-center mb-3">
                    <div class="col-6">
                        <div class="fs-1 fw-bold text-primary">{{ number_format($enviadosSibi) }}</div>
                        <div class="text-muted">Enviados</div>
                    </div>
                    <div class="col-6">
                        <div class="fs-1 fw-bold text-danger">{{ number_format($pendentes) }}</div>
                        <div class="text-muted">Pendentes</div>
                    </div>
                </div>
                <div class="progress" style="height:24px;">
                    <div class="progress-bar bg-primary" style="width: {{ $taxaEnvio }}%;font-size:13px;font-weight:600;">
                        {{ $taxaEnvio }}%
                    </div>
                </div>
                <div class="text-center mt-3">
                    <span class="fw-semibold text-dark">Taxa de Envio: {{ $taxaEnvio }}%</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title fw-semibold text-secondary mb-0">Resumo Geral</h3>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <i class="fa fa-database fs-1 text-info mb-2"></i>
                        <div class="fs-3 fw-bold text-dark">{{ number_format($total) }}</div>
                        <div class="text-muted">Total de Termos</div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <i class="fa fa-check-circle fs-1 text-success mb-2"></i>
                        <div class="fs-3 fw-bold text-dark">{{ number_format($normalizados) }}</div>
                        <div class="text-muted">Normalizados</div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <i class="fa fa-paper-plane fs-1 text-primary mb-2"></i>
                        <div class="fs-3 fw-bold text-dark">{{ number_format($enviadosSibi) }}</div>
                        <div class="text-muted">Enviados SIBI</div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <i class="fa fa-clock fs-1 text-warning mb-2"></i>
                        <div class="fs-3 fw-bold text-dark">{{ number_format($pendentes) }}</div>
                        <div class="text-muted">Pendentes</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
