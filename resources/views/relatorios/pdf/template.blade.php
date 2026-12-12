<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $titulo }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #003366;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #003366;
            font-size: 24px;
            margin: 10px 0;
        }
        .header .subtitle {
            color: #666;
            font-size: 14px;
        }
        .info-box {
            background: #f5f5f5;
            padding: 15px;
            margin: 20px 0;
            border-left: 4px solid #003366;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table th {
            background: #003366;
            color: white;
            padding: 10px;
            text-align: left;
            font-weight: bold;
        }
        table td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        table tr:nth-child(even) {
            background: #f9f9f9;
        }
        .stats-grid {
            display: table;
            width: 100%;
            margin: 20px 0;
        }
        .stat-item {
            display: table-cell;
            width: 25%;
            text-align: center;
            padding: 15px;
            border: 1px solid #ddd;
        }
        .stat-value {
            font-size: 24px;
            font-weight: bold;
            color: #003366;
        }
        .stat-label {
            font-size: 11px;
            color: #666;
            margin-top: 5px;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #003366;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        .page-break {
            page-break-after: always;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 11px; }
        .badge-success { background: #28a745; color: #fff; }
        .badge-warning { background: #ffc107; color: #333; }
        .badge-info { background: #17a2b8; color: #fff; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $titulo }}</h1>
        <div class="subtitle">
            Sistema CDD - Biblioteca Florestan Fernandes<br>
            Gerado em: {{ date('d/m/Y H:i') }}
        </div>
    </div>

    {{-- Consolidado --}}
    @if($tipo == 'consolidado' && isset($data['stats']))
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-value">{{ number_format($data['stats']['total_termos'] ?? 0) }}</div>
                <div class="stat-label">Total de Termos</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">{{ number_format($data['stats']['total_cdds'] ?? 0) }}</div>
                <div class="stat-label">Total de CDDs</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">{{ number_format($data['stats']['total_remissivas'] ?? 0) }}</div>
                <div class="stat-label">Remissivas</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">{{ number_format($data['stats']['termos_normalizados'] ?? 0) }}</div>
                <div class="stat-label">Normalizados</div>
            </div>
        </div>
        @if(isset($data['categorias']) && count($data['categorias']) > 0)
            <h3>Top Categorias</h3>
            <table>
                <thead><tr><th>Categoria</th><th class="text-right">Total</th></tr></thead>
                <tbody>
                @foreach($data['categorias'] as $cat)
                    <tr><td>{{ $cat->categoria ?? '-' }}</td><td class="text-right">{{ number_format($cat->total ?? 0) }}</td></tr>
                @endforeach
                </tbody>
            </table>
        @endif
    @endif

    {{-- Termos por Categoria --}}
    @if($tipo == 'termos-categoria' && isset($data['dados']))
        <table>
            <thead>
                <tr>
                    <th>Categoria</th>
                    <th class="text-right">Total</th>
                    <th class="text-right">Percentual</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['dados'] as $item)
                <tr>
                    <td>{{ $item->categoria ?: 'Sem categoria' }}</td>
                    <td class="text-right">{{ number_format($item->total) }}</td>
                    <td class="text-right">{{ number_format(($item->total / max($data['totalGeral'], 1)) * 100, 2) }}%</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="background: #f0f0f0; font-weight: bold;">
                    <td>TOTAL</td>
                    <td class="text-right">{{ number_format($data['totalGeral']) }}</td>
                    <td class="text-right">100%</td>
                </tr>
            </tfoot>
        </table>
    @endif

    {{-- Evolução Temporal --}}
    @if($tipo == 'evolucao-temporal' && isset($data['dados']))
        <table>
            <thead><tr><th>Mês/Ano</th><th class="text-right">Total</th></tr></thead>
            <tbody>
            @forelse($data['dados'] as $item)
                <tr><td>{{ $item->periodo ?? $item->mes ?? '-' }}</td><td class="text-right">{{ number_format($item->total ?? 0) }}</td></tr>
            @empty
                <tr><td colspan="2" class="text-center">Nenhum dado encontrado</td></tr>
            @endforelse
            </tbody>
        </table>
    @endif

    {{-- Status de Normalização --}}
    @if($tipo == 'status-normalizacao')
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-value">{{ number_format($data['total'] ?? 0) }}</div>
                <div class="stat-label">Total de Termos</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">{{ number_format($data['normalizados'] ?? 0) }}</div>
                <div class="stat-label">Normalizados</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">{{ number_format($data['enviados_sibi'] ?? 0) }}</div>
                <div class="stat-label">Enviados SIBI</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">{{ number_format($data['pendentes'] ?? 0) }}</div>
                <div class="stat-label">Pendentes</div>
            </div>
        </div>
    @endif

    {{-- Produtividade por Usuário --}}
    @if($tipo == 'produtividade-usuarios' && isset($data['dados']))
        <table>
            <thead><tr><th>Usuário</th><th class="text-right">Termos</th></tr></thead>
            <tbody>
            @forelse($data['dados'] as $item)
                <tr><td>{{ $item->name ?? '-' }}</td><td class="text-right">{{ number_format($item->total ?? 0) }}</td></tr>
            @empty
                <tr><td colspan="2" class="text-center">Nenhum dado encontrado</td></tr>
            @endforelse
            </tbody>
        </table>
    @endif

    {{-- Análise CDD --}}
    @if($tipo == 'analise-cdd')
        @if(isset($data['topCdds']) && count($data['topCdds']) > 0)
            <h3>Top 20 Códigos CDD</h3>
            <table>
                <thead><tr><th>Código CDD</th><th class="text-right">Ocorrências</th></tr></thead>
                <tbody>
                @foreach($data['topCdds'] as $cdd)
                    <tr><td>{{ $cdd->ncdd ?? '-' }}</td><td class="text-right">{{ number_format($cdd->total ?? 0) }}</td></tr>
                @endforeach
                </tbody>
            </table>
        @endif
        @if(isset($data['distribuicao']) && count($data['distribuicao']) > 0)
            <h3>Distribuição por Faixa</h3>
            <table>
                <thead><tr><th>Faixa</th><th class="text-right">Total</th></tr></thead>
                <tbody>
                @foreach($data['distribuicao'] as $dist)
                    <tr><td>{{ $dist->faixa ?? '-' }}</td><td class="text-right">{{ number_format($dist->total ?? 0) }}</td></tr>
                @endforeach
                </tbody>
            </table>
        @endif
    @endif

    {{-- Remissivas --}}
    @if($tipo == 'remissivas')
        @if(isset($data['stats']))
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-value">{{ number_format($data['stats']['total_termos_com_remissivas'] ?? 0) }}</div>
                    <div class="stat-label">Termos c/ Remissivas</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">{{ number_format($data['stats']['total_remissivas'] ?? 0) }}</div>
                    <div class="stat-label">Total Remissivas</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">{{ number_format($data['stats']['media_remissivas_por_termo'] ?? 0, 1) }}</div>
                    <div class="stat-label">Média p/ Termo</div>
                </div>
            </div>
        @endif
        @if(isset($data['termosComRemissivas']) && count($data['termosComRemissivas']) > 0)
            <h3>Termos com Mais Remissivas</h3>
            <table>
                <thead><tr><th>Termo</th><th class="text-right">Remissivas</th></tr></thead>
                <tbody>
                @foreach($data['termosComRemissivas'] as $item)
                    <tr><td>{{ $item->assunto ?? '-' }}</td><td class="text-right">{{ number_format($item->total_remissivas ?? 0) }}</td></tr>
                @endforeach
                </tbody>
            </table>
        @endif
    @endif

    <div class="footer">
        <p>© {{ date('Y') }} FFLCH - Biblioteca Florestan Fernandes. Todos os direitos reservados.</p>
        <p>Sistema de Gestão CDD - Classificação Decimal de Dewey</p>
    </div>
</body>
</html>
