@extends('layouts.admin')

@section('title', 'Users')

@section('content')

    <div style="margin-bottom: 20px;">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h4 fw-bold mb-0 text-dark"><i class="fa-solid fa-users me-2"></i> Gestión de Usuarios</h2>
    </div>

    <div class="table-container">
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Email</th>
                <th class="text-center">Requests Created</th>
                <th class="text-center">Signatures</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>

                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle bg-light d-flex justify-content-center align-items-center" style="width: 35px; height: 35px; color: #d92020;">
                                <i class="fa-solid fa-user"></i>
                            </div>
                            <span class="fw-bold text-dark">{{ $user->name }}</span>
                        </div>
                    </td>

                    <td class="text-muted">{{ $user->email }}</td>

                    <td class="text-center">
                        @if($user->petitions_count > 0)
                            <span class="badge bg-primary rounded-pill">{{ $user->petitions_count }}</span>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>

                    <td class="text-center">
                        @if($user->signed_petitions_count > 0)
                            <span class="badge bg-success rounded-pill">{{ $user->signed_petitions_count }}</span>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('adminusers.edit', $user->id) }}" class="action-btn btn-edit" title="Editar Nombre">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>

                        @if($user->petitions_count == 0 && $user->signed_petitions_count == 0)
                            <form action="{{ route('adminusers.delete', $user->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Eliminar al usuario {{ $user->name }}? Esta acción no se puede deshacer.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn btn-delete" title="Borrar Usuario">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        @else
                            <button class="action-btn" style="background-color: #e9ecef; color: #adb5bd; cursor: not-allowed;" title="No se puede borrar: Tiene actividad">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="pagination">
            {{ $users->links() }}
        </div>
    </div>
@endsection
