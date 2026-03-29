@extends('layouts.app')

@section('title', 'Novo Material')

@section('content')
    <section class="card hero-card mb-4">
        <div class="card-body p-4 p-lg-5">
            <span class="badge rounded-pill text-bg-light text-primary mb-3">Novo Material</span>
            <h1 class="display-6 fw-semibold mb-2">Cadastre um novo item para usar nos seus orcamentos.</h1>
            <p class="text-white-50 mb-0">Preencha os campos abaixo e mantenha sua base de insumos organizada.</p>
        </div>
    </section>

    <section class="card content-card">
        <div class="card-body p-4 p-lg-5">
            <form action="{{ route('materiais.web.store') }}" method="POST">
                @csrf
                @include('materiais._form', ['submitLabel' => 'Salvar material'])
            </form>
        </div>
    </section>
@endsection
