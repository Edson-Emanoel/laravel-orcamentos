<?php

namespace App\Http\Controllers;

use App\Models\CategoriaServico;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class CategoriaServicoController extends Controller
{
    public function index(Request $request): JsonResponse|View
    {
        $categorias = CategoriaServico::query()->latest()->get();

        if ($request->expectsJson()) {
            return response()->json($categorias);
        }

        return view('categorias-servicos.index', compact('categorias'));
    }

    public function create(): View
    {
        return view('categorias-servicos.create');
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $categoria = CategoriaServico::create($this->validatePayload($request));

        if ($request->expectsJson()) {
            return response()->json($categoria, Response::HTTP_CREATED);
        }

        return redirect()->route('categorias-servicos.web.index')->with('status', 'Categoria de servico cadastrada com sucesso.');
    }

    public function show(Request $request, CategoriaServico $categoriaServico): JsonResponse|View
    {
        if ($request->expectsJson()) {
            return response()->json($categoriaServico);
        }

        return view('categorias-servicos.show', compact('categoriaServico'));
    }

    public function edit(CategoriaServico $categoriaServico): View
    {
        return view('categorias-servicos.edit', compact('categoriaServico'));
    }

    public function update(Request $request, CategoriaServico $categoriaServico): JsonResponse|RedirectResponse
    {
        $categoriaServico->update($this->validatePayload($request, $request->expectsJson()));

        if ($request->expectsJson()) {
            return response()->json($categoriaServico->fresh());
        }

        return redirect()->route('categorias-servicos.web.index')->with('status', 'Categoria de servico atualizada com sucesso.');
    }

    public function destroy(Request $request, CategoriaServico $categoriaServico): Response|RedirectResponse
    {
        $categoriaServico->delete();

        if ($request->expectsJson()) {
            return response()->noContent();
        }

        return redirect()->route('categorias-servicos.web.index')->with('status', 'Categoria de servico removida com sucesso.');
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
