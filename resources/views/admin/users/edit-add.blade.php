@extends('layouts.admin')

@section('title', 'Editar Usuario')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-6">

                <div class="card shadow-lg border-0 rounded-3">
                    <div class="card-header bg-white border-0 pt-4 pb-0 text-center">
                        <h3 class="fw-bold text-dark">Editar Usuario</h3>
                        <p class="text-muted small">ID: {{ $user->id }} | Email: {{ $user->email }}</p>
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

                        <form action="{{ route('adminusers.update', $user->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <label for="name" class="form-label fw-bold">Nombre del Usuario</label>
                                <input type="text" class="form-control form-control-lg" id="name" name="name"
                                       value="{{ old('name', $user->name) }}" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted">Correo Electrónico (Solo lectura)</label>
                                <input type="text" class="form-control bg-light" value="{{ $user->email }}" disabled>
                            </div>

                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" class="btn btn-danger btn-lg fw-bold shadow-sm">
                                    Actualizar Nombre
                                </button>
                                <a href="{{ route('adminusers.index') }}" class="btn btn-link text-muted text-decoration-none text-center">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
