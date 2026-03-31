<?php

namespace App\Http\Controllers;

use App\Models\CategoriaServico;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CategoriaServicoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(
            CategoriaServico::query()
                ->latest()
                ->get()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $categoria = CategoriaServico::create($this->validatePayload($request));

        return response()->json($categoria, Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(CategoriaServico $categoriaServico): JsonResponse
    {
        return response()->json($categoriaServico);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CategoriaServico $categoriaServico): JsonResponse
    {
        $categoriaServico->update($this->validatePayload($request, true));

        return response()->json($categoriaServico->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CategoriaServico $categoriaServico): Response
    {
        $categoriaServico->delete();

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
            'descricao' => ['nullable', 'string'],
        ]);
    }
}
