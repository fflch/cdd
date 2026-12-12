@extends('layouts.app')

@section('title')
    Gestão CDD
@endsection

@section('conteudo')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fs-3 fw-bold text-dark mb-1">Gestão CDD</h2>
        <p class="text-muted mb-0">Sistema de Classificação Decimal de Dewey</p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-primary" data-crud="create" type="button">
            <i class="fe fe-plus me-2"></i>Novo Termo
        </button>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('cdd.index') }}" class="row g-3">
            <div class="col-md-5">
                <input type="text" class="form-control" id="inputSearch" name="search" value="{{ request('search') }}"
                       placeholder="Buscar termo... (digite para filtrar)" autocomplete="off">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fe fe-search me-1"></i>Buscar
                </button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('cdd.index') }}" class="btn btn-outline-secondary w-100">
                    <i class="fe fe-x me-1"></i>Limpar
                </a>
            </div>
        </form>
    </div>
</div>

<div id="tabela-container" class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th class="fw-semibold text-secondary">
                            <a href="{{ route('cdd.index', array_merge(request()->except(['sort', 'direction']), ['sort' => 'assunto', 'direction' => $sort === 'assunto' && $direction === 'asc' ? 'desc' : 'asc'])) }}"
                               class="text-secondary text-decoration-none">
                                Assunto
                                @if($sort === 'assunto')
                                    <i class="fe fe-arrow-{{ $direction === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </a>
                        </th>
                        <th class="fw-semibold text-secondary">
                            <a href="{{ route('cdd.index', array_merge(request()->except(['sort', 'direction']), ['sort' => 'categoria', 'direction' => $sort === 'categoria' && $direction === 'asc' ? 'desc' : 'asc'])) }}"
                               class="text-secondary text-decoration-none">
                                Categoria
                                @if($sort === 'categoria')
                                    <i class="fe fe-arrow-{{ $direction === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </a>
                        </th>
                        <th class="fw-semibold text-secondary">CDDs</th>
                        <th class="fw-semibold text-secondary">Remissivas</th>
                        <th class="fw-semibold text-secondary">Status</th>
                        <th class="fw-semibold text-secondary" width="100px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($termos as $termo)
                    <tr>
                        <td>
                            <a href="javascript:void(0)" data-crud="show" data-id="{{ $termo->id }}" class="fw-medium text-primary text-decoration-none">
                                {{ $termo->assunto }}
                            </a>
                        </td>
                        <td><span class="fw-medium text-primary">{{ $termo->categoria }}</span></td>
                        <td>
                            @foreach($termo->cdds as $cdd)
                                <span class="fw-medium text-primary font-monospace">{{ $cdd->ncdd }}</span>
                            @endforeach
                        </td>
                        <td>
                            @foreach($termo->remissivas as $rem)
                                <span class="d-inline-block bg-light text-body px-2 py-1 rounded-1 me-1" style="font-size:.875rem;">{{ $rem->termo }}</span>
                            @endforeach
                        </td>
                        <td>
                            @if($termo->enviado_sibi)
                                <span class="fw-medium text-primary">SIBI</span>
                            @endif
                            @if($termo->normalizado)
                                <span class="fw-medium text-warning">Normalizado</span>
                            @endif
                        </td>
                        <td>
                            <a href="javascript:void(0)" data-crud="show" data-id="{{ $termo->id }}" title="Ver Detalhes">
                                <i class="fa fa-eye text-primary"></i>
                            </a>
                            <a href="javascript:void(0)" data-crud="edit" data-id="{{ $termo->id }}" title="Editar">
                                <i class="fa fa-edit text-primary"></i>
                            </a>
                            <a href="javascript:void(0)" data-crud="delete" data-id="{{ $termo->id }}" title="Excluir">
                                <i class="fa fa-trash text-danger"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted fst-italic py-4">
                            @if(request('search'))
                                Nenhum termo encontrado para "{{ request('search') }}".
                            @else
                                Nenhum termo cadastrado.
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-center mt-3">
            {{ $termos->links() }}
        </div>
    </div>
</div>

<!-- Modal Formulário (create/edit) -->
<div class="modal fade" id="modalForm" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalFormTitle"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar"><span>&times;</span></button>
            </div>
            <form id="form" method="POST" action="{{ route('cdd.store') }}">
                @csrf
                @method('POST')
                <input type="hidden" id="id" name="id">
                <div class="modal-body">
                    @if($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <label class="fw-semibold text-secondary" for="assunto">Termo/Assunto *</label>
                            <input type="text" class="form-control @error('assunto') is-invalid @enderror" id="assunto" name="assunto" value="{{ old('assunto') }}" required>
                            @error('assunto')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="fw-semibold text-secondary" for="categoria">Categoria *</label>
                            <select class="form-select @error('categoria') is-invalid @enderror" id="categoria" name="categoria" required>
                                <option value="">Selecione...</option>
                                <option value="Autor" {{ old('categoria') == 'Autor' ? 'selected' : '' }}>Autor</option>
                                <option value="Assunto" {{ old('categoria') == 'Assunto' ? 'selected' : '' }}>Assunto</option>
                                <option value="Coleção" {{ old('categoria') == 'Coleção' ? 'selected' : '' }}>Coleção</option>
                            </select>
                            @error('categoria')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-12">
                            <label class="fw-semibold text-secondary" for="cdd_0">Códigos CDD</label>
                            <div id="containerCdds">
                                <div class="input-group mb-2">
                                    <input type="text" class="form-control" id="cdd_0" name="cdd[]" placeholder="Ex: 301.2" value="{{ old('cdd.0') }}">
                                </div>
                            </div>
                            @error('cdd')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                            <button type="button" class="btn btn-sm btn-outline-primary" data-crud="add-cdd">
                                <i class="fe fe-plus"></i> Adicionar CDD
                            </button>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-12">
                            <label class="fw-semibold text-secondary" for="remissiva_0">Remissivas</label>
                            <div id="containerRemissivas">
                                <div class="input-group mb-2">
                                    <input type="text" class="form-control" id="remissiva_0" name="remissiva[]" placeholder="Digite a remissiva" value="{{ old('remissiva.0') }}">
                                </div>
                            </div>
                            @error('remissiva')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                            <button type="button" class="btn btn-sm btn-outline-primary" data-crud="add-remissiva">
                                <i class="fe fe-plus"></i> Adicionar Remissiva
                            </button>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="enviado_para_sibi" name="enviado_para_sibi" value="1" {{ old('enviado_para_sibi') ? 'checked' : '' }}>
                                <label class="form-check-label" for="enviado_para_sibi">Enviado para SIBI</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="normalizado" name="normalizado" value="1" {{ old('normalizado') ? 'checked' : '' }}>
                                <label class="form-check-label" for="normalizado">Normalizado</label>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <label class="fw-semibold text-secondary" for="observacao">Observações</label>
                            <textarea class="form-control" id="observacao" name="observacao" rows="3">{{ old('observacao') }}</textarea>
                            @error('observacao')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div id="formAlert" class="mt-3"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </form>
        </div>
    </div>
</div>

@include('cdd.partials.detalhes')

<!-- Modal Confirmar Exclusão -->
<div class="modal fade" id="modalDelete" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirmar Exclusão</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <p>Deseja realmente excluir este termo?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="btnConfirmDelete">Excluir</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('javascripts_bottom')
    @parent
    <script>
// Escapa dado vindo do servidor antes de montar HTML via innerHTML (plano §4, regra 8).
function escapeHtml(value) {
    return $('<div>').text(value === null || value === undefined ? '' : String(value)).html();
}

const ROUTES = {
    store: '{{ route("cdd.store") }}',
    show: (id) => '{{ route("cdd.show", ":id") }}'.replace(':id', id),
    update: (id) => '{{ route("cdd.update", ":id") }}'.replace(':id', id),
    destroy: (id) => '{{ route("cdd.destroy", ":id") }}'.replace(':id', id),
};

const TOKEN = '{{ csrf_token() }}';
const INDEX_URL = '{{ route("cdd.index") }}';

// Monta o input via jQuery .val() para não interpretar o valor como HTML.
function appendInput(containerId, name, value, placeholder) {
    const $input = $('<input>', { type: 'text', class: 'form-control', name: name, placeholder: placeholder }).val(value || '');
    $('#' + containerId).append($('<div class="input-group mb-2">').append($input));
}

function refreshTable(url) {
    $.ajax({
        url: url || window.location.href,
        type: 'GET',
        success: function (html) {
            const novo = $(html).find('#tabela-container').html();
            $('#tabela-container').html(novo);
        },
    });
}

function debounce(func, wait) {
    let timeout;
    return function (...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, args), wait);
    };
}

$('#inputSearch').on('input', debounce(function () {
    const searchValue = $(this).val();
    const url = new URL(INDEX_URL, window.location.origin);
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('sort')) url.searchParams.set('sort', urlParams.get('sort'));
    if (urlParams.has('direction')) url.searchParams.set('direction', urlParams.get('direction'));
    url.searchParams.set('search', searchValue);

    window.history.pushState({}, '', url);
    refreshTable(url.href);
}, 300));

$('.card-body form').on('submit', function (e) {
    e.preventDefault();
    const searchValue = $('#inputSearch').val();
    const url = new URL(INDEX_URL, window.location.origin);
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('sort')) url.searchParams.set('sort', urlParams.get('sort'));
    if (urlParams.has('direction')) url.searchParams.set('direction', urlParams.get('direction'));
    url.searchParams.set('search', searchValue);

    window.history.pushState({}, '', url);
    refreshTable(url.href);
});

$(document).on('click', '#tabela-container a', function (e) {
    if ($(this).attr('href').includes('javascript:void(0)')) return;
    e.preventDefault();
    const url = $(this).attr('href');
    window.history.pushState({}, '', url);
    refreshTable(url);
});

$(document).on('click', '[data-crud="create"]', function () {
    $('#modalFormTitle').text('Novo Termo');
    $('#form')[0].reset();
    $('#form').attr('action', ROUTES.store);
    $('input[name="_method"]').val('POST');
    $('#id').val('');
    $('#formAlert').empty();
    $('#containerCdds').html('<div class="input-group mb-2"><input type="text" class="form-control" name="cdd[]" placeholder="Ex: 301.2"></div>');
    $('#containerRemissivas').html('<div class="input-group mb-2"><input type="text" class="form-control" name="remissiva[]" placeholder="Digite a remissiva"></div>');
    $('#modalForm').modal('show');
});

$(document).on('click', '[data-crud="show"]', function () {
    cddShowDetalhes($(this).data('id'));
});

$(document).on('click', '[data-crud="edit"]', function () {
    const id = $(this).data('id');
    $.get(ROUTES.show(id), function (data) {
        $('#modalFormTitle').text('Editar Termo');
        $('#id').val(data.id);
        $('#assunto').val(data.assunto);
        $('#categoria').val(data.categoria);
        $('#enviado_para_sibi').prop('checked', data.enviado_sibi);
        $('#normalizado').prop('checked', data.normalizado);
        $('#observacao').val(data.observacao);
        $('#formAlert').empty();

        $('#containerCdds').html('');
        if (data.cdds && data.cdds.length > 0) {
            data.cdds.forEach(function (cdd) {
                appendInput('containerCdds', 'cdd[]', cdd.ncdd, 'Ex: 301.2');
            });
        } else {
            appendInput('containerCdds', 'cdd[]', '', 'Ex: 301.2');
        }

        $('#containerRemissivas').html('');
        if (data.remissivas && data.remissivas.length > 0) {
            data.remissivas.forEach(function (rem) {
                appendInput('containerRemissivas', 'remissiva[]', rem.termo || rem.titulo_remissiva, 'Digite a remissiva');
            });
        } else {
            appendInput('containerRemissivas', 'remissiva[]', '', 'Digite a remissiva');
        }

        $('input[name="_method"]').val('PUT');
        $('#form').attr('action', ROUTES.update(id));
        $('#modalForm').modal('show');
    });
});

$(document).on('click', '[data-crud="delete"]', function () {
    const id = $(this).data('id');
    $('#btnConfirmDelete').data('id', id);
    $('#modalDelete').modal('show');
});

$(document).on('click', '[data-crud="add-cdd"]', function () {
    $('#containerCdds').append('<div class="input-group mb-2"><input type="text" class="form-control" name="cdd[]" placeholder="Ex: 301.2"><button type="button" class="btn btn-outline-danger" data-crud="remove-field"><i class="fe fe-x"></i></button></div>');
});

$(document).on('click', '[data-crud="add-remissiva"]', function () {
    $('#containerRemissivas').append('<div class="input-group mb-2"><input type="text" class="form-control" name="remissiva[]" placeholder="Digite a remissiva"><button type="button" class="btn btn-outline-danger" data-crud="remove-field"><i class="fe fe-x"></i></button></div>');
});

$(document).on('click', '[data-crud="remove-field"]', function () {
    $(this).closest('.input-group').remove();
});

$('#form').on('submit', function (e) {
    e.preventDefault();
    const $alert = $('#formAlert');
    $alert.empty();

    $.ajax({
        url: $(this).attr('action'),
        type: $('input[name="_method"]').val(),
        data: $(this).serialize(),
        success: function (response) {
            $('#modalForm').modal('hide');
            alert(response.message);
            refreshTable();
        },
        error: function (xhr) {
            const msg = xhr.responseJSON && xhr.responseJSON.message
                ? xhr.responseJSON.message
                : 'Erro ao salvar!';
            $alert.html('<div class="alert alert-danger">' + escapeHtml(msg) + '</div>');
        },
    });
});

$('#btnConfirmDelete').on('click', function () {
    const id = $(this).data('id');
    $('#modalDelete').modal('hide');

    $.ajax({
        url: ROUTES.destroy(id),
        type: 'DELETE',
        data: { _token: TOKEN },
        success: function (response) {
            alert(response.message);
            refreshTable();
        },
    });
});
</script>
@endsection
