@extends('layouts.public')

@section('content')
    <div class="container py-5 text-center" style="min-height: 60vh; display: flex; align-items: center; justify-content: center;">
        <div class="row w-100 justify-content-center">
            <div class="col-md-8">

                <div class="mb-4 text-danger opacity-75">
                    <i class="bi bi-sign-dead-end" style="font-size: 6rem;"></i>
                </div>

                <h1 class="display-1 fw-bold text-dark mb-0">404</h1>
                <h2 class="h3 mb-4 fw-bold text-secondary">Página no encontrada</h2>

                <p class="lead text-muted mb-5">
                    Lo sentimos, la página que buscas no existe, ha sido eliminada o la dirección es incorrecta.
                    <br>Pero no te preocupes, ¡hay muchas otras causas esperando tu firma!
                </p>

                <div class="d-flex justify-content-center gap-3">
                    <a href="{{ route('home') }}" class="btn btn-outline-dark px-4 py-2 fw-bold rounded-pill">
                        <i class="bi bi-arrow-left"></i> Volver al inicio
                    </a>

                    <a href="{{ route('home') }}" class="btn btn-danger px-4 py-2 fw-bold rounded-pill shadow-sm">
                        Explorar peticiones
                    </a>
                </div>

            </div>
        </div>
    </div>
@endsection
