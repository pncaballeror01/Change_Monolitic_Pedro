@extends('layouts.public')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card shadow-lg border-0 rounded-3">
                    <div class="card-header bg-white border-0 pt-4 pb-0 text-center">
                        <h2 class="fw-bold text-dark">Editar Petición</h2>
                        <p class="text-muted">Corrige o actualiza los detalles de tu campaña.</p>
                    </div>

                    <div class="card-body p-5">

                        {{-- Errores de validación --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('petitions.update', $petition->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            {{-- TÍTULO --}}
                            <div class="mb-4">
                                <label for="title" class="form-label fw-bold">Título</label>
                                <input type="text" class="form-control form-control-lg" id="title" name="title" value="{{ old('title', $petition->title) }}" required>
                            </div>

                            {{-- CATEGORÍA --}}
                            <div class="mb-4">
                                <label for="category" class="form-label fw-bold">Tema</label>
                                <select class="form-select" id="category" name="category" required>
                                    <option value="" disabled>Selecciona un tema...</option>

                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ (old('category', $petition->category_id) == $category->id) ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- DESTINATARIO --}}
                            <div class="mb-4">
                                <label for="recipient" class="form-label fw-bold">Destinatario</label>
                                <input type="text" class="form-control" id="recipient" name="recipient" value="{{ old('recipient', $petition->recipient) }}" required>
                            </div>

                            {{-- DESCRIPCIÓN --}}
                            <div class="mb-4">
                                <label for="description" class="form-label fw-bold">Descripción</label>
                                <textarea class="form-control" id="description" name="description" rows="8" required>{{ old('description', $petition->description) }}</textarea>
                            </div>

                            {{-- IMAGEN --}}
                            <div class="mb-4">
                                <label class="form-label fw-bold">Imagen de portada</label>

                               ︃@if($petition->files && $petition->files->count() > 0)
                                   <div class="mb-3 p-2 border rounded bg-light d-inline-block">
                                        <p class="small text-muted mb-1">Imagen actual:</p>
                                        <img src="{{ asset('uploads/' . $petition->files->first()->file_path) }}" alt="Imagen actual" style="height: 120px; object-fit: cover; border-radius: 4px;">
                                    </div>
                                @endif

                                <label for="file" class="form-label small d-block text-muted">Subir nueva imagen (dejar vacío para mantener la actual)</label>
                                <input class="form-control" type="file" id="file" name="file" accept="image/*">
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-5">
                                <a href="{{ route('petitions.mine') }}" class="text-decoration-none text-muted fw-bold hover-scale">
                                    <i class="bi bi-arrow-left"></i> Cancelar
                                </a>
                                <button type="submit" class="btn btn-danger btn-lg fw-bold px-5 shadow-sm hover-scale">
                                    Guardar Cambios
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .hover-scale:hover { transform: scale(1.02); transition: 0.2s; }
    </style>
@endsection
