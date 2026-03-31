<?php

namespace App\Http\Controllers;

use App\Models\CategoriaMaterial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CategoriaMaterialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(
            CategoriaMaterial::query()
                ->latest()
                ->get()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $categoria = CategoriaMaterial::create($this->validatePayload($request));

        return response()->json($categoria, Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(CategoriaMaterial $categoriaMaterial): JsonResponse
    {
        return response()->json($categoriaMaterial);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CategoriaMaterial $categoriaMaterial): JsonResponse
    {
        $categoriaMaterial->update($this->validatePayload($request, true));

        return response()->json($categoriaMaterial->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CategoriaMaterial $categoriaMaterial): Response
    {
        $categoriaMaterial->delete();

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
