@extends('layouts.app')
@section('title', 'Editar Lancamento Financeiro')
@section('content')
<section class="card hero-card mb-4"><div class="card-body p-4 p-lg-5"><span class="badge rounded-pill text-bg-light text-primary mb-3">Edicao</span><h1 class="display-6 fw-semibold mb-2">Atualize o lancamento financeiro #{{ $lancamentoFinanceiro->id }}.</h1><p class="text-white-50 mb-0">Revise os vinculos e o valor registrado.</p></div></section>
<section class="card content-card"><div class="card-body p-4 p-lg-5"><form action="{{ route('lancamentos-financeiros.web.update', $lancamentoFinanceiro) }}" method="POST">@csrf @method('PUT') @include('lancamentos-financeiros._form', ['submitLabel' => 'Salvar alteracoes', 'lancamentoFinanceiro' => $lancamentoFinanceiro])</form></div></section>
@endsection
