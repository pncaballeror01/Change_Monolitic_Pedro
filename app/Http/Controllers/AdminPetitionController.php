<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use http\Env\Response;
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
            'recipient'   => 'required',
            'file'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 'nullable' si en la vista es opcional
        ]);

        //crear la instancia con los datos básicos
        $peticion = new Petition($request->except('file'));

        $peticion->signatures = 0;
        $peticion->status = 'pending';

        //asignar el ID del admin que crea la petición para evitar error
        $peticion->user_id = auth()->id();

        //guardar la petición para obtener el ID
        $peticion->save();

        //guardar imagen en tabla FILES (si se subió)
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $nombreArchivo = time() . '_' . $file->getClientOriginalName();

            // Mover img a public/uploads
            $file->move(public_path('uploads'), $nombreArchivo);

            // Crear registro en tabla FileModel
            $newFile = new FileModel();
            $newFile->petition_id = $peticion->id;
            $newFile->name = $nombreArchivo;
            $newFile->file_path = $nombreArchivo;
            $newFile->save();
        }

        return redirect()->route('adminpetitions.index')->with('success', 'Petición creada correctamente');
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

        // Actualizar datos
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
            return back()->with('error', 'No puedes borrar una petición que ya tiene firmas.');

            //return back()->withError('No se pueede borrar esa peticion')->withInput();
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

        if ($peticion->status == 'pending') {
            $peticion->status = 'accepted';
            $mensaje = 'Petición aceptada y publicada.';
        } else {
            $peticion->status = 'pending';
            $mensaje = 'Petición devuelta a estado pendiente.';
        }

        $peticion->save();

        return redirect()->back()->with('success', $mensaje);
    }
}
