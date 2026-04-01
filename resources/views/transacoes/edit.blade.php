@extends('layouts.app')
@section('title', 'Editar Transacao')
@section('content')
<section class="card hero-card mb-4"><div class="card-body p-4 p-lg-5"><span class="badge rounded-pill text-bg-light text-primary mb-3">Edicao</span><h1 class="display-6 fw-semibold mb-2">Atualize os dados da transacao {{ $transacao->nome }}.</h1><p class="text-white-50 mb-0">Mantenha o historico financeiro consistente.</p></div></section>
<section class="card content-card"><div class="card-body p-4 p-lg-5"><form action="{{ route('transacoes.web.update', $transacao) }}" method="POST">@csrf @method('PUT') @include('transacoes._form', ['submitLabel' => 'Salvar alteracoes', 'transacao' => $transacao])</form></div></section>
@endsection
