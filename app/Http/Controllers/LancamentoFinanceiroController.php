<?php

namespace App\Http\Controllers;

use App\Models\CategoriaFinanceira;
use App\Models\Cliente;
use App\Models\LancamentoFinanceiro;
use App\Models\Obra;
use App\Models\Orcamento;
use App\Models\Transacao;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LancamentoFinanceiroController extends Controller
{
    public function index(Request $request): JsonResponse|View
    {
        $lancamentosFinanceiros = LancamentoFinanceiro::query()
            ->with(['transacao', 'categoriaFinanceira', 'cliente', 'obra', 'orcamento'])
            ->latest()
            ->get();

        if ($request->expectsJson()) {
            return response()->json($lancamentosFinanceiros);
        }

        return view('lancamentos-financeiros.index', compact('lancamentosFinanceiros'));
    }

    public function create(): View
    {
        return view('lancamentos-financeiros.create', $this->formData());
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $dados = $this->validatePayload($request);
        $this->validateBusinessRules($dados);

        $lancamento = LancamentoFinanceiro::create($dados)
            ->load(['transacao', 'categoriaFinanceira', 'cliente', 'obra', 'orcamento']);

        if ($request->expectsJson()) {
            return response()->json($lancamento, Response::HTTP_CREATED);
        }

        return redirect()->route('lancamentos-financeiros.web.index')->with('status', 'Lancamento financeiro cadastrado com sucesso.');
    }

    public function show(Request $request, LancamentoFinanceiro $lancamentoFinanceiro): JsonResponse|View
    {
        $lancamentoFinanceiro->load(['transacao', 'categoriaFinanceira', 'cliente', 'obra', 'orcamento']);

        if ($request->expectsJson()) {
            return response()->json($lancamentoFinanceiro);
        }

        return view('lancamentos-financeiros.show', compact('lancamentoFinanceiro'));
    }

    public function edit(LancamentoFinanceiro $lancamentoFinanceiro): View
    {
        return view('lancamentos-financeiros.edit', array_merge(
            ['lancamentoFinanceiro' => $lancamentoFinanceiro],
            $this->formData()
        ));
    }

    public function update(Request $request, LancamentoFinanceiro $lancamentoFinanceiro): JsonResponse|RedirectResponse
    {
        $dados = $this->validatePayload($request, $request->expectsJson());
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
        $lancamentoFinanceiro = $lancamentoFinanceiro->fresh()->load(['transacao', 'categoriaFinanceira', 'cliente', 'obra', 'orcamento']);

        if ($request->expectsJson()) {
            return response()->json($lancamentoFinanceiro);
        }

        return redirect()->route('lancamentos-financeiros.web.index')->with('status', 'Lancamento financeiro atualizado com sucesso.');
    }

    public function destroy(Request $request, LancamentoFinanceiro $lancamentoFinanceiro): Response|RedirectResponse
    {
        $lancamentoFinanceiro->delete();

        if ($request->expectsJson()) {
            return response()->noContent();
        }

        return redirect()->route('lancamentos-financeiros.web.index')->with('status', 'Lancamento financeiro removido com sucesso.');
    }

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

    private function validateBusinessRules(array $dados): void
    {
        if (($dados['tipo'] ?? null) === 'entrada' && empty($dados['cliente_id'])) {
            throw ValidationException::withMessages([
                'cliente_id' => 'Entradas financeiras exigem um cliente vinculado.',
            ]);
        }
    }

    private function formData(): array
    {
        return [
            'transacoes' => Transacao::query()->orderBy('nome')->get(),
            'categorias' => CategoriaFinanceira::query()->orderBy('nome')->get(),
            'clientes' => Cliente::query()->orderBy('nome')->get(),
            'obras' => Obra::query()->with('cliente')->orderBy('nome')->get(),
            'orcamentos' => Orcamento::query()->with('cliente')->orderByDesc('id')->get(),
        ];
    }
}
