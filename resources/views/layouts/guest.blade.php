<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Acesso')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(13, 110, 253, 0.18), transparent 30%),
                radial-gradient(circle at bottom right, rgba(25, 135, 84, 0.14), transparent 28%),
                linear-gradient(135deg, #eff4fb 0%, #f8fafc 100%);
        }

        .auth-shell {
            min-height: 100vh;
        }

        .auth-brand {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 45%, #084298 100%);
            color: #fff;
            border-radius: 1.75rem;
            box-shadow: 0 1.75rem 3.5rem rgba(13, 110, 253, 0.22);
        }

        .auth-card {
            border: 0;
            border-radius: 1.5rem;
            box-shadow: 0 1.5rem 3rem rgba(15, 23, 42, 0.12);
        }
    </style>
</head>
<body>
    <main class="container auth-shell d-flex align-items-center py-5">
        <div class="row g-4 w-100 align-items-center">
            <div class="col-lg-6">
                <section class="auth-brand p-4 p-lg-5 h-100">
                    <span class="badge rounded-pill text-bg-light text-primary mb-3">Laravel Orçamentos</span>
                    <h1 class="display-6 fw-semibold mb-3">Acesso simples para gerenciar materiais, serviços e orçamentos.</h1>
                    <p class="text-white-50 mb-0">
                        Entre com sua conta ou crie um cadastro para acessar a base interna do sistema.
                    </p>
                </section>
            </div>

            <div class="col-lg-6">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        Revise os campos destacados e tente novamente.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
