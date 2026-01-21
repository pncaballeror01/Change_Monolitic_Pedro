<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Petition;
use App\Models\Category;
use App\Models\File as FileModel; //para no confundir con la clase File
use Illuminate\Support\Facades\File;

class AdminPetitionController extends Controller
{
    public function index()
    {
        $peticiones = Petition::with('files')
            ->withCount('signers')
            ->paginate(10);

        return view('admin.petitions.index', compact('peticiones'));
    }

    public function show($id)
    {
        $peticion = Petition::with('files')->findOrFail($id);
        return view('admin.petitions.show', compact('peticion'));
    }

    public function create()
    {
        $categorias = Category::all();
        return view('admin.petitions.edit-add', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|max:255',
            'description' => 'required',
            'category_id' => 'required',
            'file'        => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Guardar la Petición
        $peticion = new Petition($request->except('file'));
        $peticion->state = 'pendiente';
        // $peticion->user_id = auth()->id();
        $peticion->save();

        // Guardar imagen en tabla FILES
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $nombreArchivo = time() . '_' . $file->getClientOriginalName();

            // Mover img físico a public/uploads
            $file->move(public_path('uploads'), $nombreArchivo);

            // Crear registro en BD
            $newFile = new FileModel();
            $newFile->petition_id = $peticion->id;
            $newFile->name = $nombreArchivo;
            $newFile->file_path = $nombreArchivo;
            $newFile->save();
        }

        return redirect()->route('adminpetitions.index');
    }

    public function edit($id)
    {
        $peticion = Petition::with('files')->findOrFail($id);
        $categorias = Category::all();
        return view('admin.petitions.edit-add', compact('peticion', 'categorias'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'       => 'required|max:255',
            'description' => 'required',
            'category_id' => 'required',
            'file'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $peticion = Petition::findOrFail($id);

        // Actualizar datos básicos
        $peticion->title       = $request->input('title');
        $peticion->description = $request->input('description');
        $peticion->category_id = $request->input('category_id');
        $peticion->save();

        // si suben una foto nueva
        if ($request->hasFile('file')) {

            // Borrar imágenes anteriores
            foreach($peticion->files as $oldFile) {
                if (File::exists(public_path('uploads/' . $oldFile->file_path))) {
                    File::delete(public_path('uploads/' . $oldFile->file_path));
                }
                $oldFile->delete();
            }

            // Subir nueva imagen
            $file = $request->file('file');
            $nombreArchivo = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $nombreArchivo);

            // Guardar en tabla files
            $newFile = new FileModel();
            $newFile->petition_id = $peticion->id;
            $newFile->name = $nombreArchivo;
            $newFile->file_path = $nombreArchivo;
            $newFile->save();
        }

        return redirect()->route('adminpetitions.index');
    }


    public function delete($id)
    {
        $peticion = Petition::findOrFail($id);


        // "Si una petición está firmada, no se debe poder borrar"
        if ($peticion->signers()->count() > 0) {
            return redirect()->back()->with('error', 'No puedes borrar una petición que ya tiene firmas.');
        }



        foreach($peticion->files as $file) {
            if (File::exists(public_path('uploads/' . $file->file_path))) {
                File::delete(public_path('uploads/' . $file->file_path));
            }
            $file->delete();
        }


        if ($peticion->img && File::exists(public_path('uploads/' . $peticion->img))) {
            File::delete(public_path('uploads/' . $peticion->img));
        }

        $peticion->delete();
        return redirect()->back()->with('success', 'Petición eliminada correctamente.');
    }


    public function cambiarEstado($id)
    {
        $peticion = Petition::findOrFail($id);
        // Cambia de pendiente a aceptada
        $peticion->state = ($peticion->state == 'pendiente') ? 'aceptada' : 'pendiente';
        $peticion->save();

        return redirect()->back();
    }
}
