<?php

namespace App\Http\Controllers;

use App\Models\LancamentoFinanceiro;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LancamentoFinanceiroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(
            LancamentoFinanceiro::query()
                ->with(['transacao', 'categoriaFinanceira', 'cliente', 'obra', 'orcamento'])
                ->latest()
                ->get()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $dados = $this->validatePayload($request);
        $this->validateBusinessRules($dados);

        $lancamento = LancamentoFinanceiro::create($dados)
            ->load(['transacao', 'categoriaFinanceira', 'cliente', 'obra', 'orcamento']);

        return response()->json($lancamento, Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(LancamentoFinanceiro $lancamentoFinanceiro): JsonResponse
    {
        return response()->json(
            $lancamentoFinanceiro->load(['transacao', 'categoriaFinanceira', 'cliente', 'obra', 'orcamento'])
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LancamentoFinanceiro $lancamentoFinanceiro): JsonResponse
    {
        $dados = $this->validatePayload($request, true);
        $dados = array_merge($lancamentoFinanceiro->only([
            'transacao_id',
            'tipo',
            'descricao',
            'valor',
            'data_lancamento',
            'categoria_financeira_id',
            'cliente_id',
            'obra_id',
            'orcamento_id',
        ]), $dados);

        $this->validateBusinessRules($dados);

        $lancamentoFinanceiro->update($dados);

        return response()->json(
            $lancamentoFinanceiro->fresh()->load(['transacao', 'categoriaFinanceira', 'cliente', 'obra', 'orcamento'])
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LancamentoFinanceiro $lancamentoFinanceiro): Response
    {
        $lancamentoFinanceiro->delete();

        return response()->noContent();
    }

    /**
     * Validate the request payload.
     *
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request, bool $partial = false): array
    {
        $requiredRule = $partial ? ['sometimes', 'required'] : ['required'];

        return $request->validate([
            'transacao_id' => ['nullable', 'integer', 'exists:transacoes,id'],
            'tipo' => [...$requiredRule, Rule::in(['entrada', 'saida'])],
            'descricao' => ['nullable', 'string'],
            'valor' => [...$requiredRule, 'numeric', 'min:0'],
            'data_lancamento' => [...$requiredRule, 'date'],
            'categoria_financeira_id' => ['nullable', 'integer', 'exists:categorias_financeiras,id'],
            'cliente_id' => ['nullable', 'integer', 'exists:clientes,id'],
            'obra_id' => ['nullable', 'integer', 'exists:obras,id'],
            'orcamento_id' => ['nullable', 'integer', 'exists:orcamentos,id'],
        ]);
    }

    /**
     * Validate business rules for financial entries.
     *
     * @param  array<string, mixed>  $dados
     */
    private function validateBusinessRules(array $dados): void
    {
        if (($dados['tipo'] ?? null) === 'entrada' && empty($dados['cliente_id'])) {
            throw ValidationException::withMessages([
                'cliente_id' => 'Entradas financeiras exigem um cliente vinculado.',
            ]);
        }
    }
}
