@extends('layouts.app')
@section('title', 'Nova Categoria Financeira')
@section('content')
<section class="card hero-card mb-4"><div class="card-body p-4 p-lg-5"><span class="badge rounded-pill text-bg-light text-primary mb-3">Nova Categoria</span><h1 class="display-6 fw-semibold mb-2">Cadastre uma nova categoria financeira.</h1></div></section>
<section class="card content-card"><div class="card-body p-4 p-lg-5"><form action="{{ route('categorias-financeiras.web.store') }}" method="POST">@csrf @include('categorias-financeiras._form', ['submitLabel' => 'Salvar categoria', 'cancelRoute' => route('categorias-financeiras.web.index')])</form></div></section>
@endsection


