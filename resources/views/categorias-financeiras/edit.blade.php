@extends('layouts.app')
@section('title', 'Editar Categoria Financeira')
@section('content')
<section class="card hero-card mb-4"><div class="card-body p-4 p-lg-5"><span class="badge rounded-pill text-bg-light text-primary mb-3">Edicao</span><h1 class="display-6 fw-semibold mb-2">Atualize a categoria {{ $categoriaFinanceira->nome }}.</h1></div></section>
<section class="card content-card"><div class="card-body p-4 p-lg-5"><form action="{{ route('categorias-materiais.web.update', $categoriaFinanceira) }}" method="POST">@csrf @method('PUT') @include('categorias-financeiras._form', ['submitLabel' => 'Salvar alteracoes', 'cancelRoute' => route('categorias-financeiras.web.index'), 'categoriaFinanceira' => $categoriaFinanceira])</form></div></section>
@endsection



