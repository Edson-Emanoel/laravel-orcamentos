<?php

namespace App\Http\Controllers;

use App\Models\Obra;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ObraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(
            Obra::query()
                ->with('cliente')
                ->latest()
                ->get()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $obra = Obra::create($this->validatePayload($request))->load('cliente');

        return response()->json($obra, Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Obra $obra): JsonResponse
    {
        return response()->json($obra->load('cliente'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Obra $obra): JsonResponse
    {
        $obra->update($this->validatePayload($request, true));

        return response()->json($obra->fresh()->load('cliente'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Obra $obra): Response
    {
        $obra->delete();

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
            'cliente_id' => [...$requiredRule, 'integer', 'exists:clientes,id'],
            'nome' => [...$requiredRule, 'string', 'max:255'],
            'descricao' => ['nullable', 'string'],
            'endereco' => ['nullable', 'string', 'max:255'],
            'data_inicio' => ['nullable', 'date'],
            'data_fim' => ['nullable', 'date'],
            'status' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
