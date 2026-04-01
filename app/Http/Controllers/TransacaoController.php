<?php

namespace App\Http\Controllers;

use App\Models\CategoriaFinanceira;
use App\Models\Transacao;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TransacaoController extends Controller
{
    public function index(Request $request): JsonResponse|View
    {
        $baseQuery = Transacao::query()
            ->with(['categoriaFinanceira', 'user'])
            ->where('user_id', auth()->id());

        $transacoes = (clone $baseQuery)
            ->latest()
            ->get();

        $totalEntradas = (clone $baseQuery)
            ->where('tipo', 'entrada')
            ->sum('valor');

        $totalSaidas = (clone $baseQuery)
            ->where('tipo', 'saida')
            ->sum('valor');

        $saldo = $totalEntradas - $totalSaidas;

        if ($request->expectsJson()) {
            return response()->json([
                'resumo' => [
                    'entradas' => (float) $totalEntradas,
                    'saidas' => (float) $totalSaidas,
                    'saldo' => (float) $saldo,
                ],
                'data' => $transacoes,
            ]);
        }

        return view('transacoes.index', compact('transacoes', 'totalEntradas', 'totalSaidas', 'saldo'));
    }

    public function create(): View
    {
        return view('transacoes.create', [
            'categorias' => CategoriaFinanceira::query()->orderBy('nome')->get(),
        ]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $dados = $this->validatePayload($request);
        $dados['user_id'] = auth()->id();

        $transacao = Transacao::create($dados)->load(['categoriaFinanceira', 'user']);

        if ($request->expectsJson()) {
            return response()->json($transacao, Response::HTTP_CREATED);
        }

        return redirect()->route('transacoes.web.index')->with('status', 'Transacao cadastrada com sucesso.');
    }

    public function show(Request $request, Transacao $transacao): JsonResponse|View
    {
        $this->authorizeOwnership($transacao);
        $transacao->load(['categoriaFinanceira', 'user']);

        if ($request->expectsJson()) {
            return response()->json($transacao);
        }

        return view('transacoes.show', compact('transacao'));
    }

    public function edit(Transacao $transacao): View
    {
        $this->authorizeOwnership($transacao);

        return view('transacoes.edit', [
            'transacao' => $transacao,
            'categorias' => CategoriaFinanceira::query()->orderBy('nome')->get(),
        ]);
    }

    public function update(Request $request, Transacao $transacao): JsonResponse|RedirectResponse
    {
        $this->authorizeOwnership($transacao);

        $dados = $this->validatePayload($request, $request->expectsJson());
        $dados['user_id'] = auth()->id();

        $transacao->update($dados);
        $transacao = $transacao->fresh()->load(['categoriaFinanceira', 'user']);

        if ($request->expectsJson()) {
            return response()->json($transacao);
        }

        return redirect()->route('transacoes.web.index')->with('status', 'Transacao atualizada com sucesso.');
    }

    public function destroy(Request $request, Transacao $transacao): Response|RedirectResponse
    {
        $this->authorizeOwnership($transacao);
        $transacao->delete();

        if ($request->expectsJson()) {
            return response()->noContent();
        }

        return redirect()->route('transacoes.web.index')->with('status', 'Transacao removida com sucesso.');
    }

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
        ]);
    }

    private function authorizeOwnership(Transacao $transacao): void
    {
        abort_unless($transacao->user_id === auth()->id(), Response::HTTP_FORBIDDEN);
    }
}
