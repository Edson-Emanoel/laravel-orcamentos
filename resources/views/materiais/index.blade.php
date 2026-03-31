@extends('layouts.app')

@section('title', 'Materiais')

@section('content')
    <section class="card hero-card mb-4">
        <div class="card-body p-4 p-lg-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge rounded-pill text-bg-light text-primary mb-3">Cadastro de Materiais</span>
                    <h1 class="display-6 fw-semibold mb-3">Organize insumos com uma visao clara e pronta para orcamentos.</h1>
                    <p class="mb-0 text-white-50">
                        Consulte, cadastre e edite materiais em uma interface simples para apoiar seu fluxo de precificacao.
                    </p>
                </div>

                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('materiais.web.create') }}" class="btn btn-light btn-lg px-4">Novo material</a>
                </div>
            </div>
        </div>
    </section>

    <section class="card content-card">
        <div class="card-body p-0">
            <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom">
                <div>
                    <h2 class="h5 mb-1">Lista de materiais</h2>
                    <p class="text-body-secondary mb-0">{{ $materiais->count() }} item(ns) cadastrado(s)</p>
                </div>
            </div>

            @if ($materiais->isEmpty())
                <div class="p-5 text-center">
                    <h3 class="h5 mb-2">Nenhum material cadastrado</h3>
                    <p class="text-body-secondary mb-4">Comece criando o primeiro item para abastecer seus orcamentos.</p>
                    <a href="{{ route('materiais.web.create') }}" class="btn btn-primary">Cadastrar material</a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Nome</th>
                                <th>Categoria</th>
                                <th>Unidade</th>
                                <th>Quantidade</th>
                                <th>Preco</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Acoes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($materiais as $material)
                                <tr>
                                    <td class="ps-4 fw-semibold">{{ $material->nome }}</td>
                                    <td>{{ $material->categoriaMaterial?->nome ?? 'Sem categoria' }}</td>
                                    <td>{{ $material->unidade_medida }}</td>
                                    <td>{{ number_format((float) $material->quantidade, 2, ',', '.') }}</td>
                                    <td>
                                        {{ $material->preco_referencia !== null ? 'R$ '.number_format((float) $material->preco_referencia, 2, ',', '.') : 'Nao informado' }}
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill {{ $material->ativo ? 'text-bg-success' : 'text-bg-secondary' }}">
                                            {{ $material->ativo ? 'Ativo' : 'Inativo' }}
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group">
                                            <a href="{{ route('materiais.web.show', $material) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                                            <a href="{{ route('materiais.web.edit', $material) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                                            <form action="{{ route('materiais.web.destroy', $material) }}" method="POST" onsubmit="return confirm('Deseja remover este material?');">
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
