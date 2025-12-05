<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Petition;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{

    public function index()
    {
        $petitionsCount = Petition::count();
        $usersCount = User::count();

        $signaturesCount = DB::table('petition_user')->count();


        $petitions = Petition::latest()->paginate(10);

        return view('admin.index', compact('petitionsCount', 'usersCount', 'signaturesCount', 'petitions'));
    }



    public function users()
    {

        $users = User::latest()->paginate(10);
        return view('admin.users', compact('users'));
    }

    public function deleteUser($id)
    {

        if ($id == auth()->id()) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta de administrador.');
        }

        $user = User::findOrFail($id);
        $user->delete();

        return back()->with('success', 'Usuario eliminado correctamente.');
    }


    public function changeStatus(Request $request, $id)
    {
        $petition = Petition::findOrFail($id);


        $request->validate([
            'status' => 'required|in:active,rejected,pending'
        ]);

        $petition->status = $request->input('status');
        $petition->save();


        $msg = $request->status == 'active' ? '¡Petición aceptada y publicada!' : 'Petición rechazada.';

        return back()->with('success', $msg);
    }
}
