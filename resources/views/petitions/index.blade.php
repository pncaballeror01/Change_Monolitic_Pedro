@extends('layouts.public')

@section('content')

    @if(Route::is('home') && !request('category_id'))

        <div class="position-relative text-center text-white"
             style="background-image: url('{{ asset('img/carousel1.jpg') }}'); background-size: cover; background-position: center; height: 500px;">

            <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50"></div>

            <div class="container position-relative z-1 h-100 d-flex flex-column justify-content-center align-items-center">
                <h1 class="display-4 fw-bold mb-3">La mayor plataforma de peticiones del mundo</h1>
                <p class="fs-4 mb-4">485.044.407 personas que pasan a la acción</p>
                <a href="{{ route('petitions.create') }}" class="btn btn-danger btn-lg px-5 py-3 fw-bold rounded-pill text-uppercase shadow fs-5">
                    Inicia una petición
                </a>
            </div>
        </div>

        <div class="bg-light py-5 border-bottom">
            <div class="container text-center">
                <div class="row">
                    <div class="col-md-4 mb-4 mb-md-0">
                        <div class="fs-1 text-primary mb-3 rounded-circle bg-white d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 80px; height: 80px;">
                            <span class="fw-bold">1</span>
                        </div>
                        <h4 class="fw-bold">Inicia una campaña</h4>
                        <p class="text-muted small px-md-4">Crea tu petición en minutos y comienza el cambio.</p>
                    </div>
                    <div class="col-md-4 mb-4 mb-md-0">
                        <div class="fs-1 text-info mb-3 rounded-circle bg-white d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 80px; height: 80px;">
                            <span class="fw-bold">2</span>
                        </div>
                        <h4 class="fw-bold">Consigue firmas</h4>
                        <p class="text-muted small px-md-4">Comparte tu petición y consigue apoyo masivo.</p>
                    </div>
                    <div class="col-md-4">
                        <div class="fs-1 text-success mb-3 rounded-circle bg-white d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 80px; height: 80px;">
                            <span class="fw-bold">3</span>
                        </div>
                        <h4 class="fw-bold">Logra el cambio</h4>
                        <p class="text-muted small px-md-4">Entrega las firmas y consigue tu objetivo.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="container mt-5 pt-4 text-center">
            <h2 class="display-5 fw-bold text-dark mb-2" style="font-family: sans-serif;">Apoya causas que te importan</h2>
            <p class="text-muted fs-5 mb-5">Encuentra peticiones que te conmuevan y alza tu voz para lograr el cambio.</p>

            <div class="d-flex justify-content-center gap-3 flex-wrap mb-5">
                <a href="{{ route('home') }}" class="btn btn-outline-primary px-4 py-2 fw-bold rounded-pill">Ver todas</a>
                <a href="{{ route('home', ['category_id' => 1]) }}" class="btn btn-outline-primary px-4 py-2 fw-bold rounded-pill">Sanidad <i class="bi bi-arrow-right"></i></a>
                <a href="{{ route('home', ['category_id' => 2]) }}" class="btn btn-outline-primary px-4 py-2 fw-bold rounded-pill">Animales <i class="bi bi-arrow-right"></i></a>
                <a href="{{ route('home', ['category_id' => 3]) }}" class="btn btn-outline-primary px-4 py-2 fw-bold rounded-pill">Medio Ambiente <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>

        @php
            $peticiones_simuladas = [
                [
                    'titulo' => 'Mi hija se suicidó con 15 años. El bullying NO es cosa de niñ@s > ¡LEY ACOSO ESCOLAR YA!',
                    'img' => asset('img/carousel2.jpg'),
                    'firmas' => '260.625 firmas'
                ],
                [
                    'titulo' => 'El asesino de mi hijo tenía 17 años. Pido REVISAR YA la ley del menor para casos graves',
                    'img' => asset('img/carousel3.jpg'),
                    'firmas' => '58.577 firmas'
                ],
                [
                    'titulo' => 'Me han echado de clase por llevar Hiyab. ¡Libertad religiosa YA en instituto IES Sagasta!',
                    'img' => asset('img/carousel4.jpg'),
                    'firmas' => '11.494 firmas'
                ],
                [
                    'titulo' => 'Soy víctima de violencia machista. Pido mejorar urgentemente las pulseras de protección',
                    'img' => asset('img/carousel5.jpg'),
                    'firmas' => '31.830 firmas'
                ]
            ];
        @endphp

        <div class="bg-light py-5">
            <div class="container">
                <h3 class="fw-bold mb-4 text-dark display-6">Peticiones destacadas</h3>
                <div class="row gx-4 gy-4">
                    @foreach($peticiones_simuladas as $peticion)
                        <div class="col-md-6">
                            <div class="card h-100 border shadow-sm hover-scale" style="border-radius: 12px; overflow: hidden;">
                                <div class="position-relative">
                                    {{-- Aquí se cargan tus imágenes locales --}}
                                    <img src="{{ $peticion['img'] }}" class="card-img-top" alt="peticion" style="height: 280px; object-fit: cover;">

                                    {{-- Flecha --}}
                                    <div class="position-absolute top-0 end-0 m-3 bg-dark bg-opacity-50 rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 35px; height: 35px;">
                                        <i class="bi bi-arrow-right"></i>
                                    </div>
                                </div>
                                <div class="card-body p-4">
                                    <h4 class="card-title fw-bold mb-3" style="font-size: 1.25rem; line-height: 1.4;">{{ $peticion['titulo'] }}</h4>
                                    <div class="mt-auto pt-2 text-danger fw-bold d-flex align-items-center gap-2">
                                        <i class="bi bi-person-fill fs-5"></i> {{ $peticion['firmas'] }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    @endif


    <div class="container py-5 mb-5">

        <h3 class="fw-bold mb-4 border-start border-4 border-danger ps-3">
            @if(Route::is('petitions.mine'))
                Mis Peticiones Creadas
            @elseif(Route::is('petitions.signed'))
                Peticiones que he firmado
            @elseif(request('category_id'))
                Resultados de la Categoría
            @else
                Más Peticiones Recientes
            @endif
        </h3>

        @if($petitions->isEmpty())
            <div class="alert alert-light border text-center py-5">
                <h4 class="text-muted">No hay peticiones para mostrar aquí.</h4>
                @if(Route::is('petitions.mine'))
                    <a href="{{ route('petitions.create') }}" class="btn btn-danger mt-3">¡Crea tu primera petición!</a>
                @endif
            </div>
        @else
            <div class="row">
                @foreach($petitions as $petition)
                    <div class="col-md-4 d-flex align-items-stretch mb-4">
                        <div class="card shadow-sm border-0 w-100 hover-shadow transition">
                            @if($petition->image)
                                <img src="{{ asset('storage/' . $petition->image) }}" class="card-img-top" alt="{{ $petition->title }}" style="height: 200px; object-fit: cover;">
                            @else
                                <div class="d-flex align-items-center justify-content-center bg-light text-muted" style="height: 200px;">
                                    <span class="small">Sin imagen</span>
                                </div>
                            @endif
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fw-bold">
                                    <a href="{{ route('petitions.show', $petition->id) }}" class="text-decoration-none text-dark stretched-link">
                                        {{ Str::limit($petition->title, 50) }}
                                    </a>
                                </h5>
                                <p class="text-muted small mb-2"><i class="bi bi-person-fill"></i> {{ $petition->user->name ?? 'Usuario' }}</p>
                                <p class="card-text flex-grow-1 small text-secondary">{{ Str::limit($petition->description, 90) }}</p>

                                <div class="mt-2">
                                    <div class="progress" style="height: 5px;">
                                        @php $percent = min(($petition->signatures / 1000) * 100, 100); @endphp
                                        <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $percent }}%;"></div>
                                    </div>
                                    <small class="text-danger fw-bold">{{ $petition->signatures }} firmas</small>
                                </div>

                                @if(Route::is('petitions.mine'))
                                    <div class="mt-3 pt-2 border-top d-flex justify-content-between position-relative" style="z-index: 2;">
                                        <a href="{{ route('petitions.edit', $petition->id) }}" class="btn btn-sm btn-light border">Editar</a>
                                        <form action="{{ route('petitions.destroy', $petition->id) }}" method="POST" onsubmit="return confirm('¿Seguro?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light border text-danger">Borrar</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $petitions->links() }}
            </div>
        @endif
    </div>

    <style>
        .hover-scale, .hover-shadow { transition: all 0.3s ease; }
        .hover-scale:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
        .hover-shadow:hover { box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important; }
        .btn-outline-primary:hover, .btn-primary { background-color: #ecf0f1; color: #d63031; border-color: #d63031; }
        .btn-primary { background-color: #d63031; color: white; }
    </style>
@endsection
