@extends('layouts.admin')

@section('title', isset($category) ? 'Edit Category' : 'New Category')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-6">

                <div class="card shadow-lg border-0 rounded-3">
                    <div class="card-header bg-white border-0 pt-4 pb-0 text-center">
                        <h3 class="fw-bold text-dark">
                            {{ isset($category) ? 'Editar Categoría' : 'Nueva Categoría' }}
                        </h3>
                    </div>

                    <div class="card-body p-5">
                        {{-- Errores --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ isset($category) ? route('admincategories.update', $category->id) : route('admincategories.store') }}" method="POST">
                            @csrf
                            @if(isset($category))
                                @method('PUT')
                            @endif

                            <div class="mb-4">
                                <label for="name" class="form-label fw-bold">Nombre de la Categoría</label>
                                <input type="text" class="form-control form-control-lg" id="name" name="name"
                                       value="{{ old('name', $category->name ?? '') }}"
                                       placeholder="Ej: Medio Ambiente, Salud..." required>
                            </div>

                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" class="btn btn-danger btn-lg fw-bold shadow-sm">
                                    {{ isset($category) ? 'Actualizar' : 'Guardar Categoría' }}
                                </button>
                                <a href="{{ route('admincategories.index') }}" class="btn btn-link text-muted text-decoration-none text-center">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
