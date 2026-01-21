<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Petition;
use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File as FileSystem;

class PetitionController extends Controller
{
    public function index(Request $request)
    {
        $query = Petition::query();

        if ($request->has('category_id') && $request->category_id != null) {
            $query->where('category_id', $request->category_id);
        }

        $petitions = $query->with(['files', 'user'])->latest()->paginate(10);
        $petitions->appends($request->all());

        return view('petitions.index', compact('petitions'));
    }

    public function listMine(Request $request)
    {
        try {
            $user = Auth::user();
            $petitions = Petition::where('user_id', $user->id)
                ->with(['files'])
                ->latest()
                ->paginate(5);

            return view('petitions.index', compact('petitions'));
        } catch (\Exception $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }

    public function listSigned()
    {
        $petitions = Auth::user()->signedPetitions()->with(['files'])->latest()->paginate(5);
        return view('petitions.index', compact('petitions'));
    }

    public function show($id)
    {
        $petition = Petition::with(['files', 'user', 'signers'])->findOrFail($id);
        return view('petitions.show', compact('petition'));
    }

    public function create()
    {
        $categories = Category::all();
        if ($categories->isEmpty()) {
            Category::create(['name' => 'General']);
            $categories = Category::all();
        }
        return view('petitions.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'title'       => 'required|max:255',
            'description' => 'required',
            'recipient'   => 'required',
            'category_id' => 'required',
            'file'        => 'image|nullable|max:5120',
        ]);

        try {
            $input = $request->except('file');
            $petition = new Petition($input);
            $user = Auth::user();
            $petition->user()->associate($user);
            $petition->signatures = 0;
            $petition->status = 'pending';
            $petition->save();
            if ($request->hasFile('file')) {
                $this->fileUpload($request, $petition->id);
            }

            return redirect()->route('petitions.mine')->with('success', 'Petición creada con éxito.');

        } catch (\Exception $exception) {
            return back()->with('error', 'Error creando la petición: ' . $exception->getMessage())->withInput();
        }
    }


    public function edit($id)
    {
        $petition = Petition::findOrFail($id);
        if (Auth::id() != $petition->user_id) return back()->with('error', 'No autorizado');

        $categories = Category::all();
        return view('petitions.create', compact('petition', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $petition = Petition::findOrFail($id);
        if (Auth::id() != $petition->user_id) return back()->with('error', 'No autorizado');

        $this->validate($request, [
            'title' => 'required|max:255',
            'category_id' => 'required',
            'file' => 'image|nullable|max:5120',
        ]);

        try {
            $petition->update($request->except('file'));

            //  REEMPLAZO DE IMAGEN
            if ($request->hasFile('file')) {

                foreach ($petition->files as $file) {
                    // Borrar de public/uploads
                    if (FileSystem::exists(public_path($file->file_path))) {
                        FileSystem::delete(public_path($file->file_path));
                    }
                    // Borrar de la base de datos
                    $file->delete();
                }

                // 2. Subimos la nueva imagen que será la única)
                $this->fileUpload($request, $petition->id);
            }

            return redirect()->route('petitions.mine')->with('success', 'Actualizado correctamente');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $petition = Petition::findOrFail($id);
        if (Auth::id() != $petition->user_id) return back()->with('error', 'No autorizado');

        foreach ($petition->files as $file) {
            if (FileSystem::exists(public_path($file->file_path))) {
                FileSystem::delete(public_path($file->file_path));
            }
        }

        $petition->files()->delete();
        $petition->delete();

        return back()->with('success', 'Petición eliminada');
    }

    public function sign(Request $request, $id)
    {
        try {
            $petition = Petition::findOrFail($id);
            $user = Auth::user();

            // Verificación de firma
            if (!$petition->signers()->where('user_id', $user->id)->exists()) {
                $petition->signers()->attach($user->id);
                $petition->increment('signatures');
                return back()->with('success', '¡Has firmado!');
            }

            return back()->with('error', 'Ya habías firmado.');

        } catch (\Exception $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }

    public function fileUpload(Request $req, $petition_id)
    {
        $file = $req->file('file');
        $filename = time() . '-' . $file->getClientOriginalName();
        $file->move(public_path('uploads'), $filename);

        $fileModel = new File;
        $fileModel->petition_id = $petition_id;
        $fileModel->name = $filename;
        $fileModel->file_path = 'uploads/' . $filename;
        $fileModel->save();

        return $fileModel;
    }
}
