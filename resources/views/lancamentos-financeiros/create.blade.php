@extends('layouts.app')
@section('title', 'Novo Lancamento Financeiro')
@section('content')
<section class="card hero-card mb-4"><div class="card-body p-4 p-lg-5"><span class="badge rounded-pill text-bg-light text-primary mb-3">Novo Lancamento</span><h1 class="display-6 fw-semibold mb-2">Cadastre um novo lancamento financeiro.</h1><p class="text-white-50 mb-0">Use este modulo para o financeiro contextualizado do negocio.</p></div></section>
<section class="card content-card"><div class="card-body p-4 p-lg-5"><form action="{{ route('lancamentos-financeiros.web.store') }}" method="POST">@csrf @include('lancamentos-financeiros._form', ['submitLabel' => 'Salvar lancamento'])</form></div></section>
@endsection
