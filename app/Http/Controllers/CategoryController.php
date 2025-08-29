<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index(){
        $categories = Category::all();

        return view('categories.index', compact('categories'));
    }

    public function view($id){
        $category = Category::findOrFail($id);

        return view('categories.view', compact('category'));
    }

    public function add(){
        return view('categories.add');
    }

    public function save(Request $request){
        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
        ]);

        Category::create($validated);

        session()->flash('success', 'Categoría creada exitosamente!');
        return redirect()->route('categories.index');
    }

    public function edit($id){
        $category = Category::findOrFail($id);

        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, $id){
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
        ]);

        $category['name'] = $validated['name'];
        $category['description'] = $validated['description'];

        $category->save();

        session()->flash('success', 'Categoría creada exitosamente!');
        return redirect()->route('categories.index');
    }

    public function delete($id){
        $category = Category::findOrFail($id);
        $category->delete();

        session()->flash('success', 'Categoría eliminada correctamente');
        return redirect()->route('categories.index');
    }
}
