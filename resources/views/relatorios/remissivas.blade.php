@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="fs-3 fw-bold text-dark">Relatório de Remissivas</h1>
</div>

<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card">
            <div class="card-body text-center">
                <div class="fs-1 fw-bold text-primary">{{ number_format($totalRemissivas) }}</div>
                <div class="text-muted">Total de Remissivas</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card">
            <div class="card-body text-center">
                <div class="fs-1 fw-bold text-success">{{ number_format($totalTermos) }}</div>
                <div class="text-muted">Total de Termos</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card">
            <div class="card-body text-center">
                <div class="fs-1 fw-bold text-warning">{{ $mediaRemissivas }}</div>
                <div class="text-muted">Média por Termo</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card">
            <div class="card-body text-center">
                <div class="fs-1 fw-bold text-danger">{{ number_format($termosSemRemissivas) }}</div>
                <div class="text-muted">Termos Sem Remissivas</div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title fw-semibold text-secondary mb-0">Termos com Mais Remissivas</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="fw-semibold text-secondary">Assunto</th>
                                <th class="fw-semibold text-secondary">Categoria</th>
                                <th class="fw-semibold text-secondary text-end">Quantidade de Remissivas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($termosComRemissivas as $termo)
                            <tr>
                                <td class="fw-medium text-dark">{{ $termo->assunto }}</td>
                                <td>
                                    <span class="fw-medium text-primary">{{ $termo->categoria ?: 'N/A' }}</span>
                                </td>
                                <td class="text-end fw-bold text-primary">{{ $termo->remissivas_count }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted fst-italic py-4">Nenhum termo com remissivas encontrado</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
