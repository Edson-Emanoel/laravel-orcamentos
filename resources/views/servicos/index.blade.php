@extends('layouts.app')

@section('title', 'Servicos')

@section('content')
    <section class="card hero-card mb-4">
        <div class="card-body p-4 p-lg-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge rounded-pill text-bg-light text-primary mb-3">Cadastro de Servicos</span>
                    <h1 class="display-6 fw-semibold mb-3">Gerencie servicos com contexto comercial e tecnico no mesmo lugar.</h1>
                    <p class="mb-0 text-white-50">
                        Centralize descricao, categoria, unidade de cobranca e valor sugerido para acelerar seus orcamentos.
                    </p>
                </div>

                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('servicos.web.create') }}" class="btn btn-light btn-lg px-4">Novo servico</a>
                </div>
            </div>
        </div>
    </section>

    <section class="card content-card">
        <div class="card-body p-0">
            <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom">
                <div>
                    <h2 class="h5 mb-1">Lista de servicos</h2>
                    <p class="text-body-secondary mb-0">{{ $servicos->count() }} item(ns) cadastrado(s)</p>
                </div>
            </div>

            @if ($servicos->isEmpty())
                <div class="p-5 text-center">
                    <h3 class="h5 mb-2">Nenhum servico cadastrado</h3>
                    <p class="text-body-secondary mb-4">Cadastre o primeiro servico para estruturar melhor seus orcamentos.</p>
                    <a href="{{ route('servicos.web.create') }}" class="btn btn-primary">Cadastrar servico</a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Nome</th>
                                <th>Categoria</th>
                                <th>Unidade</th>
                                <th>Preco</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Acoes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($servicos as $servico)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-semibold">{{ $servico->nome }}</div>
                                        @if ($servico->descricao)
                                            <small class="text-body-secondary">{{ \Illuminate\Support\Str::limit($servico->descricao, 70) }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $servico->categoriaServico?->nome ?? 'Sem categoria' }}</td>
                                    <td>{{ $servico->unidade_cobranca ?: 'Nao informado' }}</td>
                                    <td>
                                        {{ $servico->preco_sugerido !== null ? 'R$ '.number_format((float) $servico->preco_sugerido, 2, ',', '.') : 'Nao informado' }}
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill {{ $servico->ativo ? 'text-bg-success' : 'text-bg-secondary' }}">
                                            {{ $servico->ativo ? 'Ativo' : 'Inativo' }}
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group">
                                            <a href="{{ route('servicos.web.show', $servico) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                                            <a href="{{ route('servicos.web.edit', $servico) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                                            <form action="{{ route('servicos.web.destroy', $servico) }}" method="POST" onsubmit="return confirm('Deseja remover este servico?');">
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
