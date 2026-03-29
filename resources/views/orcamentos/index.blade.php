@extends('layouts.app')

@section('title', 'Orçamentos')

@section('content')
    <section class="card hero-card mb-4">
        <div class="card-body p-4 p-lg-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge rounded-pill text-bg-light text-primary mb-3">Cadastro de Orçamentos</span>
                    <h1 class="display-6 fw-semibold mb-3">Monte combinações de serviços e materiais para sua base de orçamentos.</h1>
                    <p class="mb-0 text-white-50">
                        Relacione itens ativos e mantenha uma visão rápida das composições cadastradas no sistema.
                    </p>
                </div>

                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('orcamentos.web.create') }}" class="btn btn-light btn-lg px-4">Novo orçamento</a>
                </div>
            </div>
        </div>
    </section>

    <section class="card content-card">
        <div class="card-body p-0">
            <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom">
                <div>
                    <h2 class="h5 mb-1">Lista de orçamentos</h2>
                    <p class="text-body-secondary mb-0">{{ $orcamentos->count() }} item(ns) cadastrado(s)</p>
                </div>
            </div>

            @if ($orcamentos->isEmpty())
                <div class="p-5 text-center">
                    <h3 class="h5 mb-2">Nenhum orçamento cadastrado</h3>
                    <p class="text-body-secondary mb-4">Crie o primeiro vínculo entre serviço e material para iniciar sua base.</p>
                    <a href="{{ route('orcamentos.web.create') }}" class="btn btn-primary">Cadastrar orçamento</a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Serviço</th>
                                <th>Material</th>
                                <th>Categoria do serviço</th>
                                <th>Categoria do material</th>
                                <th class="text-end pe-4">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orcamentos as $orcamento)
                                <tr>
                                    <td class="ps-4 fw-semibold">{{ $orcamento->servico?->nome }}</td>
                                    <td>{{ $orcamento->material?->nome }}</td>
                                    <td>{{ $orcamento->servico?->categoria }}</td>
                                    <td>{{ $orcamento->material?->categoria }}</td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group">
                                            <a href="{{ route('orcamentos.web.show', $orcamento) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                                            <a href="{{ route('orcamentos.web.edit', $orcamento) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                                            <form action="{{ route('orcamentos.web.destroy', $orcamento) }}" method="POST" onsubmit="return confirm('Deseja remover este orçamento?');">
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
