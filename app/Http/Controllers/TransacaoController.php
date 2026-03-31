<?php

namespace App\Http\Controllers;

use App\Models\Transacao;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class TransacaoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(
            Transacao::query()
                ->with(['categoriaFinanceira', 'cliente', 'obra'])
                ->latest()
                ->get()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $transacao = Transacao::create($this->validatePayload($request))
            ->load(['categoriaFinanceira', 'cliente', 'obra']);

        return response()->json($transacao, Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Transacao $transacao): JsonResponse
    {
        return response()->json($transacao->load(['categoriaFinanceira', 'cliente', 'obra']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transacao $transacao): JsonResponse
    {
        $transacao->update($this->validatePayload($request, true));

        return response()->json(
            $transacao->fresh()->load(['categoriaFinanceira', 'cliente', 'obra'])
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transacao $transacao): Response
    {
        $transacao->delete();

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
            'nome' => [...$requiredRule, 'string', 'max:255'],
            'tipo' => [...$requiredRule, Rule::in(['entrada', 'saida'])],
            'valor' => [...$requiredRule, 'numeric', 'min:0'],
            'data_transacao' => [...$requiredRule, 'date'],
            'descricao' => ['nullable', 'string'],
            'categoria_financeira_id' => ['nullable', 'integer', 'exists:categorias_financeiras,id'],
            'cliente_id' => ['nullable', 'integer', 'exists:clientes,id'],
            'obra_id' => ['nullable', 'integer', 'exists:obras,id'],
        ]);
    }
}
