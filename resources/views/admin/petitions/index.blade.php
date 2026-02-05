@extends('layouts.admin')

@section('title', 'Petitions')

@section('content')

    <div style="margin-bottom: 20px;">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
    </div>

    <div style="margin-bottom: 20px;">
        <a href="{{ route('adminpetitions.create') }}" class="btn-new">New</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
            <tr>
                <th>Image</th>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Signers</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($peticiones as $peticion)
                <tr>
                    <td class="col-img">
                        @php
                            $fileImage = $peticion->files->first();
                            $rutaImagen = null;
                            if ($fileImage) {
                                $rutaImagen = Str::startsWith($fileImage->file_path, 'uploads/') ? $fileImage->file_path : 'uploads/' . $fileImage->file_path;
                            } elseif ($peticion->img) {
                                $rutaImagen = 'uploads/' . $peticion->img;
                            }
                        @endphp

                        @if($rutaImagen)
                            <img src="{{ asset($rutaImagen) }}" alt="Img">
                        @else
                            <img src="https://via.placeholder.com/50?text=No+Img" alt="Sin imagen" style="background-color: #eee;">
                        @endif
                    </td>

                    <td>{{ $peticion->id }}</td>
                    <td>{{ $peticion->title }}</td>
                    <td>{{ Str::limit($peticion->description, 30) }}</td>
                    <td>{{ $peticion->signatures ?? 0 }}</td>

                    {{-- ESTADO --}}
                    <td>
                        <span style="color: {{ $peticion->status == 'accepted' ? 'green' : 'gray' }}; font-weight:bold; text-transform: capitalize;">
                            {{ $peticion->status }}
                        </span>
                    </td>

                    {{-- ACCIONES --}}
                    <td>
                        <form action="{{ route('adminpetitions.estado', $peticion->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PUT')
                            <button type="submit"
                                    class="action-btn btn-approve"
                                    style="background-color: {{ $peticion->status == 'accepted' ? '#6c757d' : '#28a745' }}; border:none;"
                                    title="{{ $peticion->status == 'accepted' ? 'Poner en pendiente' : 'Aprobar' }}">
                                <i class="fa-solid {{ $peticion->status == 'accepted' ? 'fa-rotate-left' : 'fa-check' }}"></i>
                            </button>
                        </form>

                        <a href="{{ route('adminpetitions.edit', $peticion->id) }}" class="action-btn btn-edit" title="Edit">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>

                        <form action="{{ route('adminpetitions.delete', $peticion->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Estás seguro?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-btn btn-delete" title="Delete">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="pagination">
            {{ $peticiones->links() }}
        </div>
    </div>
@endsection
