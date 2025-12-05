@extends('layouts.public')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card shadow-lg border-0 rounded-3">
                    <div class="card-header bg-white border-0 pt-4 pb-0 text-center">
                        <h2 class="fw-bold text-dark">Lanza tu petición</h2>
                        <p class="text-muted">Da el primer paso para lograr el cambio.</p>
                    </div>

                    <div class="card-body p-5">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('petitions.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf


                            <div class="mb-4">
                                <label for="title" class="form-label fw-bold">Título de la petición</label>
                                <input type="text" class="form-control form-control-lg" id="title" name="title" value="{{ old('title') }}" placeholder="¿Qué quieres cambiar?" required>
                                <div class="form-text">Escribe algo corto y directo.</div>
                            </div>

                            <div class="mb-4">
                                <label for="category_id" class="form-label fw-bold">Categoría</label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <option value="" selected disabled>Selecciona un tema...</option>

                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-4">
                                <label for="recipient" class="form-label fw-bold">Destinatario</label>
                                <input type="text" class="form-control" id="recipient" name="recipient" value="{{ old('recipient') }}" placeholder="Ej: El Alcalde, Ministerio de Sanidad..." required>
                            </div>

                            <div class="mb-4">
                                <label for="description" class="form-label fw-bold">Explica el problema</label>
                                <textarea class="form-control" id="description" name="description" rows="6" placeholder="Cuanta más información des, más gente te apoyará." required>{{ old('description') }}</textarea>
                            </div>

                            <div class="mb-4">
                                <label for="file" class="form-label fw-bold">Imagen (Opcional)</label>
                                <input type="file" class="form-control" id="file" name="file" accept="image/*">
                                <div class="form-text">Las peticiones con foto consiguen más firmas.</div>
                            </div>

                            <div class="d-grid gap-2 mt-5">
                                <button type="submit" class="btn btn-danger btn-lg fw-bold shadow-sm hover-scale">
                                    Crear petición
                                </button>
                                <a href="{{ route('home') }}" class="btn btn-link text-muted text-decoration-none text-center">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .hover-scale:hover { transform: scale(1.01); transition: 0.2s; }
    </style>
@endsection
