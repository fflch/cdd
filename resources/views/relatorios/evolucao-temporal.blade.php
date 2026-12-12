@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="fs-3 fw-bold text-dark">Evolução Temporal de Cadastros</h1>
</div>

<div class="row">
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    @if($errors->any())
                        <div class="col-12 alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="col-md-6">
                        <label class="fw-semibold text-secondary" for="categoria">Categoria</label>
                        <select name="categoria" id="categoria" class="form-control">
                            <option value="">Todas as Categorias</option>
                            @foreach($categorias as $cat)
                            <option value="{{ $cat }}" {{ old('categoria', request('categoria')) == $cat ? 'selected' : '' }}>
                                {{ $cat ?: 'Sem categoria' }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-filter"></i> Filtrar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title fw-semibold text-secondary mb-0">Cadastros por Mês</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="fw-semibold text-secondary">Mês/Ano</th>
                                <th class="fw-semibold text-secondary text-end">Total de Cadastros</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dados as $item)
                            <tr>
                                <td class="fw-medium text-dark">{{ \Carbon\Carbon::parse($item->mes . '-01')->format('m/Y') }}</td>
                                <td class="text-end fw-bold text-success">{{ number_format($item->total) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted fst-italic py-4">Nenhum dado encontrado</td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <th class="fw-semibold text-dark">TOTAL</th>
                                <th class="text-end fw-semibold text-dark">{{ number_format($dados->sum('total')) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
