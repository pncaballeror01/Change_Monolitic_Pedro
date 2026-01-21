@extends('layouts.public')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card shadow-lg border-0 rounded-3">
                    <div class="card-header bg-white border-0 pt-4 pb-0 text-center">
                        {{-- TITULO --}}
                        <h2 class="fw-bold text-dark">
                            {{ isset($petition) ? 'Editar petición' : 'Lanza tu petición' }}
                        </h2>
                        <p class="text-muted">
                            {{ isset($petition) ? 'Modifica los detalles de tu causa.' : 'Da el primer paso para lograr el cambio.' }}
                        </p>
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

                        {{-- LÓGICA DEL FORMULARIO --}}
                        @if(isset($petition))
                            <form action="{{ route('petitions.update', $petition->id) }}" method="POST" enctype="multipart/form-data">
                                @method('PUT')
                                @else
                                    <form action="{{ route('petitions.store') }}" method="POST" enctype="multipart/form-data">
                                        @endif

                                        @csrf {{-- Token de seguridad --}}

                                        <div class="mb-4">
                                            <label for="title" class="form-label fw-bold">Título de la petición</label>
                                            <input type="text" class="form-control form-control-lg" id="title" name="title"
                                                   value="{{ old('title', $petition->title ?? '') }}"
                                                   placeholder="¿Qué quieres cambiar?" required>
                                            <div class="form-text">Escribe algo corto y directo.</div>
                                        </div>

                                        <div class="mb-4">
                                            <label for="category_id" class="form-label fw-bold">Categoría</label>
                                            <select class="form-select" id="category_id" name="category_id" required>
                                                <option value="" selected disabled>Selecciona un tema...</option>
                                                @if(isset($categories))
                                                    @foreach($categories as $category)
                                                        <option value="{{ $category->id }}"
                                                            {{ (old('category_id') == $category->id || (isset($petition) && $petition->category_id == $category->id)) ? 'selected' : '' }}>
                                                            {{ $category->name }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>

                                        <div class="mb-4">
                                            <label for="recipient" class="form-label fw-bold">Destinatario</label>
                                            <input type="text" class="form-control" id="recipient" name="recipient"
                                                   value="{{ old('recipient', $petition->recipient ?? '') }}"
                                                   placeholder="Ej: El Alcalde, Ministerio de Sanidad..." required>
                                        </div>

                                        <div class="mb-4">
                                            <label for="description" class="form-label fw-bold">Explica el problema</label>
                                            <textarea class="form-control" id="description" name="description" rows="6"
                                                      placeholder="Cuanta más información des, más gente te apoyará." required>{{ old('description', $petition->description ?? '') }}</textarea>
                                        </div>

                                        <div class="mb-4">
                                            <label for="file" class="form-label fw-bold">Imagen (Opcional)</label>

                                            {{-- imagen --}}
                                            <div class="mb-3 text-center text-md-start">
                                                @if(isset($petition) && $petition->files->count() > 0)
                                                    {{-- si editamos la peticion y hay imagen se muestra --}}
                                                    <p class="text-muted small mb-1">Imagen actual:</p>
                                                    <img id="preview-img" src="{{ asset($petition->files->first()->file_path) }}"
                                                         class="img-thumbnail shadow-sm"
                                                         style="max-height: 200px; object-fit: cover;">
                                                @else
                                                    {{-- Si creamos --}}
                                                    <img id="preview-img" src="#"
                                                         class="img-thumbnail shadow-sm d-none"{{--d-none=display none, hasta que no se sube imagen no se muestra--}}
                                                         style="max-height: 200px; object-fit: cover;">
                                                @endif
                                            </div>

                                            {{--el Input (Con evento onchange)--}}
                                            <input type="file" class="form-control" id="file" name="file" accept="image/*" onchange="previewImage(event)">{{--cuando le damos para elegir imagen, llama a la funcion de js--}}

                                            <div class="form-text">
                                                {{ isset($petition) ? 'Si subes una nueva, se sustituirá la anterior.' : 'Las peticiones con foto consiguen más firmas.' }}
                                            </div>
                                        </div>

                                        <div class="d-grid gap-2 mt-5">
                                            <button type="submit" class="btn btn-danger btn-lg fw-bold shadow-sm hover-scale">
                                                {{ isset($petition) ? 'Actualizar petición' : 'Crear petición' }}
                                            </button>

                                            {{-- Botón cancelar --}}
                                            <a href="{{ isset($petition) ? route('petitions.mine') : route('home') }}" class="btn btn-link text-muted text-decoration-none text-center">Cancelar</a>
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

    <!--<script>
        function previewImage(event) {
            var input = event.target;//esto es el archivo que acabamos de elegir
            var image = document.getElementById('preview-img');//buscamos la imagen por su etiqueta

            if (input.files && input.files[0]) {//si hay archivo seleccionado
                var reader = new FileReader();//fileReader es un lector de archivos del ordenador

                reader.onload = function(e) {//ejecuta cuando lea
                    image.src = e.target.result;//convierte img en cadena de txt (nombre de la imagen) y la mete en scr de la img
                    image.classList.remove('d-none'); // Quitar clase 'oculto'
                    image.style.display = 'block';    // Asegurar que se va del oculto
                }

                reader.readAsDataURL(input.files[0]);//lee el primer archivo que selecciona
            }
        }
    </script>-->
    <script>
        function previewImage(event) {
            var input = event.target;//camputa el elemento que acabamos de elegir
            var image = document.getElementById('preview-img');//buscamos la etiqueta con ese id

            if (input.files && input.files[0]) {//verifica archivo elegido
                image.src = URL.createObjectURL(input.files[0]);//crea una URL temporal UNICA de la imagen y le pega esa direccion a la imagen
                /*URL.createObjectURL es una funcion estatica que crea
                 url unica que representa el contenido del objeto temporalmente*/

                // Hacemos visible la imagen y aseguramos que se muestre
                image.classList.remove('d-none');
                image.style.display = 'block';
            }
        }
    </script>
@endsection
