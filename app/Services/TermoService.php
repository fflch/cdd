<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Cdd;
use App\Models\Remissiva;
use App\Models\Termo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

/**
 * Lógica de negócio para Termos CDD (assuntos/autor/coleção).
 *
 * Encapsula a criação e atualização transacional de um Termo junto aos seus
 * códigos CDD e remissivas, além da busca com filtros. Isolar essa lógica em
 * um Service mantém o Controller fino e a regra testável/reutilizável — conforme
 * o padrão MVC estrito da STI-FFLCH.
 */
class TermoService
{
    /**
     * Normaliza os dados validados para o formato esperado pela tabela `termos`.
     *
     * O frontend envia `enviado_para_sibi` (checkbox), mas o banco guarda a
     * coluna como `enviado_sibi`. Aqui fazemos a ponte.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function normalizeData(array $validated): array
    {
        $data = Arr::except($validated, ['cdd', 'remissiva', 'enviado_para_sibi']);

        // Ponte enviado_para_sibi (form) -> enviado_sibi (banco)
        $data['enviado_sibi'] = Arr::get($validated, 'enviado_sibi',
            Arr::get($validated, 'enviado_para_sibi', false));

        // Os campos booleans do banco legado vêm como string '0'/'1' — aceitamos ambos.
        return $data;
    }

    /**
     * Recria os códigos CDD vinculados a um termo.
     *
     * @param  array<int, string>|null  $cdds
     */
    private function syncCdds(int $termoId, ?array $cdds): void
    {
        Cdd::where('termo_id', $termoId)->delete();

        if (empty($cdds)) {
            return;
        }

        $rows = array_values(array_filter(array_map('trim', $cdds), fn ($c) => $c !== ''));
        foreach ($rows as $ncdd) {
            Cdd::create(['termo_id' => $termoId, 'ncdd' => $ncdd]);
        }
    }

    /**
     * Recria as remissivas vinculadas a um termo.
     *
     * @param  array<int, string>|null  $remissivas
     */
    private function syncRemissivas(int $termoId, ?array $remissivas): void
    {
        Remissiva::where('termo_id', $termoId)->delete();

        if (empty($remissivas)) {
            return;
        }

        $rows = array_values(array_filter(array_map('trim', $remissivas), fn ($r) => $r !== ''));
        foreach ($rows as $titulo) {
            Remissiva::create(['termo_id' => $termoId, 'titulo_remissiva' => $titulo]);
        }
    }

    /**
     * Cria um termo com seus CDDs e remissivas, dentro de uma transação.
     *
     * @param  array<string, mixed>  $validated  Dados já validados pelo FormRequest.
     * @param  int|null  $userId  Identificador do usuário (id em `usuarios`).
     */
    public function create(array $validated, ?int $userId): Termo
    {
        return DB::transaction(function () use ($validated, $userId): Termo {
            $data = $this->normalizeData($validated);
            $data['id_usuario'] = $userId;
            $data['open_date'] = $data['open_date'] ?? now();
            $data['update_date'] = now();

            $termo = Termo::create($data);

            $this->syncCdds($termo->id, Arr::get($validated, 'cdd'));
            $this->syncRemissivas($termo->id, Arr::get($validated, 'remissiva'));

            return $termo->fresh(['cdds', 'remissivas']);
        });
    }

    /**
     * Atualiza um termo e recria seus CDDs e remissivas.
     *
     * @param  array<string, mixed>  $validated
     */
    public function update(Termo $termo, array $validated): Termo
    {
        return DB::transaction(function () use ($termo, $validated): Termo {
            $data = $this->normalizeData($validated);
            $data['update_date'] = now();

            $termo->update($data);

            // Se o formulário enviou os arrays, recriia os vínculos.
            if (array_key_exists('cdd', $validated)) {
                $this->syncCdds($termo->id, Arr::get($validated, 'cdd'));
            }
            if (array_key_exists('remissiva', $validated)) {
                $this->syncRemissivas($termo->id, Arr::get($validated, 'remissiva'));
            }

            return $termo->fresh(['cdds', 'remissivas']);
        });
    }

    /**
     * Busca termos na tela pública.
     *
     * Aceita dois modos:
     * - unificado (T-009): `tipo` + `busca`, usado pelo seletor "Busca por";
     * - legado: `termo` (prefixo), `categoria` e `cdd` (prefixo), mantidos para
     *   que links e integrações antigas continuem funcionando.
     *
     * @return Collection<int, Termo>
     */
    public function search(
        string $termo = '',
        string $categoria = '',
        string $cdd = '',
        string $tipo = '',
        string $busca = '',
    ): Collection {
        $busca = trim($busca);

        /** @var Builder<Termo> $query */
        $query = Termo::with(['cdds', 'remissivas', 'usuario']);

        if ($busca !== '') {
            $this->applyBusca($query, $tipo, $busca);
        } else {
            if ($termo !== '') {
                $query->where('assunto', 'like', $termo.'%');
            }
            if ($categoria !== '') {
                $query->where('categoria', $categoria);
            }
            if ($cdd !== '') {
                $query->whereHas('cdds', function ($q) use ($cdd): void {
                    $q->where('ncdd', 'like', $cdd.'%');
                });
            }
        }

        if ($busca !== '' && $tipo === 'categoria') {
            $query->orderBy('categoria');
        }
        $query->orderBy('assunto');

        $results = $query->get();

        // Busca por CDD (unificada ou legada) re-ordena em PHP pelo valor
        // numérico máximo extraído de cada ncdd, pois os valores podem ser
        // strings compostas como "342 342.05 (*)" — onde o CAST SQL pegaria
        // apenas o prefixo "342", mas a posição correta é o maior número (342.05).
        $ordemCdd = $busca !== '' ? ($tipo === 'cdd' ? $busca : '') : $cdd;

        if ($ordemCdd !== '') {
            $results = $results->sort(function (Termo $a, Termo $b) use ($ordemCdd): int {
                $getMax = function (Termo $t) use ($ordemCdd): array {
                    $max = 0.0;
                    $matchedCdd = '';
                    /** @var Cdd $c */
                    foreach ($t->cdds as $c) {
                        // Considera apenas CDDs que correspondem ao filtro buscado
                        /** @phpstan-ignore property.notFound */
                        if (str_contains($c->ncdd, $ordemCdd)) {
                            // Extrai todos os números decimais da string ncdd que sejam palavras isoladas (ignora M228)
                            /** @phpstan-ignore property.notFound */
                            preg_match_all('/\b\d+(?:\.\d+)?/', $c->ncdd, $matches);
                            foreach ($matches[0] as $num) {
                                $val = (float) $num;
                                if ($val >= $max) {
                                    $max = $val;
                                    /** @phpstan-ignore property.notFound */
                                    $matchedCdd = $c->ncdd; // Guarda a string original para desempate
                                }
                            }
                        }
                    }

                    return [$max, $matchedCdd];
                };

                [$maxA, $strA] = $getMax($a);
                [$maxB, $strB] = $getMax($b);

                // Se o valor numérico máximo for igual (ex: 189 e 189 E23 v.), desempata pela string
                if ($maxA == $maxB) {
                    return strnatcasecmp($strA, $strB);
                }

                return $maxA <=> $maxB;
            })->values();
        }

        return $results;
    }

    /**
     * Aplica o filtro unificado conforme o critério "Busca por".
     *
     * @param  Builder<Termo>  $query
     */
    private function applyBusca(Builder $query, string $tipo, string $busca): void
    {
        $like = '%'.$busca.'%';

        switch ($tipo) {
            case 'cdd':
                $query->whereHas('cdds', function ($q) use ($like): void {
                    $q->where('ncdd', 'like', $like);
                });
                break;

            case 'termo':
                $query->where('assunto', 'like', $busca.'%');
                break;

            case 'categoria':
                $query->where('categoria', 'like', $like);
                break;

            case 'todos':
            default:
                $query->where(function ($q) use ($like): void {
                    $q->where('assunto', 'like', $like)
                        ->orWhere('observacao', 'like', $like)
                        ->orWhereHas('cdds', function ($q2) use ($like): void {
                            $q2->where('ncdd', 'like', $like);
                        })
                        ->orWhereHas('remissivas', function ($q2) use ($like): void {
                            $q2->where('titulo_remissiva', 'like', $like);
                        });
                });
        }
    }
}
