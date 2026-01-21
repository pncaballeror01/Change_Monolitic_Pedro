@extends('layouts.public')

@section('content')

    {{-- HERO SECTION --}}
    @if(Route::is('home') && !request('category_id') && !request('page'))
        <div class="position-relative text-center text-white"
             style="background-image: url('{{ asset('img/carousel1.jpg') }}'); background-color: #333; background-size: cover; background-position: center; height: 500px;">
            <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50"></div>
            <div class="container position-relative z-1 h-100 d-flex flex-column justify-content-center align-items-center">
                <h1 class="display-4 fw-bold mb-3">La mayor plataforma de peticiones del mundo</h1>
                <p class="fs-4 mb-4">485.044.407 personas que pasan a la acción</p>
                <a href="{{ route('petitions.create') }}" class="btn btn-danger btn-lg px-5 py-3 fw-bold rounded-pill text-uppercase shadow fs-5 hover-scale">
                    Inicia una petición
                </a>
            </div>
        </div>

        {{-- PASOS --}}
        <div class="bg-light py-5 border-bottom">
            <div class="container text-center">
                <div class="row">
                    <div class="col-md-4 mb-4 mb-md-0">
                        <div class="fs-1 text-danger mb-3 rounded-circle bg-white d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 80px; height: 80px;">
                            <i class="bi bi-pencil-square"></i>
                        </div>
                        <h4 class="fw-bold">1. Inicia una campaña</h4>
                        <p class="text-muted small px-md-4">Crea tu petición en minutos y comienza el cambio.</p>
                    </div>
                    <div class="col-md-4 mb-4 mb-md-0">
                        <div class="fs-1 text-danger mb-3 rounded-circle bg-white d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 80px; height: 80px;">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <h4 class="fw-bold">2. Consigue firmas</h4>
                        <p class="text-muted small px-md-4">Comparte tu petición y consigue apoyo masivo.</p>
                    </div>
                    <div class="col-md-4">
                        <div class="fs-1 text-danger mb-3 rounded-circle bg-white d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 80px; height: 80px;">
                            <i class="bi bi-trophy-fill"></i>
                        </div>
                        <h4 class="fw-bold">3. Logra el cambio</h4>
                        <p class="text-muted small px-md-4">Entrega las firmas y consigue tu objetivo.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- FILTROS --}}
        <div class="container mt-5 pt-4 text-center">
            <h2 class="display-5 fw-bold text-dark mb-2">Apoya causas que te importan</h2>
            <p class="text-muted fs-5 mb-5">Encuentra peticiones que te conmuevan y alza tu voz.</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap mb-5">
                <a href="{{ route('home') }}" class="btn {{ !request('category_id') ? 'btn-danger text-white' : 'btn-outline-danger' }} px-4 py-2 fw-bold rounded-pill">Ver todas</a>
                <a href="{{ route('home', ['category_id' => 1]) }}" class="btn btn-outline-danger px-4 py-2 fw-bold rounded-pill">Sanidad</a>
                <a href="{{ route('home', ['category_id' => 2]) }}" class="btn btn-outline-danger px-4 py-2 fw-bold rounded-pill">Animales</a>
                <a href="{{ route('home', ['category_id' => 3]) }}" class="btn btn-outline-danger px-4 py-2 fw-bold rounded-pill">Medio Ambiente</a>
            </div>
        </div>
    @endif

    {{-- LISTADO REAL --}}
    <div class="container py-5 mb-5" id="peticiones">
        <h3 class="fw-bold mb-4 border-start border-4 border-danger ps-3">
            @if(Route::is('petitions.mine')) Mis Peticiones Creadas
            @elseif(Route::is('petitions.signed')) Peticiones que he firmado
            @elseif(request('category_id')) Resultados filtrados
            @else Peticiones Recientes
            @endif
        </h3>

        @if($petitions->isEmpty())
            <div class="alert alert-light border text-center py-5 shadow-sm rounded-3">
                <div class="display-1 text-muted mb-3"><i class="bi bi-inbox"></i></div>
                <h4 class="text-muted fw-bold">No hay peticiones para mostrar aquí.</h4>
                <p class="text-muted">Sé el primero en iniciar el cambio.</p>
                @if(Route::is('petitions.mine') || Route::is('home'))
                    <a href="{{ route('petitions.create') }}" class="btn btn-danger mt-3 fw-bold px-4 py-2 rounded-pill">¡Crea tu primera petición!</a>
                @endif
            </div>
        @else
            <div class="row">
                @foreach($petitions as $petition)
                    <div class="col-md-4 d-flex align-items-stretch mb-4">
                        <div class="card shadow-sm border-0 w-100 hover-shadow transition rounded-3 overflow-hidden">

                            {{-- LÓGICA DE IMAGEN --}}
                            <div class="position-relative">
                                @if($petition->files->count() > 0){{--tiene esta peticion algun archivo en la tabla file?--}}
                                    {{--extrae el primer archivo de bd--}}
                                    <img src="{{ asset($petition->files->first()->file_path) }}" class="card-img-top" alt="{{ $petition->title }}" style="height: 200px; object-fit: cover;">
                                @else
                                    <div class="d-flex align-items-center justify-content-center bg-light text-muted" style="height: 200px;">
                                        <div class="text-center">
                                            <i class="bi bi-image fs-1 d-block mb-2"></i>
                                            <span class="small fw-bold">Sin imagen</span>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="card-body d-flex flex-column p-4">
                                <h5 class="card-title fw-bold mb-2">
                                    <a href="{{ route('petitions.show', $petition->id) }}" class="text-decoration-none text-dark stretched-link">
                                        {{ Str::limit($petition->title, 60) }}
                                    </a>
                                </h5>

                                <div class="d-flex align-items-center mb-3">
                                    <i class="bi bi-person-circle text-muted me-2"></i>
                                    <span class="text-muted small">{{ $petition->user->name ?? 'Usuario Anónimo' }}</span>
                                </div>
                                <p class="card-text flex-grow-1 text-secondary mb-4" style="font-size: 0.95rem;">
                                    {{ Str::limit($petition->description, 100) }}
                                </p>
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-end mb-1">
                                        <small class="fw-bold text-danger">{{ $petition->signatures }} <span class="text-muted fw-normal">firmas</span></small>
                                        <small class="text-muted">Objetivo: 1.000</small>
                                    </div>
                                    <div class="progress rounded-pill" style="height: 6px;">
                                        @php $percent = min(($petition->signatures / 1000) * 100, 100); @endphp
                                        <div class="progress-bar bg-danger rounded-pill" role="progressbar" style="width: {{ $percent }}%;"></div>
                                    </div>
                                </div>

                                {{-- Botones de gestión --}}
                                @if(Route::is('petitions.mine'))
                                    <div class="mt-3 pt-3 border-top d-flex gap-2 position-relative" style="z-index: 2;">
                                        <a href="{{ route('petitions.edit', $petition->id) }}" class="btn btn-sm btn-outline-secondary flex-fill fw-bold"><i class="bi bi-pencil"></i> Editar</a>
                                        <form action="{{ route('petitions.destroy', $petition->id) }}" method="POST" class="flex-fill" onsubmit="return confirm('¿Seguro que deseas borrar?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger w-100 fw-bold"><i class="bi bi-trash"></i> Borrar</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="d-flex justify-content-center mt-5">
                {{ $petitions->appends(request()->query())->links() }}
            </div>
        @endif
    </div>

    <style>
        .hover-scale { transition: transform 0.2s ease; }
        .hover-scale:hover { transform: scale(1.02); }
        .hover-shadow { transition: box-shadow 0.3s ease, transform 0.3s ease; }
        .hover-shadow:hover { box-shadow: 0 1rem 3rem rgba(0,0,0,.1) !important; transform: translateY(-5px); }
        .btn-outline-danger:hover { background-color: #ec2c22; color: white; }
    </style>
@endsection
