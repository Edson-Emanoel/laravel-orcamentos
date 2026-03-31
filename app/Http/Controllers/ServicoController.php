<?php

namespace App\Http\Controllers;

use App\Models\CategoriaServico;
use App\Models\Servico;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ServicoController extends Controller
{
    /**
     * Display a listing of the services.
     */
    public function index(Request $request): JsonResponse|View
    {
        $servicos = Servico::query()
            ->with('categoriaServico')
            ->latest()
            ->get();

        if ($request->expectsJson()) {
            return response()->json($servicos);
        }

        return view('servicos.index', compact('servicos'));
    }

    /**
     * Show the form for creating a new service.
     */
    public function create(): View
    {
        return view('servicos.create', [
            'categorias' => $this->categoriasDisponiveis(),
        ]);
    }

    /**
     * Store a newly created service.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $dados = $this->validateServico($request);

        $dados['ativo'] = $request->expectsJson()
            ? ($dados['ativo'] ?? true)
            : $request->boolean('ativo');

        $servico = Servico::create($dados)->load('categoriaServico');

        if ($request->expectsJson()) {
            return response()->json($servico, Response::HTTP_CREATED);
        }

        return redirect()
            ->route('servicos.web.index')
            ->with('status', 'Servico cadastrado com sucesso.');
    }

    /**
     * Display the specified service.
     */
    public function show(Request $request, Servico $servico): JsonResponse|View
    {
        $servico->load('categoriaServico');

        if ($request->expectsJson()) {
            return response()->json($servico);
        }

        return view('servicos.show', compact('servico'));
    }

    /**
     * Show the form for editing the specified service.
     */
    public function edit(Servico $servico): View
    {
        return view('servicos.edit', [
            'servico' => $servico,
            'categorias' => $this->categoriasDisponiveis(),
        ]);
    }

    /**
     * Update the specified service.
     */
    public function update(Request $request, Servico $servico): JsonResponse|RedirectResponse
    {
        $dados = $this->validateServico($request, $request->expectsJson());

        if ($request->expectsJson()) {
            if (array_key_exists('ativo', $dados)) {
                $dados['ativo'] = (bool) $dados['ativo'];
            }
        } else {
            $dados['ativo'] = $request->boolean('ativo');
        }

        $servico->update($dados);
        $servico = $servico->fresh()->load('categoriaServico');

        if ($request->expectsJson()) {
            return response()->json($servico);
        }

        return redirect()
            ->route('servicos.web.index')
            ->with('status', 'Servico atualizado com sucesso.');
    }

    /**
     * Remove the specified service.
     */
    public function destroy(Request $request, Servico $servico): Response|RedirectResponse
    {
        $servico->delete();

        if ($request->expectsJson()) {
            return response()->noContent();
        }

        return redirect()
            ->route('servicos.web.index')
            ->with('status', 'Servico removido com sucesso.');
    }

    /**
     * Validate service payloads for web and API flows.
     *
     * @return array<string, mixed>
     */
    private function validateServico(Request $request, bool $partial = false): array
    {
        $requiredRule = $partial ? ['sometimes', 'required'] : ['required'];

        return $request->validate([
            'nome' => [...$requiredRule, 'string', 'max:255'],
            'descricao' => ['nullable', 'string'],
            'categoria_servico_id' => [...$requiredRule, 'integer', 'exists:categorias_servicos,id'],
            'unidade_cobranca' => ['nullable', 'string', 'max:255'],
            'preco_sugerido' => ['nullable', 'numeric', 'min:0'],
            'ativo' => ['sometimes', 'boolean'],
        ]);
    }

    /**
     * Get the available service categories.
     */
    private function categoriasDisponiveis()
    {
        return CategoriaServico::query()
            ->orderBy('nome')
            ->get();
    }
}
