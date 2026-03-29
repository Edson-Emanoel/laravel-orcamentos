@extends('layouts.guest')

@section('title', 'Login')

@section('content')
    <section class="card auth-card">
        <div class="card-body p-4 p-lg-5">
            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <h2 class="h3 mb-2">Entrar</h2>
                    <p class="text-body-secondary mb-0">Use seu e-mail e senha para acessar o sistema.</p>
                </div>
                <a href="{{ route('register') }}" class="btn btn-outline-primary">Criar conta</a>
            </div>

            <form action="{{ route('login.attempt') }}" method="POST" class="row g-3">
                @csrf

                <div class="col-12">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="password" class="form-label">Senha</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 d-flex justify-content-between align-items-center">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember" @checked(old('remember'))>
                        <label class="form-check-label" for="remember">Lembrar de mim</label>
                    </div>
                </div>

                <div class="col-12 d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">Entrar</button>
                </div>
            </form>
        </div>
    </section>
@endsection
