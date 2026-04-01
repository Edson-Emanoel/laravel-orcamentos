@extends('layouts.app')

@section('title', 'Editar Cliente')

@section('content')
    <section class="card hero-card mb-4">
        <div class="card-body p-4 p-lg-5">
            <span class="badge rounded-pill text-bg-light text-primary mb-3">Edicao</span>
            <h1 class="display-6 fw-semibold mb-2">Atualize as informacoes de {{ $cliente->nome }}.</h1>
            <p class="text-white-50 mb-0">Mantenha os dados do cliente sempre atualizados para evitar retrabalho.</p>
        </div>
    </section>

    <section class="card content-card">
        <div class="card-body p-4 p-lg-5">
            <form action="{{ route('clientes.web.update', $cliente) }}" method="POST">
                @csrf
                @method('PUT')
                @include('clientes._form', ['submitLabel' => 'Salvar alteracoes', 'cliente' => $cliente])
            </form>
        </div>
    </section>
@endsection
