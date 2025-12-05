<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change.org Clone</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; }
        .text-danger { color: #ec2c22 !important; }
        .btn-danger { background-color: #ec2c22; border-color: #ec2c22; }
        .btn-danger:hover { background-color: #c81e14; }
        .navbar-brand { font-weight: bold; font-size: 1.8rem; letter-spacing: -1px; }

        body { min-height: 100vh; display: flex; flex-direction: column; }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-3">
    <div class="container">
        <a class="navbar-brand text-danger fw-bold fs-3" href="{{ route('home') }}">change.org</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center gap-3">

                <li class="nav-item">
                    <a class="nav-link text-dark fw-bold" href="{{ route('home') }}">Peticiones</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-dark" href="{{ route('petitions.create') }}">Inicia una petición</a>
                </li>

                @guest
                    <li class="nav-item">
                        <a class="nav-link fw-bold" href="{{ route('login') }}">Iniciar sesión</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-bold" href="{{ route('register') }}">Registrarse</a>
                    </li>
                @else
                    @if(Auth::user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link fw-bold text-danger border border-danger rounded px-3 py-1" href="{{ route('admin.index') }}">
                                <i class="bi bi-speedometer2"></i> Panel Admin
                            </a>
                        </li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link text-dark" href="{{ route('petitions.mine') }}">Mis peticiones</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-dark" href="{{ route('petitions.signed') }}">Peticiones firmadas</a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-bold" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle fs-5"></i> {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Mi Perfil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Cerrar sesión</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest

            </ul>
        </div>
    </div>
</nav>

<main>
    @if(session('success'))
        <div class="alert alert-success text-center mb-0 rounded-0">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger text-center mb-0 rounded-0">{{ session('error') }}</div>
    @endif

    @yield('content')
</main>

<footer class="bg-white border-top py-5 mt-auto">
    <div class="container">
        <div class="row gx-5">
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <h5 class="fw-bold mb-3">Acerca de</h5>
                <ul class="list-unstyled text-muted">
                    <li class="mb-2"><a href="#" class="text-decoration-none text-muted hover-danger">Sobre Change.org</a></li>
                    <li class="mb-2"><a href="#" class="text-decoration-none text-muted hover-danger">Impacto</a></li>
                    <li class="mb-2"><a href="#" class="text-decoration-none text-muted hover-danger">Empleo</a></li>
                    <li class="mb-2"><a href="#" class="text-decoration-none text-muted hover-danger">Equipo</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <h5 class="fw-bold mb-3">Comunidad</h5>
                <ul class="list-unstyled text-muted">
                    <li class="mb-2"><a href="#" class="text-decoration-none text-muted hover-danger">Prensa</a></li>
                    <li class="mb-2"><a href="#" class="text-decoration-none text-muted hover-danger">Normas de la Comunidad</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                <h5 class="fw-bold mb-3">Ayuda</h5>
                <ul class="list-unstyled text-muted">
                    <li class="mb-2"><a href="#" class="text-decoration-none text-muted hover-danger">Ayuda</a></li>
                    <li class="mb-2"><a href="#" class="text-decoration-none text-muted hover-danger">Guías</a></li>
                    <li class="mb-2"><a href="#" class="text-decoration-none text-muted hover-danger">Privacidad</a></li>
                    <li class="mb-2"><a href="#" class="text-decoration-none text-muted hover-danger">Términos</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5 class="fw-bold mb-3">Redes sociales</h5>
                <ul class="list-unstyled text-muted mb-0">
                    <li class="mb-2"><a href="#" class="text-decoration-none text-muted hover-danger"><i class="bi bi-twitter-x me-2"></i> X (Twitter)</a></li>
                    <li class="mb-2"><a href="#" class="text-decoration-none text-muted hover-danger"><i class="bi bi-facebook me-2"></i> Facebook</a></li>
                    <li class="mb-2"><a href="#" class="text-decoration-none text-muted hover-danger"><i class="bi bi-instagram me-2"></i> Instagram</a></li>
                </ul>
            </div>
        </div>

        <hr class="my-4">

        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start mb-3 mb-md-0 text-muted small">
                © 2025, Change.org Clone, PBC.<br>
                Esta web está protegida por reCAPTCHA.
            </div>
            <div class="col-md-6 text-center text-md-end">
                <div class="dropdown">
                    <button class="btn btn-light btn-sm border dropdown-toggle px-3" type="button" data-bs-toggle="dropdown">
                        Español (España)
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end small shadow-sm">
                        <li><a class="dropdown-item active" href="#">Español (España)</a></li>
                        <li><a class="dropdown-item" href="#">English (US)</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <style>
        .hover-danger:hover { color: #dc3545 !important; }
    </style>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
