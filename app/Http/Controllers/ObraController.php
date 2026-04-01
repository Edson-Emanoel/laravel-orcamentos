<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Obra;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ObraController extends Controller
{
    public function index(Request $request): JsonResponse|View
    {
        $obras = Obra::query()->with('cliente')->latest()->get();

        if ($request->expectsJson()) {
            return response()->json($obras);
        }

        return view('obras.index', compact('obras'));
    }

    public function create(): View
    {
        return view('obras.create', [
            'clientes' => $this->clientesDisponiveis(),
        ]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $obra = Obra::create($this->validatePayload($request))->load('cliente');

        if ($request->expectsJson()) {
            return response()->json($obra, Response::HTTP_CREATED);
        }

        return redirect()->route('obras.web.index')->with('status', 'Obra cadastrada com sucesso.');
    }

    public function show(Request $request, Obra $obra): JsonResponse|View
    {
        $obra->load('cliente');

        if ($request->expectsJson()) {
            return response()->json($obra);
        }

        return view('obras.show', compact('obra'));
    }

    public function edit(Obra $obra): View
    {
        return view('obras.edit', [
            'obra' => $obra,
            'clientes' => $this->clientesDisponiveis(),
        ]);
    }

    public function update(Request $request, Obra $obra): JsonResponse|RedirectResponse
    {
        $obra->update($this->validatePayload($request, $request->expectsJson()));
        $obra = $obra->fresh()->load('cliente');

        if ($request->expectsJson()) {
            return response()->json($obra);
        }

        return redirect()->route('obras.web.index')->with('status', 'Obra atualizada com sucesso.');
    }

    public function destroy(Request $request, Obra $obra): Response|RedirectResponse
    {
        $obra->delete();

        if ($request->expectsJson()) {
            return response()->noContent();
        }

        return redirect()->route('obras.web.index')->with('status', 'Obra removida com sucesso.');
    }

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

    private function clientesDisponiveis()
    {
        return Cliente::query()->orderBy('nome')->get();
    }
}
