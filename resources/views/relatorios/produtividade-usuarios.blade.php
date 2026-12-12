@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="fs-3 fw-bold text-dark">Produtividade por Usuário</h1>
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
                    <div class="col-md-4">
                        <label class="fw-semibold text-secondary" for="data_inicio">Data Início</label>
                        <input type="date" id="data_inicio" name="data_inicio" class="form-control" value="{{ old('data_inicio', request('data_inicio')) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="fw-semibold text-secondary" for="data_fim">Data Fim</label>
                        <input type="date" id="data_fim" name="data_fim" class="form-control" value="{{ old('data_fim', request('data_fim')) }}">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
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
                <h3 class="card-title fw-semibold text-secondary mb-0">Ranking de Produtividade</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="fw-semibold text-secondary" style="width:40px;">#</th>
                                <th class="fw-semibold text-secondary">Usuário</th>
                                <th class="fw-semibold text-secondary text-end">Termos Cadastrados</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dados as $index => $item)
                            <tr>
                                <td class="text-muted">
                                    @if($index == 0)
                                        <i class="fa fa-trophy text-warning"></i>
                                    @elseif($index == 1)
                                        <i class="fa fa-medal text-muted"></i>
                                    @elseif($index == 2)
                                        <i class="fa fa-medal text-danger"></i>
                                    @else
                                        {{ $index + 1 }}
                                    @endif
                                </td>
                                <td class="fw-medium text-dark">{{ $item->usuario->name ?? 'Usuário #' . $item->id_usuario }}</td>
                                <td class="text-end fw-bold text-primary">{{ number_format($item->total) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted fst-italic py-4">Nenhum dado encontrado</td>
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
