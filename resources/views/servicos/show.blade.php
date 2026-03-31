@extends('layouts.app')

@section('title', 'Detalhes do Servico')

@section('content')
    <section class="card hero-card mb-4">
        <div class="card-body p-4 p-lg-5">
            <span class="badge rounded-pill text-bg-light text-primary mb-3">Detalhes</span>
            <h1 class="display-6 fw-semibold mb-2">{{ $servico->nome }}</h1>
            <p class="text-white-50 mb-0">Consulte rapidamente os dados do servico antes de editar ou reutilizar no orcamento.</p>
        </div>
    </section>

    <section class="card content-card">
        <div class="card-body p-4 p-lg-5">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="border rounded-4 p-4 h-100">
                        <p class="text-body-secondary mb-1">Categoria</p>
                        <p class="fs-5 fw-semibold mb-0">{{ $servico->categoriaServico?->nome ?? 'Sem categoria' }}</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded-4 p-4 h-100">
                        <p class="text-body-secondary mb-1">Unidade de cobranca</p>
                        <p class="fs-5 fw-semibold mb-0">{{ $servico->unidade_cobranca ?: 'Nao informado' }}</p>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="border rounded-4 p-4 h-100">
                        <p class="text-body-secondary mb-1">Descricao</p>
                        <p class="fs-6 mb-0">{{ $servico->descricao ?: 'Nenhuma descricao informada.' }}</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="border rounded-4 p-4 h-100">
                        <p class="text-body-secondary mb-1">Preco sugerido</p>
                        <p class="fs-5 fw-semibold mb-0">
                            {{ $servico->preco_sugerido !== null ? 'R$ '.number_format((float) $servico->preco_sugerido, 2, ',', '.') : 'Nao informado' }}
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="border rounded-4 p-4 h-100">
                        <p class="text-body-secondary mb-1">Status</p>
                        <span class="badge rounded-pill {{ $servico->ativo ? 'text-bg-success' : 'text-bg-secondary' }}">
                            {{ $servico->ativo ? 'Ativo' : 'Inativo' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <a href="{{ route('servicos.web.edit', $servico) }}" class="btn btn-primary">Editar servico</a>
                <a href="{{ route('servicos.web.index') }}" class="btn btn-outline-secondary">Voltar</a>
            </div>
        </div>
    </section>
@endsection
