@extends('layouts.app')
@section('title', 'Detalhes da Categoria de Material')
@section('content')
<section class="card hero-card mb-4"><div class="card-body p-4 p-lg-5"><span class="badge rounded-pill text-bg-light text-primary mb-3">Detalhes</span><h1 class="display-6 fw-semibold mb-2">{{ $categoriaMaterial->nome }}</h1></div></section>
<section class="card content-card"><div class="card-body p-4 p-lg-5"><div class="border rounded-4 p-4"><p class="text-body-secondary mb-1">Descricao</p><p class="mb-0">{{ $categoriaMaterial->descricao ?: 'Sem descricao.' }}</p></div><div class="d-flex gap-2 mt-4"><a href="{{ route('categorias-materiais.web.edit', $categoriaMaterial) }}" class="btn btn-primary">Editar categoria</a><a href="{{ route('categorias-materiais.web.index') }}" class="btn btn-outline-secondary">Voltar</a></div></div></section>
@endsection
