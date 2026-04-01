<?php

namespace App\Http\Controllers;

use App\Models\CategoriaFinanceira;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class CategoriaFinanceiraController extends Controller
{
    public function index(Request $request): JsonResponse|View
    {
        $categorias = CategoriaFinanceira::query()->latest()->get();

        if ($request->expectsJson()) {
            return response()->json($categorias);
        }

        return view('categorias-financeiras.index', compact('categorias'));
    }

    public function create(): View
    {
        return view('categorias-financeiras.create');
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $categoria = CategoriaFinanceira::create($this->validatePayload($request));

        if ($request->expectsJson()) {
            return response()->json($categoria, Response::HTTP_CREATED);
        }

        return redirect()->route('categorias-financeiras.web.index')->with('status', 'Categoria financeira cadastrada com sucesso.');
    }

    public function show(Request $request, CategoriaFinanceira $categoriaFinanceira): JsonResponse|View
    {
        if ($request->expectsJson()) {
            return response()->json($categoriaFinanceira);
        }

        return view('categorias-financeiras.show', compact('categoriaFinanceira'));
    }

    public function edit(CategoriaFinanceira $categoriaFinanceira): View
    {
        return view('categorias-financeiras.edit', compact('categoriaFinanceira'));
    }

    public function update(Request $request, CategoriaFinanceira $categoriaFinanceira): JsonResponse|RedirectResponse
    {
        $categoriaFinanceira->update($this->validatePayload($request, $request->expectsJson()));

        if ($request->expectsJson()) {
            return response()->json($categoriaFinanceira->fresh());
        }

        return redirect()->route('categorias-financeiras.web.index')->with('status', 'Categoria financeira atualizada com sucesso.');
    }

    public function destroy(Request $request, CategoriaFinanceira $categoriaFinanceira): Response|RedirectResponse
    {
        $categoriaFinanceira->delete();

        if ($request->expectsJson()) {
            return response()->noContent();
        }

        return redirect()->route('categorias-financeiras.web.index')->with('status', 'Categoria financeira removida com sucesso.');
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
