@extends('layouts.app')

@section('title', 'Orcamentos')

@section('content')
    <section class="card hero-card mb-4">
        <div class="card-body p-4 p-lg-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge rounded-pill text-bg-light text-primary mb-3">Cadastro de Orcamentos</span>
                    <h1 class="display-6 fw-semibold mb-3">Centralize clientes, obras e itens principais de cada orcamento.</h1>
                    <p class="mb-0 text-white-50">
                        Cadastre o contexto do orcamento e mantenha uma visao rapida do cliente, da obra e dos itens vinculados.
                    </p>
                </div>

                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('orcamentos.web.create') }}" class="btn btn-light btn-lg px-4">Novo orcamento</a>
                </div>
            </div>
        </div>
    </section>

    <section class="card content-card">
        <div class="card-body p-0">
            <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom">
                <div>
                    <h2 class="h5 mb-1">Lista de orcamentos</h2>
                    <p class="text-body-secondary mb-0">{{ $orcamentos->count() }} item(ns) cadastrado(s)</p>
                </div>
            </div>

            @if ($orcamentos->isEmpty())
                <div class="p-5 text-center">
                    <h3 class="h5 mb-2">Nenhum orcamento cadastrado</h3>
                    <p class="text-body-secondary mb-4">Crie o primeiro orcamento para iniciar sua base comercial.</p>
                    <a href="{{ route('orcamentos.web.create') }}" class="btn btn-primary">Cadastrar orcamento</a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Cliente</th>
                                <th>Obra</th>
                                <th>Servico</th>
                                <th>Material</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Acoes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orcamentos as $orcamento)
                                <tr>
                                    <td class="ps-4 fw-semibold">{{ $orcamento->cliente?->nome ?? 'Nao informado' }}</td>
                                    <td>{{ $orcamento->obra?->nome ?? 'Sem obra' }}</td>
                                    <td>{{ $orcamento->servico?->nome ?? 'Nao informado' }}</td>
                                    <td>{{ $orcamento->material?->nome ?? 'Nao informado' }}</td>
                                    <td>{{ $orcamento->status }}</td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group">
                                            <a href="{{ route('orcamentos.web.show', $orcamento) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                                            <a href="{{ route('orcamentos.web.edit', $orcamento) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                                            <form action="{{ route('orcamentos.web.destroy', $orcamento) }}" method="POST" onsubmit="return confirm('Deseja remover este orcamento?');">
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
