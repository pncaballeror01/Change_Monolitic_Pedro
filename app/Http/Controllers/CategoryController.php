<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{

    public function index()
    {

        $categories = Category::latest()->paginate(10);
        return view('admin.categories', compact('categories'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories|max:50'
        ]);

        Category::create([
            'name' => $request->name
        ]);

        return back()->with('success', 'Categoría creada correctamente.');
    }


    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        $category->delete();

        return back()->with('success', 'Categoría eliminada.');
    }
}
