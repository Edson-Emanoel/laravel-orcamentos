@extends('layouts.app')

@section('title', 'Editar Orçamento')

@section('content')
    <section class="card hero-card mb-4">
        <div class="card-body p-4 p-lg-5">
            <span class="badge rounded-pill text-bg-light text-primary mb-3">Edição</span>
            <h1 class="display-6 fw-semibold mb-2">Atualize a composição do orçamento.</h1>
            <p class="text-white-50 mb-0">Troque o serviço, o material, ou ambos, para manter sua base alinhada.</p>
        </div>
    </section>

    <section class="card content-card">
        <div class="card-body p-4 p-lg-5">
            <form action="{{ route('orcamentos.web.update', $orcamento) }}" method="POST">
                @csrf
                @method('PUT')
                @include('orcamentos._form', ['submitLabel' => 'Salvar alterações', 'orcamento' => $orcamento])
            </form>
        </div>
    </section>
@endsection
