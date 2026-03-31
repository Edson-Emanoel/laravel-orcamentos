<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Material;
use App\Models\Obra;
use App\Models\Orcamento;
use App\Models\Servico;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class OrcamentoController extends Controller
{
    /**
     * Display a listing of the budgets.
     */
    public function index(Request $request): JsonResponse|View
    {
        $orcamentos = Orcamento::query()
            ->with(['cliente', 'obra.cliente', 'servico.categoriaServico', 'material.categoriaMaterial'])
            ->latest()
            ->get();

        if ($request->expectsJson()) {
            return response()->json($orcamentos);
        }

        return view('orcamentos.index', compact('orcamentos'));
    }

    /**
     * Show the form for creating a new budget.
     */
    public function create(): View
    {
        return view('orcamentos.create', [
            'clientes' => $this->clientesDisponiveis(),
            'obras' => $this->obrasDisponiveis(),
            'materiais' => $this->materiaisDisponiveis(),
            'servicos' => $this->servicosDisponiveis(),
        ]);
    }

    /**
     * Store a newly created budget.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $dados = $this->validateOrcamento($request);

        $orcamento = Orcamento::create($dados)->load(['cliente', 'obra.cliente', 'servico.categoriaServico', 'material.categoriaMaterial']);

        if ($request->expectsJson()) {
            return response()->json($orcamento, Response::HTTP_CREATED);
        }

        return redirect()
            ->route('orcamentos.web.index')
            ->with('status', 'Orcamento cadastrado com sucesso.');
    }

    /**
     * Display the specified budget.
     */
    public function show(Request $request, Orcamento $orcamento): JsonResponse|View
    {
        $orcamento->load(['cliente', 'obra.cliente', 'servico.categoriaServico', 'material.categoriaMaterial']);

        if ($request->expectsJson()) {
            return response()->json($orcamento);
        }

        return view('orcamentos.show', compact('orcamento'));
    }

    /**
     * Show the form for editing the specified budget.
     */
    public function edit(Orcamento $orcamento): View
    {
        $orcamento->load(['cliente', 'obra.cliente', 'servico.categoriaServico', 'material.categoriaMaterial']);

        return view('orcamentos.edit', [
            'orcamento' => $orcamento,
            'clientes' => $this->clientesDisponiveis(),
            'obras' => $this->obrasDisponiveis(),
            'materiais' => $this->materiaisDisponiveis(),
            'servicos' => $this->servicosDisponiveis(),
        ]);
    }

    /**
     * Update the specified budget.
     */
    public function update(Request $request, Orcamento $orcamento): JsonResponse|RedirectResponse
    {
        $dados = $this->validateOrcamento($request, $request->expectsJson());

        $orcamento->update($dados);
        $orcamento = $orcamento->fresh()->load(['cliente', 'obra.cliente', 'servico.categoriaServico', 'material.categoriaMaterial']);

        if ($request->expectsJson()) {
            return response()->json($orcamento);
        }

        return redirect()
            ->route('orcamentos.web.index')
            ->with('status', 'Orcamento atualizado com sucesso.');
    }

    /**
     * Remove the specified budget.
     */
    public function destroy(Request $request, Orcamento $orcamento): Response|RedirectResponse
    {
        $orcamento->delete();

        if ($request->expectsJson()) {
            return response()->noContent();
        }

        return redirect()
            ->route('orcamentos.web.index')
            ->with('status', 'Orcamento removido com sucesso.');
    }

    /**
     * Validate budget payloads for web and API flows.
     *
     * @return array<string, mixed>
     */
    private function validateOrcamento(Request $request, bool $partial = false): array
    {
        $requiredRule = $partial ? ['sometimes', 'required'] : ['required'];

        return $request->validate([
            'cliente_id' => [...$requiredRule, 'integer', 'exists:clientes,id'],
            'obra_id' => ['nullable', 'integer', 'exists:obras,id'],
            'servico_id' => ['nullable', 'integer', 'exists:servicos,id'],
            'material_id' => ['nullable', 'integer', 'exists:materiais,id'],
            'descricao' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'max:255'],
        ]);
    }

    /**
     * Get clients for selection fields.
     */
    private function clientesDisponiveis()
    {
        return Cliente::query()
            ->orderBy('nome')
            ->get();
    }

    /**
     * Get worksites for selection fields.
     */
    private function obrasDisponiveis()
    {
        return Obra::query()
            ->with('cliente')
            ->orderBy('nome')
            ->get();
    }

    /**
     * Get active materials for selection fields.
     */
    private function materiaisDisponiveis()
    {
        return Material::query()
            ->with('categoriaMaterial')
            ->where('ativo', true)
            ->orderBy('nome')
            ->get();
    }

    /**
     * Get active services for selection fields.
     */
    private function servicosDisponiveis()
    {
        return Servico::query()
            ->with('categoriaServico')
            ->where('ativo', true)
            ->orderBy('nome')
            ->get();
    }
}
