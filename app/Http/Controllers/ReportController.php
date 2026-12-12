<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Termo;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    private const RELATORIOS_DISPONIVEIS = [
        'termos-categoria' => 'termos-categoria',
        'evolucao-temporal' => 'evolucao-temporal',
        'status-normalizacao' => 'status-normalizacao',
        'produtividade-usuarios' => 'produtividade-usuarios',
        'analise-cdd' => 'analise-cdd',
        'remissivas' => 'remissivas',
        'consolidado' => 'consolidado',
    ];

    public function __construct(
        private readonly ReportService $reportService,
    ) {}

    public function index(): View
    {
        $reports = [
            [
                'title' => 'Distribuição de Termos por Categoria',
                'description' => 'Visualize quantos termos existem em cada categoria do sistema',
                'icon' => 'fa-chart-pie',
                'route' => 'relatorios.termos-categoria',
                'color' => 'primary',
            ],
            [
                'title' => 'Evolução Temporal de Cadastros',
                'description' => 'Acompanhe a evolução de cadastros ao longo do tempo',
                'icon' => 'fa-chart-line',
                'route' => 'relatorios.evolucao-temporal',
                'color' => 'success',
            ],
            [
                'title' => 'Status de Normalização',
                'description' => 'Monitore o progresso de normalização dos termos',
                'icon' => 'fa-tasks',
                'route' => 'relatorios.status-normalizacao',
                'color' => 'warning',
            ],
            [
                'title' => 'Produtividade por Usuário',
                'description' => 'Analise a contribuição de cada usuário no sistema',
                'icon' => 'fa-users',
                'route' => 'relatorios.produtividade-usuarios',
                'color' => 'info',
            ],
            [
                'title' => 'Análise de Classificação CDD',
                'description' => 'Veja a distribuição dos números CDD mais utilizados',
                'icon' => 'fa-book',
                'route' => 'relatorios.analise-cdd',
                'color' => 'purple',
            ],
            [
                'title' => 'Relatório de Remissivas',
                'description' => 'Análise de termos relacionados e suas conexões',
                'icon' => 'fa-link',
                'route' => 'relatorios.remissivas',
                'color' => 'teal',
            ],
            [
                'title' => 'Relatório Consolidado Geral',
                'description' => 'Visão geral completa do sistema com todos os indicadores',
                'icon' => 'fa-chart-bar',
                'route' => 'relatorios.consolidado',
                'color' => 'danger',
            ],
        ];

        return view('relatorios.index', compact('reports'));
    }

    public function termosPorCategoria(Request $request): View
    {
        $query = Termo::select('categoria', DB::raw('count(*) as total'))
            ->groupBy('categoria')
            ->orderBy('total', 'desc');

        if ($request->filled('data_inicio')) {
            $query->where('open_date', '>=', $request->string('data_inicio'));
        }

        if ($request->filled('data_fim')) {
            $query->where('open_date', '<=', $request->string('data_fim'));
        }

        $dados = $query->get();
        $totalGeral = $dados->sum('total');

        return view('relatorios.termos-categoria', compact('dados', 'totalGeral'));
    }

    public function evolucaoTemporal(Request $request): View
    {
        $dados = $this->reportService->temporalEvolution(
            categoria: $request->filled('categoria') ? $request->string('categoria')->toString() : null,
        );

        $categorias = Termo::select('categoria')->distinct()->pluck('categoria');

        return view('relatorios.evolucao-temporal', compact('dados', 'categorias'));
    }

    public function statusNormalizacao(Request $request): View
    {
        $data = $this->reportService->normalizationStatus(
            categoria: $request->filled('categoria') ? $request->string('categoria')->toString() : null,
        );

        return view('relatorios.status-normalizacao', $data);
    }

    public function produtividadeUsuarios(Request $request): View
    {
        $dados = $this->reportService->userProductivity(
            dataInicio: $request->filled('data_inicio') ? $request->string('data_inicio')->toString() : null,
            dataFim: $request->filled('data_fim') ? $request->string('data_fim')->toString() : null,
            limit: (int) $request->input('top', 10),
        );

        return view('relatorios.produtividade-usuarios', compact('dados'));
    }

    public function analiseClassificacaoCdd(): View
    {
        $topCdds = $this->reportService->topCdds();
        $distribuicao = $this->reportService->cddDistribution();

        return view('relatorios.analise-cdd', compact('topCdds', 'distribuicao'));
    }

    public function relatorioRemissivas(): View
    {
        $termosComRemissivas = $this->reportService->topRemissivas();
        $stats = $this->reportService->remissivaStats();

        return view('relatorios.remissivas', array_merge(
            ['termosComRemissivas' => $termosComRemissivas],
            $stats,
        ));
    }

    public function relatorioConsolidado(): View
    {
        $stats = $this->reportService->consolidatedStats();
        $categorias = $this->reportService->topCategories();

        return view('relatorios.consolidado', compact('stats', 'categorias'));
    }

    public function exportPdf(string $tipo): Response
    {
        if (! array_key_exists($tipo, self::RELATORIOS_DISPONIVEIS)) {
            abort(404, 'Relatório não encontrado.');
        }

        $data = match ($tipo) {
            'termos-categoria' => [
                'dados' => Termo::selectRaw('categoria, COUNT(*) as total')
                    ->groupBy('categoria')
                    ->orderBy('total', 'desc')
                    ->get(),
                'totalGeral' => Termo::count(),
            ],
            'evolucao-temporal' => [
                'dados' => $this->reportService->temporalEvolution(),
            ],
            'status-normalizacao' => $this->reportService->normalizationStatus(),
            'produtividade-usuarios' => [
                'dados' => $this->reportService->userProductivity(),
            ],
            'analise-cdd' => [
                'topCdds' => $this->reportService->topCdds(),
                'distribuicao' => $this->reportService->cddDistribution(),
            ],
            'remissivas' => array_merge(
                ['termosComRemissivas' => $this->reportService->topRemissivas()],
                $this->reportService->remissivaStats(),
            ),
            'consolidado' => [
                'stats' => $this->reportService->consolidatedStats(),
                'categorias' => $this->reportService->topCategories(),
            ],
        };

        $titulo = match ($tipo) {
            'termos-categoria' => 'Distribuição de Termos por Categoria',
            'evolucao-temporal' => 'Evolução Temporal de Cadastros',
            'status-normalizacao' => 'Status de Normalização',
            'produtividade-usuarios' => 'Produtividade por Usuário',
            'analise-cdd' => 'Análise de Classificação CDD',
            'remissivas' => 'Relatório de Remissivas',
            'consolidado' => 'Relatório Consolidado Geral',
        };

        $pdf = Pdf::loadView('relatorios.pdf.template', [
            'titulo' => $titulo,
            'data' => $data,
            'tipo' => $tipo,
        ]);

        return $pdf->download('relatorio-'.$tipo.'-'.now()->format('Y-m-d').'.pdf');
    }
}
