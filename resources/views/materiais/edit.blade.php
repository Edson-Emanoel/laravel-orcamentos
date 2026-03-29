@extends('layouts.app')

@section('title', 'Editar Material')

@section('content')
    <section class="card hero-card mb-4">
        <div class="card-body p-4 p-lg-5">
            <span class="badge rounded-pill text-bg-light text-primary mb-3">Edicao</span>
            <h1 class="display-6 fw-semibold mb-2">Atualize as informacoes de {{ $material->nome }}.</h1>
            <p class="text-white-50 mb-0">Revise os dados abaixo e mantenha o cadastro sempre consistente.</p>
        </div>
    </section>

    <section class="card content-card">
        <div class="card-body p-4 p-lg-5">
            <form action="{{ route('materiais.web.update', $material) }}" method="POST">
                @csrf
                @method('PUT')
                @include('materiais._form', ['submitLabel' => 'Salvar alteracoes', 'material' => $material])
            </form>
        </div>
    </section>
@endsection
