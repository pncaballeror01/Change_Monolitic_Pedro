@extends('layouts.admin')

@section('title', 'Petition Details')

@section('content')
    <div style="max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 10px;">
            <h1>Petition #{{ $peticion->id }}</h1>
            <span style="background: {{ $peticion->state == 'aceptada' ? '#d4edda' : '#f8d7da' }}; color: {{ $peticion->state == 'aceptada' ? '#155724' : '#721c24' }}; padding: 5px 10px; border-radius: 4px; font-weight: bold; text-transform: uppercase;">
                {{ $peticion->state }}
            </span>
        </div>

        <div style="margin-bottom: 20px;">
            <img src="{{ asset('storage/' . $peticion->file) }}" alt="{{ $peticion->title }}" style="width: 100%; max-height: 300px; object-fit: cover; border-radius: 8px;">
        </div>

        <h2 style="margin-bottom: 15px;">{{ $peticion->title }}</h2>

        <p style="color: #555; line-height: 1.6; margin-bottom: 20px;">
            {{ $peticion->description }}
        </p>

        <div style="background: #f8f9fa; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
            <p><strong>Category:</strong> {{ $peticion->category->name ?? 'None' }}</p>
            <p><strong>Signers:</strong> {{ $peticion->signers_count ?? 0 }}</p>
            <p><strong>Created at:</strong> {{ $peticion->created_at->format('F d, Y') }}</p>
        </div>

        <div>
            <a href="{{ route('adminpeticiones.index') }}" style="background-color: #6c757d; color: white; text-decoration: none; padding: 10px 20px; border-radius: 4px; font-weight: bold;">Back to List</a>
            <a href="{{ route('adminpeticiones.edit', $peticion->id) }}" style="background-color: #00c09d; color: white; text-decoration: none; padding: 10px 20px; border-radius: 4px; font-weight: bold; margin-left: 10px;">Edit</a>
        </div>
    </div>
@endsection
