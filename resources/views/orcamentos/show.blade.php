@extends('layouts.app')

@section('title', 'Detalhes do Orcamento')

@section('content')
    <section class="card hero-card mb-4">
        <div class="card-body p-4 p-lg-5">
            <span class="badge rounded-pill text-bg-light text-primary mb-3">Detalhes</span>
            <h1 class="display-6 fw-semibold mb-2">{{ $orcamento->cliente?->nome ?? 'Orcamento' }}</h1>
            <p class="text-white-50 mb-0">Visualize rapidamente o contexto do orcamento antes de editar ou remover.</p>
        </div>
    </section>

    <section class="card content-card">
        <div class="card-body p-4 p-lg-5">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="border rounded-4 p-4 h-100">
                        <p class="text-body-secondary mb-1">Cliente</p>
                        <p class="fs-5 fw-semibold mb-1">{{ $orcamento->cliente?->nome ?? 'Nao informado' }}</p>
                        <p class="mb-0 text-body-secondary">{{ $orcamento->cliente?->telefone ?? 'Sem telefone' }}</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded-4 p-4 h-100">
                        <p class="text-body-secondary mb-1">Obra</p>
                        <p class="fs-5 fw-semibold mb-1">{{ $orcamento->obra?->nome ?? 'Sem obra vinculada' }}</p>
                        <p class="mb-0 text-body-secondary">{{ $orcamento->obra?->status ?? 'Sem status' }}</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded-4 p-4 h-100">
                        <p class="text-body-secondary mb-1">Servico</p>
                        <p class="fs-6 mb-0">
                            {{ $orcamento->servico?->nome ?? 'Nao informado' }}
                            @if ($orcamento->servico?->categoriaServico)
                                - {{ $orcamento->servico->categoriaServico->nome }}
                            @endif
                        </p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded-4 p-4 h-100">
                        <p class="text-body-secondary mb-1">Material</p>
                        <p class="fs-6 mb-0">
                            {{ $orcamento->material?->nome ?? 'Nao informado' }}
                            @if ($orcamento->material?->categoriaMaterial)
                                - {{ $orcamento->material->categoriaMaterial->nome }}
                            @endif
                        </p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded-4 p-4 h-100">
                        <p class="text-body-secondary mb-1">Status</p>
                        <p class="fs-6 mb-0">{{ $orcamento->status }}</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded-4 p-4 h-100">
                        <p class="text-body-secondary mb-1">Descricao</p>
                        <p class="fs-6 mb-0">{{ $orcamento->descricao ?: 'Nenhuma descricao informada.' }}</p>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <a href="{{ route('orcamentos.web.edit', $orcamento) }}" class="btn btn-primary">Editar orcamento</a>
                <a href="{{ route('orcamentos.web.index') }}" class="btn btn-outline-secondary">Voltar</a>
            </div>
        </div>
    </section>
@endsection
