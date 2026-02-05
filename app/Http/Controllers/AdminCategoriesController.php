<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class AdminCategoriesController extends Controller
{
    public function index()
    {
        //withCount crea una variable 'petitions_count' en cada categoría
        $categories = Category::withCount('petitions')->orderBy('id', 'desc')->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.edit-add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:50|unique:categories,name'
        ]);

        Category::create($request->all());

        return redirect()->route('admincategories.index')->with('success', 'Categoría creada correctamente.');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit-add', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|max:50|unique:categories,name,' . $category->id
        ]);

        $category->update($request->all());

        return redirect()->route('admincategories.index')->with('success', 'Categoría actualizada.');
    }

    public function delete($id)
    {
        $category = Category::findOrFail($id);


        if ($category->petitions()->count() > 0) {
            return back()->with('error', 'No puedes borrar esta categoría porque hay peticiones usándola.');
        }

        $category->delete();
        return back()->with('success', 'Categoría eliminada.');
    }
}
