<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreTermoRequest;
use App\Http\Requests\UpdateTermoRequest;
use App\Models\Cdd;
use App\Models\Remissiva;
use App\Models\Termo;
use App\Services\TermoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class CddController extends Controller
{
    public function __construct(
        private readonly TermoService $termoService,
    ) {}

    public function index(Request $request): View
    {
        $query = Termo::with(['cdds', 'remissivas', 'usuario']);

        $search = $request->string('search')->toString();
        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('assunto', 'like', '%'.$search.'%')
                    ->orWhere('categoria', 'like', '%'.$search.'%')
                    ->orWhereHas('cdds', function ($q2) use ($search): void {
                        $q2->where('ncdd', 'like', '%'.$search.'%');
                    })
                    ->orWhereHas('remissivas', function ($q2) use ($search): void {
                        $q2->where('titulo_remissiva', 'like', '%'.$search.'%');
                    });
            });
        }

        $sort = in_array($request->string('sort')->toString(), ['assunto', 'categoria'])
            ? $request->string('sort')->toString()
            : 'assunto';
        $direction = $request->string('direction')->toString() === 'desc' ? 'desc' : 'asc';
        $query->orderBy($sort, $direction);

        $termos = $query->paginate(20)->appends($request->only(['search', 'sort', 'direction']));

        return view('cdd.index', compact('termos', 'sort', 'direction', 'search'));
    }

    public function store(StoreTermoRequest $request): JsonResponse
    {
        DB::beginTransaction();

        try {
            $termo = $this->termoService->create($request->validated(), auth()->user()?->id);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Termo criado com sucesso!',
                'termo' => $termo,
            ]);
        } catch (\Exception $exception) {
            DB::rollBack();
            Log::error('Erro ao criar termo: '.$exception->getMessage(), [
                'exception' => $exception,
                'user_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erro interno ao criar termo. Tente novamente.',
            ], 500);
        }
    }

    public function update(UpdateTermoRequest $request, Termo $termo): JsonResponse
    {
        DB::beginTransaction();

        try {
            $updated = $this->termoService->update($termo, $request->validated());

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Termo atualizado com sucesso!',
                'termo' => $updated,
            ]);
        } catch (\Exception $exception) {
            DB::rollBack();
            Log::error('Erro ao atualizar termo: '.$exception->getMessage(), [
                'termo_id' => $termo->id,
                'exception' => $exception,
                'user_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erro interno ao atualizar termo. Tente novamente.',
            ], 500);
        }
    }

    public function destroy(Termo $termo): JsonResponse
    {
        DB::beginTransaction();

        try {
            $id = $termo->id;

            Cdd::where('termo_id', $id)->delete();
            Remissiva::where('termo_id', $id)->delete();
            $termo->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Termo excluído com sucesso!',
            ]);
        } catch (\Exception $exception) {
            DB::rollBack();
            Log::error('Erro ao excluir termo: '.$exception->getMessage(), [
                'termo_id' => $termo->id,
                'exception' => $exception,
                'user_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erro interno ao excluir termo. Tente novamente.',
            ], 500);
        }
    }

    public function show(Termo $termo): JsonResponse
    {
        $termo->load(['cdds', 'remissivas', 'usuario']);

        return response()->json($termo);
    }

    public function buscar(Request $request): JsonResponse|View
    {
        $resultados = $this->termoService->search(
            termo: $request->string('termo')->toString(),
            categoria: $request->string('categoria')->toString(),
            cdd: $request->string('cdd')->toString(),
            tipo: $request->string('tipo')->toString(),
            busca: $request->string('busca')->toString(),
        );

        // A API pública mantém o contrato antigo: uma lista simples de termos.
        if ($request->wantsJson()) {
            return response()->json($resultados->values());
        }

        // A tela pagina no PHP para preservar a ordenação por CDD feita no service.
        $perPage = 25;
        $page = Paginator::resolveCurrentPage();

        $termos = new LengthAwarePaginator(
            $resultados->forPage($page, $perPage)->values(),
            $resultados->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()],
        );

        return view('cdd.busca', compact('termos'));
    }
}
