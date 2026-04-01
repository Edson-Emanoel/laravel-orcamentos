@extends('layouts.app')
@section('title', 'Nova Obra')
@section('content')
<section class="card hero-card mb-4"><div class="card-body p-4 p-lg-5"><span class="badge rounded-pill text-bg-light text-primary mb-3">Nova Obra</span><h1 class="display-6 fw-semibold mb-2">Cadastre uma nova obra vinculada a um cliente.</h1><p class="text-white-50 mb-0">Defina o contexto da obra para relacionar orcamentos e gastos.</p></div></section>
<section class="card content-card"><div class="card-body p-4 p-lg-5"><form action="{{ route('obras.web.store') }}" method="POST">@csrf @include('obras._form', ['submitLabel' => 'Salvar obra'])</form></div></section>
@endsection
