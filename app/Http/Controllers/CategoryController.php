<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

/**
 * Controller for categories table
 */
class CategoryController extends Controller
{

    /**
     * Initial list of data
     */
    public function index(){
        $categories = Category::all();

        return view('categories.index', compact('categories'));
    }

    /**
     * View for detail of specific category
     * - $id: parameter for getting the category
     */
    public function view($id){
        $category = Category::findOrFail($id);

        return view('categories.view', compact('category'));
    }

    /**
     * View for blade of adding category
     */
    public function add(){
        return view('categories.add');
    }

    /**
     * Creates a new category in db
     * - $request: array of posted data
     */
    public function save(Request $request){
        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
        ]);

        Category::create($validated);

        session()->flash('success', 'Categoría creada exitosamente!');
        return redirect()->route('categories.index');
    }

    /**
     * Loads the view for editing a category
     * - $id: Param for getting the specific category
     */
    public function edit($id){
        $category = Category::findOrFail($id);

        return view('categories.edit', compact('category'));
    }

    /**
     * Override an existing category
     * -$id: param of the specific category
     * -$request: array of data passed by form
     */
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

    /**
     * Deletes an existing category in db
     * -$id: id param of the category to delete
     */
    public function delete($id){
        $category = Category::findOrFail($id);
        $category->delete();

        session()->flash('success', 'Categoría eliminada correctamente');
        return redirect()->route('categories.index');
    }
}
