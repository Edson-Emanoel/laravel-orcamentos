@extends('layouts.app')

@section('title', 'Detalhes do Material')

@section('content')
    <section class="card hero-card mb-4">
        <div class="card-body p-4 p-lg-5">
            <span class="badge rounded-pill text-bg-light text-primary mb-3">Detalhes</span>
            <h1 class="display-6 fw-semibold mb-2">{{ $material->nome }}</h1>
            <p class="text-white-50 mb-0">Visualize rapidamente os dados principais antes de editar ou remover o cadastro.</p>
        </div>
    </section>

    <section class="card content-card">
        <div class="card-body p-4 p-lg-5">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="border rounded-4 p-4 h-100">
                        <p class="text-body-secondary mb-1">Categoria</p>
                        <p class="fs-5 fw-semibold mb-0">{{ $material->categoriaMaterial?->nome ?? 'Sem categoria' }}</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded-4 p-4 h-100">
                        <p class="text-body-secondary mb-1">Unidade</p>
                        <p class="fs-5 fw-semibold mb-0">{{ $material->unidade_medida }}</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded-4 p-4 h-100">
                        <p class="text-body-secondary mb-1">Quantidade</p>
                        <p class="fs-5 fw-semibold mb-0">{{ number_format((float) $material->quantidade, 2, ',', '.') }}</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded-4 p-4 h-100">
                        <p class="text-body-secondary mb-1">Preco de referencia</p>
                        <p class="fs-5 fw-semibold mb-0">
                            {{ $material->preco_referencia !== null ? 'R$ '.number_format((float) $material->preco_referencia, 2, ',', '.') : 'Nao informado' }}
                        </p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded-4 p-4 h-100">
                        <p class="text-body-secondary mb-1">Status</p>
                        <span class="badge rounded-pill {{ $material->ativo ? 'text-bg-success' : 'text-bg-secondary' }}">
                            {{ $material->ativo ? 'Ativo' : 'Inativo' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <a href="{{ route('materiais.web.edit', $material) }}" class="btn btn-primary">Editar material</a>
                <a href="{{ route('materiais.web.index') }}" class="btn btn-outline-secondary">Voltar</a>
            </div>
        </div>
    </section>
@endsection
