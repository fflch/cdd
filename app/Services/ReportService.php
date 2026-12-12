<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Cdd;
use App\Models\Remissiva;
use App\Models\Termo;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Lógica de negócio para os relatórios estatísticos do CDD.
 *
 * Cada método retorna exatamente as variáveis consumidas pela view
 * correspondente em resources/views/relatorios/. Mantém o controller fino
 * (só orquestra) e a consulta testável.
 */
class ReportService
{
    /**
     * Evolução de cadastros agrupados por mês (YYYY-MM).
     */
    public function temporalEvolution(?string $categoria = null): Collection
    {
        return Termo::query()
            ->select(DB::raw("DATE_FORMAT(open_date, '%Y-%m') as mes"), DB::raw('COUNT(*) as total'))
            ->whereNotNull('open_date')
            ->when($categoria !== null && $categoria !== '', function ($q) use ($categoria): void {
                $q->where('categoria', $categoria);
            })
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();
    }

    /**
     * Status de normalização e envio ao SIBI.
     *
     * @return array<string, int|float>
     */
    public function normalizationStatus(?string $categoria = null): array
    {
        $base = Termo::query()
            ->when($categoria !== null && $categoria !== '', function ($q) use ($categoria): void {
                $q->where('categoria', $categoria);
            });

        $total = (clone $base)->count();
        $normalizados = (clone $base)->where('normalizado', true)->count();
        $enviadosSibi = (clone $base)->where('enviado_sibi', true)->count();

        $naoNormalizados = $total - $normalizados;
        $pendentes = $total - $enviadosSibi;

        return [
            'total' => $total,
            'normalizados' => $normalizados,
            'naoNormalizados' => $naoNormalizados,
            'taxaNormalizacao' => $total > 0 ? round(($normalizados / $total) * 100) : 0,
            'enviadosSibi' => $enviadosSibi,
            'pendentes' => $pendentes,
            'taxaEnvio' => $total > 0 ? round(($enviadosSibi / $total) * 100) : 0,
        ];
    }

    /**
     * Ranking de produtividade por usuário (termos cadastrados).
     */
    public function userProductivity(?string $dataInicio = null, ?string $dataFim = null, int $limit = 10): Collection
    {
        return Termo::query()
            ->select('id_usuario', DB::raw('COUNT(*) as total'))
            ->with('usuario')
            ->when($dataInicio !== null, function ($q) use ($dataInicio): void {
                $q->where('open_date', '>=', $dataInicio);
            })
            ->when($dataFim !== null, function ($q) use ($dataFim): void {
                $q->where('open_date', '<=', $dataFim);
            })
            ->whereNotNull('id_usuario')
            ->groupBy('id_usuario')
            ->orderByDesc('total')
            ->limit($limit)
            ->get();
    }

    /**
     * Top 20 códigos CDD mais utilizados.
     */
    public function topCdds(): Collection
    {
        return Cdd::query()
            ->select('ncdd', DB::raw('COUNT(*) as total'))
            ->groupBy('ncdd')
            ->orderByDesc('total')
            ->limit(20)
            ->get();
    }

    /**
     * Distribuição de CDDs por centena (faixas de 100).
     */
    public function cddDistribution(): Collection
    {
        // FLOOR do valor numérico do CDD até a centena inferior.
        return Cdd::query()
            ->select(DB::raw('FLOOR(CAST(ncdd AS DECIMAL(10,0))) AS faixa'), DB::raw('COUNT(*) as total'))
            ->groupBy('faixa')
            ->orderBy('faixa')
            ->get();
    }

    /**
     * Termos com mais remissivas (top).
     *
     * @return Collection<int, Termo>
     */
    public function topRemissivas(): Collection
    {
        return Termo::query()
            ->withCount('remissivas')
            ->having('remissivas_count', '>', 0)
            ->orderByDesc('remissivas_count')
            ->limit(20)
            ->get();
    }

    /**
     * Estatísticas gerais das remissivas.
     *
     * @return array<string, int|float>
     */
    public function remissivaStats(): array
    {
        $totalRemissivas = Remissiva::count();
        $totalTermos = Termo::count();
        $termosComRemissivas = Termo::has('remissivas')->count();

        return [
            'totalRemissivas' => $totalRemissivas,
            'totalTermos' => $totalTermos,
            'mediaRemissivas' => $totalTermos > 0 ? round($totalRemissivas / $totalTermos, 2) : 0,
            'termosSemRemissivas' => $totalTermos - $termosComRemissivas,
        ];
    }

    /**
     * Indicadores consolidados do sistema (cards do relatório geral).
     *
     * @return array<string, mixed>
     */
    public function consolidatedStats(): array
    {
        $totalTermos = Termo::count();
        $termosNormalizados = Termo::where('normalizado', true)->count();
        $usuariosAtivos = User::count();

        return [
            'total_termos' => $totalTermos,
            'total_cdds' => Cdd::count(),
            'total_remissivas' => Remissiva::count(),
            'usuarios_ativos' => $usuariosAtivos,
            'termos_normalizados' => $termosNormalizados,
            'taxa_normalizacao' => $totalTermos > 0 ? round(($termosNormalizados / $totalTermos) * 100) : 0,
            'termos_ultimo_mes' => Termo::where('open_date', '>=', now()->subMonth())->count(),
            'termos_enviados_sibi' => Termo::where('enviado_sibi', true)->count(),
            'total_usuarios' => User::count(),
        ];
    }

    /**
     * Categorias mais populares.
     */
    public function topCategories(): Collection
    {
        return Termo::query()
            ->select('categoria', DB::raw('COUNT(*) as total'))
            ->groupBy('categoria')
            ->orderByDesc('total')
            ->limit(10)
            ->get();
    }
}
