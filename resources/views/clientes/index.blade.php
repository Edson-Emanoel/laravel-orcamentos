@extends('layouts.app')

@section('title', 'Clientes')

@section('content')
    <section class="card hero-card mb-4">
        <div class="card-body p-4 p-lg-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge rounded-pill text-bg-light text-primary mb-3">Clientes</span>
                    <h1 class="display-6 fw-semibold mb-3">Veja rapidamente todos os clientes cadastrados.</h1>
                    <p class="mb-0 text-white-50">Centralize seus contatos para usar em obras, orcamentos e entradas financeiras.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('clientes.web.create') }}" class="btn btn-light btn-lg px-4">Novo cliente</a>
                </div>
            </div>
        </div>
    </section>

    <section class="card content-card">
        <div class="card-body p-0">
            @if ($clientes->isEmpty())
                <div class="p-5 text-center">
                    <h2 class="h5 mb-2">Nenhum cliente cadastrado</h2>
                    <a href="{{ route('clientes.web.create') }}" class="btn btn-primary mt-3">Cadastrar cliente</a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Nome</th>
                                <th>Telefone</th>
                                <th>Descricao</th>
                                <th class="text-end pe-4">Acoes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($clientes as $cliente)
                                <tr>
                                    <td class="ps-4 fw-semibold">{{ $cliente->nome }}</td>
                                    <td>{{ $cliente->telefone ?: 'Nao informado' }}</td>
                                    <td>{{ $cliente->descricao ?: 'Sem descricao' }}</td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group">
                                            <a href="{{ route('clientes.web.show', $cliente) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                                            <a href="{{ route('clientes.web.edit', $cliente) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                                            <form action="{{ route('clientes.web.destroy', $cliente) }}" method="POST" onsubmit="return confirm('Deseja remover este cliente?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Excluir</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>
@endsection
