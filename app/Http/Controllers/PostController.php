<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Image;
use Illuminate\Support\Facades\Validator;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index(){
        $posts = Post::with('image')->get();
        return view('posts.index', compact('posts'));
    }

    public function add(){
        $categories = Category::all();

        return view('posts.add', compact('categories'));
    }

    public function save(Request $request){

        $validated = $request->validate([
            'name' => 'required|string',
            'content' => 'required|string',
            'is_important' => 'boolean',
            'category_id' => 'required|numeric',
            'uploaded_file' => 'required|mimes:jpg,png,pdf|max:204',
        ]);

        $file = $request->file('uploaded_file');
        $path = $file->store('uploads', 'public');

        $validated['uploaded_file'] = $path;
        $validated['user_id'] = $request->user()->id;

        $post = Post::create($validated);

        $image = new Image([
            'url' => $request->input('imagen_url'),
            'description' => $post->name
        ]);
        $post->image()->save($image);

        session()->flash('success', '¡Publicación creada exitosamente!');
        return redirect()->route('posts.index');
    }

    public function view($id){
        $post = Post::findOrFail($id);

        return view('posts.view', compact('post'));
    }

    public function downloadFile($id){
        $post = Post::findOrFail($id);

        $filePath = $post->uploaded_file;
        return Storage::disk('public')->download($filePath);
    }

    public function edit($id){
        $post = Post::findOrFail($id);
        $categories = Category::all();

        return view('posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, $id){
        $post = Post::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string',
            'content' => 'required|string',
            'is_important' => 'boolean',
            'category_id' => 'required|numeric',
            'imagen_url' => 'required|string',

        ]);

        $post['name'] = $validated['name'];
        $post['content'] = $validated['content'];
        $post['is_important'] = $validated['is_important'];
        $post['category_id'] = $validated['category_id'];

        $post->save();

        $post->image->update(['url' => $validated['imagen_url']]);
        session()->flash('success', '¡Publicación actualizada exitosamente!');
        return redirect()->route('posts.view', ['id' => $id]);
    }

    public function delete($id){
        $post = Post::find($id);
        $post->delete();

        session()->flash('success', '¡Publicación eliminada exitosamente!');
        return redirect()->route('posts.index');
    }
}
