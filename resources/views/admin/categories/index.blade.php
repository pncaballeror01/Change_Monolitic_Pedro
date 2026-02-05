@extends('layouts.admin')

@section('title', 'Categories')

@section('content')

    <div style="margin-bottom: 20px;">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
    </div>

    <div style="margin-bottom: 20px;">
        <a href="{{ route('admincategories.create') }}" class="btn-new">New Category</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Tittle</th>
                <th>Use (Petitions)</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td style="font-weight: bold; color: #555;">
                        {{ $category->name }}
                    </td>

                    <td>
                        <span class="badge {{ $category->petitions_count > 0 ? 'bg-primary' : 'bg-secondary' }}"
                              style="font-size: 0.9em; padding: 8px 12px; border-radius: 20px;">
                            <i class="fa-solid fa-file-contract me-1"></i> {{ $category->petitions_count }}
                        </span>
                    </td>

                    <td>
                        <a href="{{ route('admincategories.edit', $category->id) }}" class="action-btn btn-edit" title="Edit">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>

                        <form action="{{ route('admincategories.delete', $category->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Seguro que quieres borrar la categoría {{ $category->name }}?');">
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
            {{ $categories->links() }}
        </div>
    </div>
@endsection
