@extends('layouts.admin')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card shadow-lg border-0 rounded-3">
                    <div class="card-header bg-white border-0 pt-4 pb-0 text-center">
                        <h2 class="fw-bold text-dark">
                            {{ isset($peticion) ? 'Editar petición' : 'Nueva Petición' }}
                        </h2>
                        <p class="text-muted">
                            {{ isset($peticion) ? 'Modifica los detalles como administrador.' : 'Rellena el formulario para crear una causa.' }}
                        </p>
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

                        <form action="{{ isset($peticion) ? route('adminpetitions.update', $peticion->id) : route('adminpetitions.store') }}"
                              method="POST"
                              enctype="multipart/form-data">

                            @csrf
                            @if(isset($peticion))
                                @method('PUT')
                            @endif

                            <div class="mb-4">
                                <label for="title" class="form-label fw-bold">Título</label>
                                <input type="text" class="form-control form-control-lg" id="title" name="title"
                                       value="{{ old('title', $peticion->title ?? '') }}" required>
                            </div>

                            <div class="mb-4">
                                <label for="category_id" class="form-label fw-bold">Categoría</label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <option value="" selected disabled>Selecciona...</option>
                                    @if(isset($categorias))
                                        @foreach($categorias as $cat)
                                            <option value="{{ $cat->id }}"
                                                {{ (old('category_id', $peticion->category_id ?? '') == $cat->id) ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>

                            <div class="mb-4">
                                <label for="recipient" class="form-label fw-bold">Destinatario</label>
                                <input type="text" class="form-control" id="recipient" name="recipient"
                                       value="{{ old('recipient', $peticion->recipient ?? '') }}" required>
                            </div>

                            <div class="mb-4">
                                <label for="description" class="form-label fw-bold">Descripción</label>
                                <textarea class="form-control" id="description" name="description" rows="6" required>{{ old('description', $peticion->description ?? '') }}</textarea>
                            </div>

                            <div class="mb-4">
                                <label for="file" class="form-label fw-bold">Imagen</label>
                                <div class="mb-3 text-center">
                                    @php
                                        $rutaImagen = null;
                                        if(isset($peticion)) {
                                            $fileImage = $peticion->files->first();
                                            if ($fileImage) {
                                                $rutaImagen = Str::startsWith($fileImage->file_path, 'uploads/') ? $fileImage->file_path : 'uploads/' . $fileImage->file_path;
                                            } elseif ($peticion->img) {
                                                $rutaImagen = 'uploads/' . $peticion->img;
                                            }
                                        }
                                    @endphp
                                    <img id="preview-img" src="{{ $rutaImagen ? asset($rutaImagen) : '#' }}" class="img-thumbnail shadow-sm {{ $rutaImagen ? '' : 'd-none' }}" style="max-height: 200px;">
                                </div>
                                <input type="file" class="form-control" id="file" name="file" accept="image/*" onchange="previewImage(event)">
                            </div>

                            <div class="d-grid gap-2 mt-5">
                                <button type="submit" class="btn btn-danger btn-lg fw-bold shadow-sm">
                                    {{ isset($peticion) ? 'Actualizar' : 'Crear petición' }}
                                </button>
                                <a href="{{ route('adminpetitions.index') }}" class="btn btn-link text-muted text-decoration-none text-center">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            var input = event.target;
            var image = document.getElementById('preview-img');
            if (input.files && input.files[0]) {
                image.src = URL.createObjectURL(input.files[0]);
                image.classList.remove('d-none');
            }
        }
    </script>
@endsection
