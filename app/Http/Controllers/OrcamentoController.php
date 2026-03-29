<?php

namespace App\Http\Controllers;

use App\Models\Material;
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
            ->with(['servico', 'material'])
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

        $orcamento = Orcamento::create($dados)->load(['servico', 'material']);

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
        $orcamento->load(['servico', 'material']);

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
        $orcamento->load(['servico', 'material']);

        return view('orcamentos.edit', [
            'orcamento' => $orcamento,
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
        $orcamento = $orcamento->fresh()->load(['servico', 'material']);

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
            'servico_id' => [...$requiredRule, 'integer', 'exists:servicos,id'],
            'material_id' => [...$requiredRule, 'integer', 'exists:materiais,id'],
        ]);
    }

    /**
     * Get active materials for selection fields.
     */
    private function materiaisDisponiveis()
    {
        return Material::query()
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
            ->where('ativo', true)
            ->orderBy('nome')
            ->get();
    }
}
