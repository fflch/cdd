@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="fs-3 fw-bold text-dark">Análise de Classificação CDD</h1>
</div>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title fw-semibold text-secondary mb-0">Top 20 CDDs Mais Utilizados</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="fw-semibold text-secondary">Número CDD</th>
                                <th class="fw-semibold text-secondary text-end">Quantidade</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topCdds as $cdd)
                            <tr>
                                <td><span class="fw-medium text-primary font-monospace">{{ $cdd->ncdd }}</span></td>
                                <td class="text-end fw-bold text-primary">{{ number_format($cdd->total) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted fst-italic py-4">Nenhum dado encontrado</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title fw-semibold text-secondary mb-0">Distribuição por Faixas (Centenas)</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="fw-semibold text-secondary">Faixa</th>
                                <th class="fw-semibold text-secondary text-end">Quantidade</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($distribuicao as $item)
                            <tr>
                                <td class="fw-medium text-dark">{{ $item->faixa }} — {{ $item->faixa + 99 }}</td>
                                <td class="text-end fw-bold text-success">{{ number_format($item->total) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted fst-italic py-4">Nenhum dado encontrado</td>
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
