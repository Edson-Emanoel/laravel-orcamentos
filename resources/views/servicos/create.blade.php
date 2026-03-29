@extends('layouts.app')

@section('title', 'Novo Serviço')

@section('content')
    <section class="card hero-card mb-4">
        <div class="card-body p-4 p-lg-5">
            <span class="badge rounded-pill text-bg-light text-primary mb-3">Novo Serviço</span>
            <h1 class="display-6 fw-semibold mb-2">Cadastre um novo serviço para compor seus orçamentos.</h1>
            <p class="text-white-50 mb-0">Inclua descrição, categoria, unidade de cobrança e preço sugerido quando fizer sentido.</p>
        </div>
    </section>

    <section class="card content-card">
        <div class="card-body p-4 p-lg-5">
            <form action="{{ route('servicos.web.store') }}" method="POST">
                @csrf
                @include('servicos._form', ['submitLabel' => 'Salvar serviço'])
            </form>
        </div>
    </section>
@endsection
