@extends('layouts.app')

@section('title', 'Novo Orçamento')

@section('content')
    <section class="card hero-card mb-4">
        <div class="card-body p-4 p-lg-5">
            <span class="badge rounded-pill text-bg-light text-primary mb-3">Novo Orçamento</span>
            <h1 class="display-6 fw-semibold mb-2">Crie uma nova composição entre serviço e material.</h1>
            <p class="text-white-50 mb-0">Selecione itens ativos para formar uma base reutilizável nos seus fluxos de orçamento.</p>
        </div>
    </section>

    <section class="card content-card">
        <div class="card-body p-4 p-lg-5">
            <form action="{{ route('orcamentos.web.store') }}" method="POST">
                @csrf
                @include('orcamentos._form', ['submitLabel' => 'Salvar orçamento'])
            </form>
        </div>
    </section>
@endsection
