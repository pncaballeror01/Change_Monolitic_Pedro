@extends('layouts.admin')

@section('title', 'Users')

@section('content')
    <div class="table-container">
        <table>
            <thead>
            <tr>
                <th>Avatar</th>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($users as $user)
                <tr>
                    <td class="col-img">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random" alt="user">
                    </td>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @if($user->role_id == 2)
                            <span style="background:#d1ecf1; color:#0c5460; padding:4px 8px; border-radius:4px; font-size:12px; font-weight:bold;">ADMIN</span>
                        @else
                            <span style="background:#e2e3e5; color:#383d41; padding:4px 8px; border-radius:4px; font-size:12px; font-weight:bold;">USER</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('adminusers.edit', $user->id) }}" class="action-btn btn-edit" title="Edit Role">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>

                        <form action="{{ route('adminusers.delete', $user->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this user?');">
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
            {{ $users->links() }}
        </div>
    </div>
@endsection
