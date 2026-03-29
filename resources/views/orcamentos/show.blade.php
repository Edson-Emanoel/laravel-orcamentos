@extends('layouts.app')

@section('title', 'Detalhes do Orçamento')

@section('content')
    <section class="card hero-card mb-4">
        <div class="card-body p-4 p-lg-5">
            <span class="badge rounded-pill text-bg-light text-primary mb-3">Detalhes</span>
            <h1 class="display-6 fw-semibold mb-2">{{ $orcamento->servico?->nome }} + {{ $orcamento->material?->nome }}</h1>
            <p class="text-white-50 mb-0">Visualize rapidamente a combinação cadastrada antes de editar ou remover.</p>
        </div>
    </section>

    <section class="card content-card">
        <div class="card-body p-4 p-lg-5">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="border rounded-4 p-4 h-100">
                        <p class="text-body-secondary mb-1">Serviço</p>
                        <p class="fs-5 fw-semibold mb-1">{{ $orcamento->servico?->nome }}</p>
                        <p class="mb-0 text-body-secondary">{{ $orcamento->servico?->categoria }}</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded-4 p-4 h-100">
                        <p class="text-body-secondary mb-1">Material</p>
                        <p class="fs-5 fw-semibold mb-1">{{ $orcamento->material?->nome }}</p>
                        <p class="mb-0 text-body-secondary">{{ $orcamento->material?->categoria }}</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded-4 p-4 h-100">
                        <p class="text-body-secondary mb-1">Unidade de cobrança do serviço</p>
                        <p class="fs-6 mb-0">{{ $orcamento->servico?->unidade_cobranca ?: 'Não informado' }}</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded-4 p-4 h-100">
                        <p class="text-body-secondary mb-1">Unidade do material</p>
                        <p class="fs-6 mb-0">{{ $orcamento->material?->unidade ?: 'Não informado' }}</p>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <a href="{{ route('orcamentos.web.edit', $orcamento) }}" class="btn btn-primary">Editar orçamento</a>
                <a href="{{ route('orcamentos.web.index') }}" class="btn btn-outline-secondary">Voltar</a>
            </div>
        </div>
    </section>
@endsection
