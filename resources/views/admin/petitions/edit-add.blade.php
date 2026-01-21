@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">

                <h1 class="h3">{{ isset($peticion) ? 'Editar Petición' : 'Nueva Petición' }}</h1>
            </div>

            <div class="card-body">
                {{--
                    IMPORTANTE:
                    1. action: Si existe $peticion, vamos a update. Si no, a store
                --}}
                <form action="{{ isset($peticion) ? route('adminpetitions.update', $peticion->id) : route('adminpetitions.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    @if(isset($peticion))
                        @method('PUT')
                    @endif

                    {{-- CAMPO: TÍTULO --}}
                    <div class="mb-3">
                        <label for="title" class="form-label">Título de la petición</label>
                        <input type="text"
                               name="title"
                               id="title"
                               class="form-control"
                               value="{{ old('title', $peticion->title ?? '') }}"
                               required>
                        @error('title') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    {{-- CATEGORÍA --}}
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Categoría</label>
                        <select name="category_id" id="category_id" class="form-control" required>
                            <option value="">-- Selecciona una categoría --</option>
                            @foreach($categorias as $cat)
                                <option value="{{ $cat->id }}"
                                    {{-- Lógica para dejar seleccionada la opción correcta al editar --}}
                                    {{ (old('category_id', $peticion->category_id ?? '') == $cat->id) ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    {{-- DESCRIPCIÓN --}}
                    <div class="mb-3">
                        <label for="description" class="form-label">Descripción</label>
                        <textarea name="description"
                                  id="description"
                                  rows="5"
                                  class="form-control"
                                  required>{{ old('description', $peticion->description ?? '') }}</textarea>
                        @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    {{-- IMAGEN --}}
                    <div class="mb-3">
                        <label for="file" class="form-label">Imagen de la petición</label>

                        {{-- Si estamos editando y ya hay imagen, la mostramos --}}
                        @if(isset($peticion) && $peticion->img)
                            <div class="my-2">
                                <p>Imagen actual:</p>
                                <img src="{{ asset('uploads/' . $peticion->img) }}"
                                     alt="Imagen actual"
                                     style="max-width: 200px; border: 1px solid #ddd; padding: 5px;">
                            </div>
                        @endif

                        <input type="file"
                               name="file"
                               id="file"
                               class="form-control"
                               accept="image/*"
                            {{ isset($peticion) ? '' : 'required' }}>

                        @error('file') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    {{-- BOTONES --}}
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            {{ isset($peticion) ? 'Actualizar Petición' : 'Guardar Petición' }}
                        </button>
                        <a href="{{ route('adminpetitions.index') }}" class="btn btn-secondary">Cancelar</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection
