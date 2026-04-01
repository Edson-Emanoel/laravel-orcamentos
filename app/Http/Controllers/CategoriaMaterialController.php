<?php

namespace App\Http\Controllers;

use App\Models\CategoriaMaterial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class CategoriaMaterialController extends Controller
{
    public function index(Request $request): JsonResponse|View
    {
        $categorias = CategoriaMaterial::query()->latest()->get();

        if ($request->expectsJson()) {
            return response()->json($categorias);
        }

        return view('categorias-materiais.index', compact('categorias'));
    }

    public function create(): View
    {
        return view('categorias-materiais.create');
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $categoria = CategoriaMaterial::create($this->validatePayload($request));

        if ($request->expectsJson()) {
            return response()->json($categoria, Response::HTTP_CREATED);
        }

        return redirect()->route('categorias-materiais.web.index')->with('status', 'Categoria de material cadastrada com sucesso.');
    }

    public function show(Request $request, CategoriaMaterial $categoriaMaterial): JsonResponse|View
    {
        if ($request->expectsJson()) {
            return response()->json($categoriaMaterial);
        }

        return view('categorias-materiais.show', compact('categoriaMaterial'));
    }

    public function edit(CategoriaMaterial $categoriaMaterial): View
    {
        return view('categorias-materiais.edit', compact('categoriaMaterial'));
    }

    public function update(Request $request, CategoriaMaterial $categoriaMaterial): JsonResponse|RedirectResponse
    {
        $categoriaMaterial->update($this->validatePayload($request, $request->expectsJson()));

        if ($request->expectsJson()) {
            return response()->json($categoriaMaterial->fresh());
        }

        return redirect()->route('categorias-materiais.web.index')->with('status', 'Categoria de material atualizada com sucesso.');
    }

    public function destroy(Request $request, CategoriaMaterial $categoriaMaterial): Response|RedirectResponse
    {
        $categoriaMaterial->delete();

        if ($request->expectsJson()) {
            return response()->noContent();
        }

        return redirect()->route('categorias-materiais.web.index')->with('status', 'Categoria de material removida com sucesso.');
    }

    private function validatePayload(Request $request, bool $partial = false): array
    {
        $requiredRule = $partial ? ['sometimes', 'required'] : ['required'];

        return $request->validate([
            'nome' => [...$requiredRule, 'string', 'max:255'],
            'descricao' => ['nullable', 'string'],
        ]);
    }
}
