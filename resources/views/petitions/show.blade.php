@extends('layouts.public')

@section('content')
    <div class="container py-5">

        <div class="text-center text-md-start mb-4">
            <h1 class="fw-bold display-5">{{ $petition->title }}</h1>
        </div>

        <div class="row">
            {{-- Imagen y Descripción --}}
            <div class="col-lg-8">
                <div class="mb-4 rounded-3 overflow-hidden shadow-sm">
                    @php
                        $imagePath = null;

                        // Buscamos en la tabla 'files'
                        if ($petition->files && $petition->files->count() > 0) {
                            $imagePath = $petition->files->first()->file_path;
                        }
                        // Buscamos en la columna 'image'
                        elseif ($petition->image) {
                            $imagePath = $petition->image;
                        }

                        // Aseguramos que apunte a 'uploads/'
                        if ($imagePath) {
                            $imagePath = Str::replace('petitions/', 'uploads/', $imagePath);
                            $imagePath = Str::replace('imagenes/', 'uploads/', $imagePath);
                        }
                    @endphp

                    @if($imagePath)
                        <img src="{{ asset($imagePath) }}" class="w-100" style="max-height: 500px; object-fit: cover;" alt="{{ $petition->title }}">
                    @else
                        {{-- Placeholder si no hay imagen --}}
                        <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height: 400px;">
                            <i class="bi bi-image fs-1"></i> <span class="ms-2">Sin imagen</span>
                        </div>
                    @endif
                </div>

                {{-- Datos del Autor y Destinatario --}}
                <div class="d-flex align-items-center mb-4 border-bottom pb-4">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 48px; height: 48px;">
                        {{ strtoupper(substr($petition->user->name ?? 'U', 0, 1)) }}
                    </div>
                    <div class="ms-3">
                        <p class="mb-0 small text-muted">Petición iniciada por</p>
                        <p class="mb-0 fw-bold">{{ $petition->user->name ?? 'Usuario Anónimo' }}</p>
                    </div>
                    <div class="ms-auto text-end">
                        <p class="mb-0 small text-muted">Dirigida a</p>
                        <p class="mb-0 fw-bold"><i class="bi bi-megaphone"></i> {{ $petition->recipient }}</p>
                    </div>
                </div>

                {{-- Descripción --}}
                <div class="mb-5">
                    <h4 class="fw-bold mb-3">La historia</h4>
                    <div class="lead text-secondary" style="font-size: 1.1rem; line-height: 1.8;">
                        {!! nl2br(e($petition->description)) !!}
                    </div>
                </div>

                {{-- Botones Admin --}}
                @auth
                    @if(Auth::id() == $petition->user_id)
                        <div class="alert alert-secondary d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-gear-fill"></i> Eres el creador de esta petición.</span>
                            <div>
                                <a href="{{ route('petitions.edit', $petition->id) }}" class="btn btn-sm btn-outline-dark me-2">Editar</a>
                                <form action="{{ route('petitions.destroy', $petition->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de borrarla?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Borrar</button>
                                </form>
                            </div>
                        </div>
                    @endif
                @endauth
            </div>

            {{-- Firmas --}}
            <div class="col-lg-4">
                <div class="card shadow border-0 bg-light sticky-top" style="top: 20px; z-index: 10;">
                    <div class="card-body p-4">
                        <p class="mb-1">
                            <span class="fw-bold text-dark fs-5">{{ number_format($petition->signatures) }}</span>
                            <span class="text-muted">personas han firmado</span>
                        </p>

                        @php
                            $next_goal = 100;
                            if($petition->signatures > 100) $next_goal = 500;
                            if($petition->signatures > 500) $next_goal = 1000;
                            if($petition->signatures > 1000) $next_goal = 5000;

                            // Evitar división por cero
                            $percent = $next_goal > 0 ? ($petition->signatures / $next_goal) * 100 : 0;
                        @endphp

                        <div class="progress mb-2" style="height: 10px;">
                            <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $percent }}%;"></div>
                        </div>
                        <p class="small text-muted mb-4">Ayúdanos a llegar a {{ number_format($next_goal) }} firmas</p>

                        @auth
                            @if($petition->signers->contains(Auth::user()->id))
                                <div class="alert alert-success text-center">
                                    <i class="bi bi-check-circle-fill fs-1 d-block mb-2"></i>
                                    <h5 class="fw-bold">¡Ya has firmado!</h5>
                                    <p class="mb-0 small">Gracias por tu apoyo. Comparte para conseguir más firmas.</p>
                                </div>
                                <button class="btn btn-outline-primary w-100 fw-bold mt-2"><i class="bi bi-facebook"></i> Compartir en Facebook</button>
                            @else
                                <h4 class="fw-bold mb-3">¡Firma esta petición!</h4>
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center small me-2" style="width: 30px; height: 30px;">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                    <span class="fw-bold text-dark">{{ Auth::user()->name }}</span>
                                </div>

                                <form action="{{ route('petitions.sign', $petition->id) }}" method="POST">
                                    @csrf
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" checked id="display_name">
                                        <label class="form-check-label small text-muted" for="display_name">Mostrar mi nombre</label>
                                    </div>
                                    <button type="submit" class="btn btn-danger btn-lg w-100 fw-bold">Firmar ahora</button>
                                </form>
                            @endif
                        @else
                            <h4 class="fw-bold mb-3">Firma esta petición</h4>
                            <p class="text-muted small">Necesitas iniciar sesión para firmar.</p>
                            <a href="{{ route('login') }}" class="btn btn-danger w-100 fw-bold mb-2">Iniciar sesión</a>
                            <a href="{{ route('register') }}" class="btn btn-outline-secondary w-100">Registrarse</a>
                        @endauth

                        <p class="extra-small text-muted mt-3 mb-0 text-center" style="font-size: 0.75rem;">
                            Al firmar, aceptas los Términos de servicio y la Política de privacidad.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
