@extends('layouts.public')

@section('content')

    <div class="position-relative">
        <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="{{ asset('img/carousel1.jpg') }}" class="d-block w-100" style="height: 500px; object-fit: cover; filter: brightness(0.6);" alt="Imagen Principal">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('img/carousel2.jpg') }}" class="d-block w-100" style="height: 500px; object-fit: cover; filter: brightness(0.6);" alt="Imagen Secundaria">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('img/carousel3.jpg') }}" class="d-block w-100" style="height: 500px; object-fit: cover; filter: brightness(0.6);" alt="Imagen Terciaria">
                </div>
            </div>
        </div>

        <div class="position-absolute top-50 start-50 translate-middle text-center text-white w-100 px-3">
            <h1 class="display-4 fw-bold mb-3">La mayor plataforma de peticiones del mundo</h1>
            <p class="lead mb-4 fs-3">485.044.407 personas que pasan a la acción</p>

            <a href="{{ route('petitions.create') }}" class="btn btn-danger btn-lg px-5 py-3 fs-4 rounded-pill">
                Inicia una petición
            </a>
        </div>
    </div>

    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <div class="p-4">
                        <img src="{{ asset('img/numero-1.png') }}" alt="Paso 1" class="mb-3" style="height: 60px;">
                        <h3 class="h4 fw-bold">Inicia una campaña</h3>
                        <p class="text-muted">Crea tu petición en minutos y comienza el cambio.</p>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="p-4">
                        <img src="{{ asset('img/numero-2.png') }}" alt="Paso 2" class="mb-3" style="height: 60px;">
                        <h3 class="h4 fw-bold">Consigue firmas</h3>
                        <p class="text-muted">Comparte tu petición y consigue apoyo masivo.</p>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="p-4">
                        <img src="{{ asset('img/numero-3.png') }}" alt="Paso 3" class="mb-3" style="height: 60px;">
                        <h3 class="h4 fw-bold">Logra el cambio</h3>
                        <p class="text-muted">Entrega las firmas y consigue tu objetivo.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <h2 class="mb-4 text-center fw-bold">Peticiones Recientes</h2>

            <div class="row">
                @forelse($petitions as $petition)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm border-0">
                            @if($petition->image)
                                <img src="{{ asset('storage/' . $petition->image) }}" class="card-img-top" alt="{{ $petition->title }}" style="height: 200px; object-fit: cover;">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="bi bi-megaphone text-muted fs-1"></i>
                                </div>
                            @endif

                            <div class="card-body">
                                <h5 class="card-title fw-bold text-danger">{{ $petition->title }}</h5>
                                <p class="card-text text-muted">{{ Str::limit($petition->description, 80) }}</p>
                            </div>
                            <div class="card-footer bg-white border-0 pb-3">
                                <a href="{{ route('petitions.show', $petition->id) }}" class="btn btn-outline-danger w-100">Ver más</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="text-muted mb-3">
                            <i class="bi bi-inbox fs-1"></i>
                        </div>
                        <h3 class="fs-4">Aún no hay peticiones activas.</h3>
                        <p class="text-muted">Sé el primero en iniciar el cambio hoy mismo.</p>
                        <a href="{{ route('petitions.create') }}" class="btn btn-primary btn-lg mt-3">Crear petición</a>
                    </div>
                @endforelse
            </div>

            @if($petitions->isNotEmpty())
                <div class="text-center mt-5">
                    <a href="{{ route('petitions.index') }}" class="btn btn-link text-danger fw-bold text-decoration-none">
                        Ver todas las peticiones <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            @endif
        </div>
    </section>

@endsection
