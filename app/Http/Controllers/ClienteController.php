<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ClienteController extends Controller
{
    public function index(Request $request): JsonResponse|View
    {
        $clientes = Cliente::query()->latest()->get();

        if ($request->expectsJson()) {
            return response()->json($clientes);
        }

        return view('clientes.index', compact('clientes'));
    }

    public function create(): View
    {
        return view('clientes.create');
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $cliente = Cliente::create($this->validatePayload($request));

        if ($request->expectsJson()) {
            return response()->json($cliente, Response::HTTP_CREATED);
        }

        return redirect()->route('clientes.web.index')->with('status', 'Cliente cadastrado com sucesso.');
    }

    public function show(Request $request, Cliente $cliente): JsonResponse|View
    {
        if ($request->expectsJson()) {
            return response()->json($cliente);
        }

        return view('clientes.show', compact('cliente'));
    }

    public function edit(Cliente $cliente): View
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente): JsonResponse|RedirectResponse
    {
        $cliente->update($this->validatePayload($request, $request->expectsJson()));

        if ($request->expectsJson()) {
            return response()->json($cliente->fresh());
        }

        return redirect()->route('clientes.web.index')->with('status', 'Cliente atualizado com sucesso.');
    }

    public function destroy(Request $request, Cliente $cliente): Response|RedirectResponse
    {
        $cliente->delete();

        if ($request->expectsJson()) {
            return response()->noContent();
        }

        return redirect()->route('clientes.web.index')->with('status', 'Cliente removido com sucesso.');
    }

    private function validatePayload(Request $request, bool $partial = false): array
    {
        $requiredRule = $partial ? ['sometimes', 'required'] : ['required'];

        return $request->validate([
            'nome' => [...$requiredRule, 'string', 'max:255'],
            'telefone' => ['nullable', 'string', 'max:255'],
            'descricao' => ['nullable', 'string'],
        ]);
    }
}
