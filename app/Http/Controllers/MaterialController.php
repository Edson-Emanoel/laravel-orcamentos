<?php

namespace App\Http\Controllers;

use App\Models\CategoriaMaterial;
use App\Models\Material;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class MaterialController extends Controller
{
    /**
     * Display a listing of the materials.
     */
    public function index(Request $request): JsonResponse|View
    {
        $materiais = Material::query()
            ->with('categoriaMaterial')
            ->latest()
            ->get();

        if ($request->expectsJson()) {
            return response()->json($materiais);
        }

        return view('materiais.index', compact('materiais'));
    }

    /**
     * Show the form for creating a new material.
     */
    public function create(): View
    {
        return view('materiais.create', [
            'categorias' => $this->categoriasDisponiveis(),
        ]);
    }

    /**
     * Store a newly created material.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $dados = $this->validateMaterial($request);

        $dados['ativo'] = $request->expectsJson()
            ? ($dados['ativo'] ?? true)
            : $request->boolean('ativo');

        $material = Material::create($dados)->load('categoriaMaterial');

        if ($request->expectsJson()) {
            return response()->json($material, Response::HTTP_CREATED);
        }

        return redirect()
            ->route('materiais.web.index')
            ->with('status', 'Material cadastrado com sucesso.');
    }

    /**
     * Display the specified material.
     */
    public function show(Request $request, Material $material): JsonResponse|View
    {
        $material->load('categoriaMaterial');

        if ($request->expectsJson()) {
            return response()->json($material);
        }

        return view('materiais.show', compact('material'));
    }

    /**
     * Show the form for editing the specified material.
     */
    public function edit(Material $material): View
    {
        return view('materiais.edit', [
            'material' => $material,
            'categorias' => $this->categoriasDisponiveis(),
        ]);
    }

    /**
     * Update the specified material.
     */
    public function update(Request $request, Material $material): JsonResponse|RedirectResponse
    {
        $dados = $this->validateMaterial($request, $request->expectsJson());

        if ($request->expectsJson()) {
            if (array_key_exists('ativo', $dados)) {
                $dados['ativo'] = (bool) $dados['ativo'];
            }
        } else {
            $dados['ativo'] = $request->boolean('ativo');
        }

        $material->update($dados);
        $material = $material->fresh()->load('categoriaMaterial');

        if ($request->expectsJson()) {
            return response()->json($material);
        }

        return redirect()
            ->route('materiais.web.index')
            ->with('status', 'Material atualizado com sucesso.');
    }

    /**
     * Remove the specified material.
     */
    public function destroy(Request $request, Material $material): Response|RedirectResponse
    {
        $material->delete();

        if ($request->expectsJson()) {
            return response()->noContent();
        }

        return redirect()
            ->route('materiais.web.index')
            ->with('status', 'Material removido com sucesso.');
    }

    /**
     * Validate material payloads for web and API flows.
     *
     * @return array<string, mixed>
     */
    private function validateMaterial(Request $request, bool $partial = false): array
    {
        $requiredRule = $partial ? ['sometimes', 'required'] : ['required'];

        return $request->validate([
            'nome' => [...$requiredRule, 'string', 'max:255'],
            'categoria_material_id' => [...$requiredRule, 'integer', 'exists:categorias_materiais,id'],
            'unidade_medida' => [...$requiredRule, 'string', 'max:255'],
            'quantidade' => [...$requiredRule, 'numeric', 'min:0'],
            'preco_referencia' => ['nullable', 'numeric', 'min:0'],
            'ativo' => ['sometimes', 'boolean'],
        ]);
    }

    /**
     * Get the available material categories.
     */
    private function categoriasDisponiveis()
    {
        return CategoriaMaterial::query()
            ->orderBy('nome')
            ->get();
    }
}
