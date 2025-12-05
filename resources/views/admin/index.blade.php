@extends('layouts.public')

@section('content')
    <div class="container py-5">


        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="fw-bold text-dark mb-0"><i class="bi bi-speedometer2"></i> Panel de Administración</h1>
                <span class="badge bg-danger">Modo Administrador</span>
            </div>

            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-dark fw-bold">
                <i class="bi bi-tags-fill"></i> Gestionar Categorías
            </a>
        </div>

        <div class="row mb-5">
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm border-0 border-start border-4 border-primary h-100">
                    <div class="card-body">
                        <h6 class="text-muted text-uppercase small fw-bold">Peticiones Totales</h6>
                        <h2 class="display-4 fw-bold text-primary mb-0">{{ number_format($petitionsCount) }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm border-0 border-start border-4 border-success h-100">
                    <div class="card-body">
                        <h6 class="text-muted text-uppercase small fw-bold">Firmas Recogidas</h6>
                        <h2 class="display-4 fw-bold text-success mb-0">{{ number_format($signaturesCount) }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm border-0 border-start border-4 border-warning h-100 hover-shadow position-relative">
                    <div class="card-body">
                        <h6 class="text-muted text-uppercase small fw-bold">Usuarios Registrados</h6>
                        <h2 class="display-4 fw-bold text-warning mb-0">{{ number_format($usersCount) }}</h2>
                        <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-warning mt-3 stretched-link fw-bold">
                            <i class="bi bi-people-fill"></i> Gestionar Usuarios
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow border-0 rounded-3">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Gestión de Peticiones</h5>
                <a href="{{ route('petitions.create') }}" class="btn btn-sm btn-outline-dark"><i class="bi bi-plus-lg"></i> Crear Nueva</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th style="width: 35%;">Título</th>
                            <th>Autor</th>
                            <th>Estado</th>
                            <th>Firmas</th>
                            <th class="text-end pe-4">Acciones</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($petitions as $petition)
                            <tr>
                                <td class="ps-4 fw-bold">#{{ $petition->id }}</td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($petition->image)
                                            <img src="{{ asset('storage/' . $petition->image) }}" class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            <div class="rounded me-2 bg-secondary d-flex align-items-center justify-content-center text-white" style="width: 40px; height: 40px;">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <a href="{{ route('petitions.show', $petition->id) }}" class="text-dark text-decoration-none fw-bold d-block text-truncate" style="max-width: 250px;">
                                                {{ $petition->title }}
                                            </a>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-person"></i> {{ $petition->user->name ?? 'Anónimo' }}
                                    </span>
                                </td>

                                <td>
                                    @if($petition->status == 'pending')
                                        <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split"></i> Pendiente</span>
                                    @elseif($petition->status == 'active')
                                        <span class="badge bg-success"><i class="bi bi-check-circle"></i> Activa</span>
                                    @elseif($petition->status == 'rejected')
                                        <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Rechazada</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $petition->status }}</span>
                                    @endif
                                </td>

                                <td>{{ number_format($petition->signatures) }}</td>

                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">

                                        @if($petition->status == 'pending')
                                            <form action="{{ route('admin.petitions.status', $petition->id) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="active">
                                                <button type="submit" class="btn btn-sm btn-success" title="Aceptar y Publicar">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.petitions.status', $petition->id) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit" class="btn btn-sm btn-danger" title="Rechazar">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('petitions.edit', $petition->id) }}" class="btn btn-sm btn-light border" title="Editar Contenido">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('petitions.destroy', $petition->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de que quieres eliminar esta petición permanentemente?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light border text-danger" title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">No hay peticiones registradas aún.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer bg-white py-3">
                {{ $petitions->links() }}
            </div>
        </div>

    </div>

    <style>
        .hover-shadow:hover {
            transform: translateY(-3px);
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
            transition: all 0.3s ease;
        }
    </style>
@endsection
