@extends('layouts.app')

@section('title')
    Busca CDD
@endsection

@section('conteudo')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fs-3 fw-bold text-dark mb-1">Busca CDD</h2>
        <p class="text-muted mb-0">Sistema de busca de termos da Classificação Decimal de Dewey</p>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form method="GET" action="{{ route('cdd.buscar') }}" id="formBusca" class="row g-3">
            <div class="col-md-3">
                <label class="fw-semibold text-secondary" for="buscaTipo">Busca por</label>
                <select class="form-select" id="buscaTipo" name="tipo" dusk="busca-tipo">
                    <option value="" {{ old('tipo', request('tipo')) === '' ? 'selected' : '' }}>Todos</option>
                    <option value="cdd" {{ old('tipo', request('tipo')) === 'cdd' ? 'selected' : '' }}>CDD</option>
                    <option value="termo" {{ old('tipo', request('tipo')) === 'termo' ? 'selected' : '' }}>Termo</option>
                    <option value="categoria" {{ old('tipo', request('tipo')) === 'categoria' ? 'selected' : '' }}>Categoria</option>
                    <option value="todos" {{ old('tipo', request('tipo')) === 'todos' ? 'selected' : '' }}>Todos os campos</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="fw-semibold text-secondary" for="inputTermo">Pesquisar</label>
                <input type="text" class="form-control" id="inputTermo" name="busca"
                       value="{{ old('busca', request('busca')) }}" placeholder="Digite sua busca..." autocomplete="off"
                       dusk="busca-input">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100" dusk="busca-submit">
                    <i class="fe fe-search me-2"></i>Buscar
                </button>
            </div>
        </form>
    </div>
</div>

<div id="resultados-container" dusk="busca-resultados">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="fw-semibold text-secondary mb-0">Resultados
                <span class="text-muted ms-1">({{ $termos->total() }} encontrados)</span>
            </h6>
            @if(request()->hasAny(['tipo', 'busca', 'termo', 'categoria', 'cdd']))
                <a href="{{ route('cdd.buscar') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fe fe-x me-1"></i>Limpar filtros
                </a>
            @endif
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="fw-semibold text-secondary">Assunto</th>
                            <th class="fw-semibold text-secondary">Categoria</th>
                            <th class="fw-semibold text-secondary">CDDs</th>
                            <th class="fw-semibold text-secondary">Remissivas</th>
                            <th class="fw-semibold text-secondary">Status</th>
                            <th class="fw-semibold text-secondary" style="width:80px;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($termos as $termoItem)
                        <tr>
                            <td>
                                <span class="fw-medium text-primary">{{ $termoItem->assunto }}</span>
                                @if($termoItem->observacao)
                                    <br><span class="text-muted" style="font-size:.8125rem;">{{ $termoItem->observacao }}</span>
                                @endif
                            </td>
                            <td><span class="fw-medium text-primary">{{ $termoItem->categoria }}</span></td>
                            <td>
                                @forelse($termoItem->cdds as $cddItem)
                                    <span class="fw-medium text-primary font-monospace">{{ $cddItem->ncdd }}</span>
                                @empty
                                    <span class="text-muted fst-italic">—</span>
                                @endforelse
                            </td>
                            <td>
                                @forelse($termoItem->remissivas as $rem)
                                    <span class="d-inline-block bg-light text-body px-2 py-1 rounded-1 me-1" style="font-size:.875rem;">{{ $rem->termo ?? $rem->titulo_remissiva }}</span>
                                @empty
                                    <span class="text-muted fst-italic">—</span>
                                @endforelse
                            </td>
                            <td>
                                @if($termoItem->enviado_sibi)
                                    <span class="fw-medium text-primary">SIBI</span>
                                @endif
                                @if($termoItem->normalizado)
                                    <span class="fw-medium text-warning">Normalizado</span>
                                @endif
                                @if(!$termoItem->enviado_sibi && !$termoItem->normalizado)
                                    <span class="text-muted fst-italic">—</span>
                                @endif
                            </td>
                            <td>
                                <a href="javascript:void(0)" onclick="cddShowDetalhes({{ $termoItem->id }})"
                                   class="text-muted" title="Ver detalhes">
                                    <i class="fa fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted fst-italic py-5">
                                <i class="fe fe-search fs-3 d-block mb-2"></i>
                                Nenhum termo encontrado.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($termos->hasPages())
            <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                <small class="text-muted">
                    Mostrando {{ $termos->firstItem() }}–{{ $termos->lastItem() }} de {{ $termos->total() }}
                </small>
                {{ $termos->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
</div>

@include('cdd.partials.detalhes')
@endsection

@section('javascripts_bottom')
    @parent
<script>
const BUSCAR_URL = '{{ route("cdd.buscar") }}';

function debounce(func, wait) {
    let timeout;
    return function (...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, args), wait);
    };
}

function refreshResultados(url) {
    $.ajax({
        url: url || window.location.href,
        type: 'GET',
        success: function (html) {
            const novo = $(html).find('#resultados-container').html();
            $('#resultados-container').html(novo);
        },
    });
}

function montarUrlBusca() {
    const url = new URL(BUSCAR_URL, window.location.origin);
    const tipo = $('#buscaTipo').val();
    const busca = $.trim($('#inputTermo').val());
    if (tipo) url.searchParams.set('tipo', tipo);
    if (busca) url.searchParams.set('busca', busca);
    return url;
}

function buscarAJAX() {
    const url = montarUrlBusca();
    window.history.pushState({}, '', url);
    refreshResultados(url.href);
}

$('#inputTermo').on('input', debounce(buscarAJAX, 300));
$('#buscaTipo').on('change', buscarAJAX);

$('#formBusca').on('submit', function (e) {
    e.preventDefault();
    buscarAJAX();
});

// Paginação dentro do bloco recarregado via AJAX.
$('#resultados-container').on('click', '.pagination a', function (e) {
    e.preventDefault();
    const url = $(this).attr('href');
    if (!url) return;
    window.history.pushState({}, '', url);
    refreshResultados(url);
});
</script>
@endsection
