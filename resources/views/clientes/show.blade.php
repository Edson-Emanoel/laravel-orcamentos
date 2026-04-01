@extends('layouts.app')

@section('title', 'Detalhes do Cliente')

@section('content')
    <section class="card hero-card mb-4">
        <div class="card-body p-4 p-lg-5">
            <span class="badge rounded-pill text-bg-light text-primary mb-3">Detalhes</span>
            <h1 class="display-6 fw-semibold mb-2">{{ $cliente->nome }}</h1>
            <p class="text-white-50 mb-0">Consulte rapidamente os dados do cliente antes de editar o cadastro.</p>
        </div>
    </section>

    <section class="card content-card">
        <div class="card-body p-4 p-lg-5">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="border rounded-4 p-4 h-100">
                        <p class="text-body-secondary mb-1">Telefone</p>
                        <p class="fs-5 fw-semibold mb-0">{{ $cliente->telefone ?: 'Nao informado' }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="border rounded-4 p-4 h-100">
                        <p class="text-body-secondary mb-1">Descricao</p>
                        <p class="fs-6 mb-0">{{ $cliente->descricao ?: 'Sem descricao.' }}</p>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <a href="{{ route('clientes.web.edit', $cliente) }}" class="btn btn-primary">Editar cliente</a>
                <a href="{{ route('clientes.web.index') }}" class="btn btn-outline-secondary">Voltar</a>
            </div>
        </div>
    </section>
@endsection
