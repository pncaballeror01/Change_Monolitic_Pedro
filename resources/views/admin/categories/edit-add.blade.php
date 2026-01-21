@extends('layouts.admin')

@section('title', isset($categoria) ? 'Edit Category' : 'New Category')

@section('content')
    <div style="max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">

        <h1 style="margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 10px;">
            {{ isset($categoria) ? 'Edit Category' : 'Create New Category' }}
        </h1>

        <form action="{{ isset($categoria) ? route('admincategorias.update', $categoria->id) : route('admincategorias.store') }}" method="POST">
            @csrf
            @if(isset($categoria))
                @method('PUT')
            @endif

            <div style="margin-bottom: 15px;">
                <label for="name" style="display:block; font-weight:bold; margin-bottom:5px;">Category Name</label>
                <input type="text" name="name" id="name"
                       value="{{ old('name', $categoria->name ?? '') }}"
                       required
                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label for="description" style="display:block; font-weight:bold; margin-bottom:5px;">Description</label>
                <textarea name="description" id="description" rows="3"
                          style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">{{ old('description', $categoria->description ?? '') }}</textarea>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" style="background-color: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; font-weight: bold;">
                    {{ isset($categoria) ? 'Update' : 'Save' }}
                </button>
                <a href="{{ route('admincategorias.index') }}" style="background-color: #6c757d; color: white; text-decoration: none; padding: 10px 20px; border-radius: 4px; font-weight: bold; display: inline-block;">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
