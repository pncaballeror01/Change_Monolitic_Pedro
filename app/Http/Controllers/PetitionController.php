<?php

namespace App\Http\Controllers;

use App\Models\Petition;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Exception;

class PetitionController extends Controller
{


    public function index(Request $request)
    {
        try {
            $query = Petition::query();
            if ($request->has('category_id') && $request->category_id != null) {
                $query->where('category_id', $request->category_id);
            }
            $petitions = $query->latest()->paginate(5);
            $petitions->appends($request->all());

            return view('petitions.index', compact('petitions'));
        } catch (Exception $e) {
            return back()->with('error', 'Error al cargar las peticiones: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $petition = Petition::findOrFail($id);
            return view('petitions.show', compact('petition'));
        } catch (Exception $e) {
            return back()->with('error', 'Error al cargar la petición. El recurso no existe.');
        }
    }


    public function create()
    {
        try {
            if (Category::count() == 0) {
                Category::create(['name' => 'General']);
            }
            $categories = Category::all();
            return view('petitions.create', compact('categories'));
        } catch (Exception $e) {
            return back()->with('error', 'Error al cargar el formulario.');
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|max:255',
                'description' => 'required',
                'recipient' => 'required',
                'category_id' => 'required',
                'file' => 'image|nullable|max:1999'
            ]);

            $imagePath = null;
            if ($request->hasFile('file')) {
                $imagePath = $request->file('file')->store('petitions', 'public');
            }

            $petition = new Petition();
            $petition->title = $request->input('title');
            $petition->description = $request->input('description');
            $petition->recipient = $request->input('recipient');
            $petition->category_id = $request->input('category_id');
            $petition->user_id = Auth::id();
            $petition->status = 'pending';
            $petition->signatures = 0;
            $petition->image = $imagePath;

            $petition->save();

            return redirect()->route('petitions.mine')->with('success', '¡Petición creada con éxito!');

        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Error al guardar la petición: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $petition = Petition::findOrFail($id);

            if (Auth::id() != $petition->user_id) {
                return redirect()->route('petitions.index')->with('error', 'No tienes permiso para editar esto.');
            }

            $categories = Category::all();

            return view('petitions.edit', compact('petition', 'categories'));
        } catch (Exception $e) {
            return back()->with('error', 'Error al cargar la edición.');
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $petition = Petition::findOrFail($id);

            if (Auth::id() != $petition->user_id) {
                return redirect()->route('petitions.index')->with('error', 'Acción no autorizada.');
            }

            $request->validate([
                'title' => 'required|max:255',
                'description' => 'required',
                'recipient' => 'required',
                'category_id' => 'required',
                'file' => 'image|nullable|max:1999'
            ]);

            if ($request->hasFile('file')) {
                if ($petition->image) {
                    Storage::delete('public/' . $petition->image);
                }
                $petition->image = $request->file('file')->store('petitions', 'public');
            }

            $petition->title = $request->input('title');
            $petition->description = $request->input('description');
            $petition->recipient = $request->input('recipient');
            $petition->category_id = $request->input('category_id');

            $petition->save();

            return redirect()->route('petitions.mine')->with('success', 'Petición actualizada correctamente.');

        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Error al actualizar la petición: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $petition = Petition::findOrFail($id);

            if (Auth::id() != $petition->user_id) {
                return redirect()->route('petitions.index')->with('error', 'No puedes borrar esto.');
            }

            if ($petition->image) {
                Storage::delete('public/' . $petition->image);
            }

            $petition->delete();

            return redirect()->route('petitions.mine')->with('success', 'Petición eliminada.');
        } catch (Exception $e) {
            return back()->with('error', 'Error al eliminar la petición: ' . $e->getMessage());
        }
    }


    public function listMine()
    {
        try {
            $petitions = Petition::where('user_id', Auth::id())->paginate(5);
            return view('petitions.index', compact('petitions'));
        } catch (Exception $e) {
            return back()->with('error', 'Error al cargar tus peticiones.');
        }
    }

    public function listSigned()
    {
        try {
            $petitions = Auth::user()->signedPetitions()->paginate(5);
            return view('petitions.index', compact('petitions'));
        } catch (Exception $e) {
            return back()->with('error', 'Error al cargar las peticiones firmadas.');
        }
    }

    public function sign($id)
    {
        try {
            $petition = Petition::findOrFail($id);
            $user = Auth::user();

            if (!$petition->signers()->where('user_id', $user->id)->exists()) {
                $petition->signers()->attach($user->id);
                $petition->increment('signatures');
                return back()->with('success', '¡Has firmado la petición!');
            }

            return back()->with('error', 'Ya habías firmado esta petición.');
        } catch (Exception $e) {
            return back()->with('error', 'Error al intentar firmar: ' . $e->getMessage());
        }
    }
}
