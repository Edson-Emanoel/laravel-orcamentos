@extends('layouts.app')

@section('title', 'Novo Cliente')

@section('content')
    <section class="card hero-card mb-4">
        <div class="card-body p-4 p-lg-5">
            <span class="badge rounded-pill text-bg-light text-primary mb-3">Novo Cliente</span>
            <h1 class="display-6 fw-semibold mb-2">Cadastre um novo cliente para usar nos orcamentos e no financeiro.</h1>
            <p class="text-white-50 mb-0">Preencha os dados principais para manter seu relacionamento com clientes organizado.</p>
        </div>
    </section>

    <section class="card content-card">
        <div class="card-body p-4 p-lg-5">
            <form action="{{ route('clientes.web.store') }}" method="POST">
                @csrf
                @include('clientes._form', ['submitLabel' => 'Salvar cliente'])
            </form>
        </div>
    </section>
@endsection
