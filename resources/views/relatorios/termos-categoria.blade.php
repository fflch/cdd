@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="fs-3 fw-bold text-dark">Distribuição de Termos por Categoria</h1>
</div>

<div class="row">
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('relatorios.termos-categoria') }}" class="row g-3">
                    @if($errors->any())
                        <div class="col-12 alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="col-md-4">
                        <label class="fw-semibold text-secondary" for="data_inicio">Data Início</label>
                        <input type="date" id="data_inicio" name="data_inicio" class="form-control" value="{{ old('data_inicio', request('data_inicio')) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="fw-semibold text-secondary" for="data_fim">Data Fim</label>
                        <input type="date" id="data_fim" name="data_fim" class="form-control" value="{{ old('data_fim', request('data_fim')) }}">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fa fa-filter"></i> Filtrar
                        </button>
                        <a href="{{ route('relatorios.export-pdf', 'termos-categoria') }}" class="btn btn-outline-danger">
                            <i class="fa fa-file-pdf"></i> PDF
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title fw-semibold text-secondary mb-0">Distribuição por Categoria</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="fw-semibold text-secondary">Categoria</th>
                                <th class="fw-semibold text-secondary text-end">Total</th>
                                <th class="fw-semibold text-secondary text-end">Percentual</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dados as $item)
                            <tr>
                                <td class="fw-medium text-dark">{{ $item->categoria ?: 'Sem categoria' }}</td>
                                <td class="text-end fw-medium text-dark">{{ number_format($item->total) }}</td>
                                <td class="text-end">
                                    <span class="fw-medium text-primary">
                                        {{ number_format(($item->total / $totalGeral) * 100, 2) }}%
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted fst-italic py-4">Nenhum dado encontrado</td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <th class="fw-semibold text-dark">TOTAL</th>
                                <th class="text-end fw-semibold text-dark">{{ number_format($totalGeral) }}</th>
                                <th class="text-end fw-semibold text-dark">100%</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title fw-semibold text-secondary mb-0">Resumo</h3>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="fs-1 fw-bold text-primary">{{ number_format($totalGeral) }}</div>
                    <div class="text-muted">Total de Termos</div>
                </div>
                <div class="text-center mb-4">
                    <div class="fs-1 fw-bold text-success">{{ $dados->count() }}</div>
                    <div class="text-muted">Categorias Diferentes</div>
                </div>
                @if($dados->count() > 0)
                <div class="text-center">
                    <div class="fs-4 fw-bold text-info">{{ $dados->first()->categoria ?: 'Sem categoria' }}</div>
                    <div class="text-muted">Categoria Mais Popular</div>
                </div>
                @endif
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h3 class="card-title fw-semibold text-secondary mb-0">Ações</h3>
            </div>
            <div class="card-body d-flex flex-column gap-2">
                <a href="{{ route('relatorios.index') }}" class="btn btn-outline-secondary w-100">
                    <i class="fa fa-arrow-left"></i> Voltar aos Relatórios
                </a>
                <a href="{{ route('relatorios.export-pdf', 'termos-categoria') }}" class="btn btn-outline-danger w-100">
                    <i class="fa fa-file-pdf"></i> Exportar PDF
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
