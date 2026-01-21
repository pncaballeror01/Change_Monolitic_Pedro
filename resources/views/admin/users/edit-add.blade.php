@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
    <div style="max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">

        <h1 style="margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 10px;">
            Edit User: {{ $user->name }}
        </h1>

        <form action="{{ route('adminusers.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 15px;">
                <label style="display:block; font-weight:bold; margin-bottom:5px; color:#666;">Name</label>
                <input type="text" value="{{ $user->name }}" disabled
                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; background-color: #f9f9f9;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display:block; font-weight:bold; margin-bottom:5px; color:#666;">Email</label>
                <input type="text" value="{{ $user->email }}" disabled
                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; background-color: #f9f9f9;">
            </div>

            <div style="margin-bottom: 20px;">
                <label for="role_id" style="display:block; font-weight:bold; margin-bottom:5px;">Role</label>
                <select name="role_id" id="role_id" required
                        style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                    <option value="1" {{ $user->role_id == 1 ? 'selected' : '' }}>User (Normal)</option>
                    <option value="2" {{ $user->role_id == 2 ? 'selected' : '' }}>Admin</option>
                </select>
                <small style="color: #888;">Note: Role 2 gives full access to the Admin Panel.</small>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" style="background-color: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; font-weight: bold;">
                    Update Role
                </button>
                <a href="{{ route('adminusers.index') }}" style="background-color: #6c757d; color: white; text-decoration: none; padding: 10px 20px; border-radius: 4px; font-weight: bold; display: inline-block;">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
