{{-- Detalhe moderno reutilizado pela gestão e pela busca (T-008). --}}
<div class="modal fade cdd-detail-modal" id="modalDetalhes" tabindex="-1" role="dialog" aria-label="Detalhes do termo" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div id="cddDetailBody"></div>
        </div>
    </div>
</div>

<script>
(function () {
    const CDD_SHOW_URL = '{{ route("cdd.show", ":id") }}';

    function cddEscape(value) {
        return $('<div>').text(value === null || value === undefined ? '' : String(value)).html();
    }

    function cddFormatDate(value) {
        if (!value) {
            return '—';
        }

        const date = new Date(value);
        if (Number.isNaN(date.getTime())) {
            return '—';
        }

        return date.toLocaleString('pt-BR', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
        });
    }

    // Separa o período de vida do autor do restante do assunto
    // ("ABELARDO, PEDRO, 1079-1142" vira título "ABELARDO, PEDRO" + período "1079–1142").
    function cddSplitAutor(assunto, categoria) {
        const texto = assunto === null || assunto === undefined ? '' : String(assunto);

        if (categoria !== 'Autor') {
            return { titulo: texto, periodo: '' };
        }

        const match = texto.match(/^(.*?),\s*(\d{3,4})\s*[-–]\s*(\d{3,4})\s*$/);
        if (!match) {
            return { titulo: texto, periodo: '' };
        }

        return { titulo: match[1], periodo: match[2] + '–' + match[3] };
    }

    function cddStatusChip(label, ok) {
        return '<span class="cdd-detail-status-chip' + (ok ? ' is-ok' : '') + '">'
            + '<span class="cdd-detail-status-dot" aria-hidden="true"></span>'
            + cddEscape(label)
            + '</span>';
    }

    function cddRenderDetalhes(data) {
        const categoria = data.categoria || 'Sem categoria';
        const titulo = cddSplitAutor(data.assunto, categoria);
        const icones = { Autor: 'fa-user', 'Assunto': 'fa-tag', 'Coleção': 'fa-layer-group' };
        const icone = Object.prototype.hasOwnProperty.call(icones, categoria) ? icones[categoria] : 'fa-bookmark';

        const cdds = data.cdds && data.cdds.length > 0
            ? data.cdds.map(function (cdd) {
                return String(cdd.ncdd)
                    .split(/\s+/)
                    .filter(function (part) { return part !== ''; })
                    .map(function (part) {
                        return '<span class="cdd-detail-cdd-value">' + cddEscape(part) + '</span>';
                    })
                    .join('');
            }).join('')
            : '<span class="cdd-detail-empty">Nenhum CDD cadastrado</span>';

        const remissivas = data.remissivas && data.remissivas.length > 0
            ? data.remissivas.map(function (rem) {
                const texto = rem.termo || rem.titulo_remissiva || '';
                return '<div class="cdd-detail-list-item">' + cddEscape(texto) + '</div>';
            }).join('')
            : '<div class="cdd-detail-empty">Nenhuma remissiva cadastrada.</div>';

        const observacao = data.observacao && data.observacao !== 'NULL'
            ? '<div class="cdd-detail-section">'
                + '<div class="cdd-detail-section-label">Observações</div>'
                + '<p class="cdd-detail-obs-text">' + cddEscape(data.observacao) + '</p>'
                + '</div>'
            : '';

        const situacao = cddStatusChip(data.enviado_sibi ? 'Enviado ao SIBI' : 'Não enviado ao SIBI', !!data.enviado_sibi)
            + cddStatusChip(data.normalizado ? 'Normalizado' : 'Não normalizado', !!data.normalizado);

        const usuario = data.usuario && data.usuario.name ? data.usuario.name : 'Sistema';

        return '<div class="cdd-detail-inner">'
            + '<button type="button" class="cdd-detail-close" data-dismiss="modal" aria-label="Fechar">&times;</button>'
            + '<div class="cdd-detail-header">'
                + '<span class="cdd-detail-badge"><i class="fa ' + icone + '" aria-hidden="true"></i> ' + cddEscape(categoria) + '</span>'
            + '</div>'
            + '<div class="cdd-detail-heading">'
                + '<h2 class="cdd-detail-title" id="cddDetailTitle">' + cddEscape(titulo.titulo) + '</h2>'
                + (titulo.periodo ? '<p class="cdd-detail-period">' + cddEscape(titulo.periodo) + '</p>' : '')
            + '</div>'
            + '<div class="cdd-detail-divider"></div>'
            + '<div class="cdd-detail-body">'
                + '<div class="cdd-detail-main">'
                    + '<div class="cdd-detail-section">'
                        + '<div class="cdd-detail-section-label">Situação</div>'
                        + '<div class="cdd-detail-status">' + situacao + '</div>'
                    + '</div>'
                    + '<div class="cdd-detail-section">'
                        + '<div class="cdd-detail-section-label">Remissivas (formas variantes)</div>'
                        + '<div class="cdd-detail-list">' + remissivas + '</div>'
                    + '</div>'
                    + observacao
                + '</div>'
                + '<aside class="cdd-detail-cdd-card">'
                    + '<div class="cdd-detail-cdd-label">Código CDD</div>'
                    + '<div class="cdd-detail-cdd-values">' + cdds + '</div>'
                + '</aside>'
            + '</div>'
            + '<div class="cdd-detail-footer">'
                + '<span>Cadastrado <strong>' + cddEscape(cddFormatDate(data.open_date)) + '</strong></span>'
                + '<span>Atualizado <strong>' + cddEscape(cddFormatDate(data.update_date)) + '</strong></span>'
                + '<span class="cdd-detail-footer-origin">Origem <strong>' + cddEscape(usuario) + '</strong></span>'
            + '</div>'
            + '</div>';
    }

    window.cddShowDetalhes = function (id) {
        $.get(CDD_SHOW_URL.replace(':id', id), function (data) {
            $('#cddDetailBody').html(cddRenderDetalhes(data));
            $('#modalDetalhes').modal('show');
        }).fail(function () {
            $('#cddDetailBody').html('<div class="cdd-detail-error">Não foi possível carregar os detalhes do termo.</div>');
            $('#modalDetalhes').modal('show');
        });
    };
})();
</script>
