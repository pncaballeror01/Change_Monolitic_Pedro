<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUsersController extends Controller
{
    public function index()
    {

        $users = User::withCount(['petitions', 'signedPetitions'])
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit-add', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $user->name = $request->name;
        $user->save();

        return redirect()->route('adminusers.index')->with('success', 'Nombre de usuario actualizado.');
    }

    public function delete($id)
    {
        $user = User::findOrFail($id);

        if (auth()->id() == $user->id) {
            return back()->with('error', 'No puedes eliminar tu propio usuario.');
        }

        if ($user->petitions()->count() > 0) {
            return back()->with('error', 'No se puede borrar: El usuario ha creado peticiones.');
        }

        if ($user->signedPetitions()->count() > 0) {
            return back()->with('error', 'No se puede borrar: El usuario ha firmado peticiones.');
        }

        $user->delete();
        return back()->with('success', 'Usuario eliminado correctamente.');
    }
}
