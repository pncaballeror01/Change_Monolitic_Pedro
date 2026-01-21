@extends('layouts.admin')

@section('title', 'Petitions')

@section('content')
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
                    {{-- COLUMNA IMAGEN --}}
                    <td class="col-img">
                        @php
                            $fileImage = $peticion->files->first();
                            $rutaImagen = null;

                            if ($fileImage) {
                                if (Str::startsWith($fileImage->file_path, 'uploads/')) {
                                    $rutaImagen = $fileImage->file_path;
                                } else {
                                    $rutaImagen = 'uploads/' . $fileImage->file_path;
                                }
                            }
                            elseif ($peticion->img) {
                                $rutaImagen = 'uploads/' . $peticion->img;
                            } elseif ($peticion->file) {
                                $rutaImagen = 'uploads/' . $peticion->file;
                            }
                        @endphp

                        @if($rutaImagen)
                            <img src="{{ asset($rutaImagen) }}" alt="Img" style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">
                        @else
                            <img src="https://via.placeholder.com/50?text=No+Img" alt="Sin imagen" style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%; background-color: #eee;">
                        @endif
                    </td>

                    <td>{{ $peticion->id }}</td>
                    <td>{{ $peticion->title }}</td>
                    <td>{{ Str::limit($peticion->description, 30) }}</td>
                    <td>{{ $peticion->firmas_count ?? 0 }}</td>
                    <td>
                        <span style="color: {{ ($peticion->estado == 'aceptada' || $peticion->state == 'aceptada') ? 'green' : 'gray' }}; font-weight:bold; text-transform: capitalize;">
                            {{ $peticion->estado ?? $peticion->state ?? 'pendiente' }}
                        </span>
                    </td>

                    <td>
                        <a href="{{ route('adminpetitions.edit', $peticion->id) }}" class="action-btn btn-edit" title="Edit">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>

                        <form action="{{ route('adminpetitions.estado', $peticion->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="action-btn btn-check" title="Change Status">
                                <i class="fa-solid fa-check"></i>
                            </button>
                        </form>

                        <form action="{{ route('adminpetitions.delete', $peticion->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this petition?');">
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

        <div class="pagination" style="margin-top: 20px;">
            {{ $peticiones->links() }}
        </div>
    </div>
@endsection
