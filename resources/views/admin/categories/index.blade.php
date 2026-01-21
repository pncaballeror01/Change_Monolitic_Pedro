@extends('layouts.admin')

@section('title', 'Categories')

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admincategorias.create') }}" class="btn-new">New Category</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($categorias as $categoria)
                <tr>
                    <td>{{ $categoria->id }}</td>
                    <td>{{ $categoria->name }}</td>
                    <td>{{ $categoria->created_at->format('Y-m-d') }}</td>
                    <td>
                        <a href="{{ route('admincategorias.edit', $categoria->id) }}" class="action-btn btn-edit" title="Edit">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>

                        <form action="{{ route('admincategorias.delete', $categoria->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this category?');">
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
            {{ $categorias->links() }}
        </div>
    </div>
@endsection
