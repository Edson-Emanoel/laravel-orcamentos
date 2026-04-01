@extends('layouts.app')
@section('title', 'Nova Transacao')
@section('content')
<section class="card hero-card mb-4"><div class="card-body p-4 p-lg-5"><span class="badge rounded-pill text-bg-light text-primary mb-3">Nova Transacao</span><h1 class="display-6 fw-semibold mb-2">Cadastre uma nova movimentacao financeira geral.</h1><p class="text-white-50 mb-0">Use transacoes para registrar entradas e saidas que podem ou nao estar ligadas a uma obra.</p></div></section>
<section class="card content-card"><div class="card-body p-4 p-lg-5"><form action="{{ route('transacoes.web.store') }}" method="POST">@csrf @include('transacoes._form', ['submitLabel' => 'Salvar transacao'])</form></div></section>
@endsection
