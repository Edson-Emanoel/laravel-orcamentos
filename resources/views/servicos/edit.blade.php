@extends('layouts.app')

@section('title', 'Editar Serviço')

@section('content')
    <section class="card hero-card mb-4">
        <div class="card-body p-4 p-lg-5">
            <span class="badge rounded-pill text-bg-light text-primary mb-3">Edição</span>
            <h1 class="display-6 fw-semibold mb-2">Atualize as informações de {{ $servico->nome }}.</h1>
            <p class="text-white-50 mb-0">Mantenha a base de serviços alinhada com a realidade operacional e comercial.</p>
        </div>
    </section>

    <section class="card content-card">
        <div class="card-body p-4 p-lg-5">
            <form action="{{ route('servicos.web.update', $servico) }}" method="POST">
                @csrf
                @method('PUT')
                @include('servicos._form', ['submitLabel' => 'Salvar alterações', 'servico' => $servico])
            </form>
        </div>
    </section>
@endsection
