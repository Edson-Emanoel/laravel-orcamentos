<?php

namespace App\Http\Controllers;

use App\Models\CategoriaFinanceira;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CategoriaFinanceiraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(
            CategoriaFinanceira::query()
                ->latest()
                ->get()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $categoria = CategoriaFinanceira::create($this->validatePayload($request));

        return response()->json($categoria, Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(CategoriaFinanceira $categoriaFinanceira): JsonResponse
    {
        return response()->json($categoriaFinanceira);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CategoriaFinanceira $categoriaFinanceira): JsonResponse
    {
        $categoriaFinanceira->update($this->validatePayload($request, true));

        return response()->json($categoriaFinanceira->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CategoriaFinanceira $categoriaFinanceira): Response
    {
        $categoriaFinanceira->delete();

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
