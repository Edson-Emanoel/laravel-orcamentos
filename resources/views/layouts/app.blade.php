<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Orcamentos')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            background:
                radial-gradient(circle at top, rgba(13, 110, 253, 0.14), transparent 32%),
                linear-gradient(180deg, #f4f7fb 0%, #eef2f7 100%);
            min-height: 100vh;
        }

        .page-shell {
            max-width: 1200px;
        }

        .hero-card {
            border: 0;
            border-radius: 1.5rem;
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 55%, #084298 100%);
            color: #fff;
            box-shadow: 0 1.5rem 3rem rgba(13, 110, 253, 0.18);
        }

        .hero-card .card-body {
            padding: 1.5rem !important;
        }

        .hero-card .display-6 {
            font-size: 2rem;
            margin-bottom: 0.75rem !important;
        }

        .content-card {
            border: 0;
            border-radius: 1.25rem;
            box-shadow: 0 1rem 2.5rem rgba(15, 23, 42, 0.08);
        }

        .nav-planned {
            font-size: 0.85rem;
        }

    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm">
        <div class="container page-shell gap-3">
            <a class="navbar-brand fw-semibold" href="{{ route('materiais.web.index') }}">Laravel Orcamentos</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Alternar navegacao">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <div class="navbar-nav me-auto">
                    <a class="nav-link {{ request()->routeIs('materiais.web.*') ? 'active fw-semibold' : '' }}" href="{{ route('materiais.web.index') }}">
                        Materiais
                    </a>
                    <a class="nav-link {{ request()->routeIs('servicos.web.*') ? 'active fw-semibold' : '' }}" href="{{ route('servicos.web.index') }}">
                        Servicos
                    </a>
                    <a class="nav-link {{ request()->routeIs('orcamentos.web.*') ? 'active fw-semibold' : '' }}" href="{{ route('orcamentos.web.index') }}">
                        Orcamentos
                    </a>
                    <a class="nav-link {{ request()->routeIs('clientes.web.*') ? 'active fw-semibold' : '' }}" href="{{ route('clientes.web.index') }}">
                        Clientes
                    </a>
                    <a class="nav-link {{ request()->routeIs('obras.web.*') ? 'active fw-semibold' : '' }}" href="{{ route('obras.web.index') }}">
                        Obras
                    </a>
                    <a class="nav-link {{ request()->routeIs('transacoes.web.*') ? 'active fw-semibold' : '' }}" href="{{ route('transacoes.web.index') }}">
                        Transacoes
                    </a>
                    <a class="nav-link {{ request()->routeIs('lancamentos-financeiros.web.*') ? 'active fw-semibold' : '' }}" href="{{ route('lancamentos-financeiros.web.index') }}">
                        Lancamentos
                    </a>
                    <a class="nav-link {{ request()->routeIs('categorias-materiais.web.*') ? 'active fw-semibold' : '' }}" href="{{ route('categorias-materiais.web.index') }}">
                        Cat. Materiais
                    </a>
                    <a class="nav-link {{ request()->routeIs('categorias-servicos.web.*') ? 'active fw-semibold' : '' }}" href="{{ route('categorias-servicos.web.index') }}">
                        Cat. Servicos
                    </a>
                    <a class="nav-link {{ request()->routeIs('categorias-financeiras.web.*') ? 'active fw-semibold' : '' }}" href="{{ route('categorias-financeiras.web.index') }}">
                        Cat. Financeiras
                    </a>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <div class="text-end">
                        <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                        <div class="text-body-secondary small">{{ auth()->user()->email }}</div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary btn-sm">Sair</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="container page-shell py-4 py-lg-5">
        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
