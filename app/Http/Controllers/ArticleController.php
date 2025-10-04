<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::all();
        return response()->json($articles);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => "required|string|min:4|unique:articles,title",
            'content' => "required|string|min:4",
            'slug' => "nullable|string|min:4|max:255",
            'image' => "nullable|image|mimes:jpeg,png,jpg,gif|max:2048",
            'author_id' => "required|exists:authors,id",
            'category_id' => "required|exists:categories,id",
        ]);

        if($validator->fails()){
            return response()->json(['errors' => $validator->errors()], 400);
        }

        $image = null;
        if($request->hasFile('image')){
            $imageName = time().'.'.$request->image->extension();
            $image = Storage::url($imageName);
            $image = asset(Storage::url($imageName));
            Storage::disk('public')->put($imageName, file_get_contents($request->image));
        }

        $article = Article::create([
            'title' => $request->title,
            'content' => $request->content,
            'slug' => $request->slug,
            'image' => $image,
            'author_id' => $request->author_id,
            'category_id' => $request->category_id,
        ]);

        return response()->json($article, 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $article = Article::where('id', $id)->firstOrFail();
        if(!$article){
            return response()->json(['message' => 'Article not found'], 404);
        }
        return response()->json($article, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'title' => "required|string|min:4|unique:articles,title",
            'content' => "required|string|min:4",
            'slug' => "nullable|string|min:4|max:255",
            'image' => "nullable|image|mimes:jpeg,png,jpg,gif|max:2048",
            'author_id' => "required|exists:authors,id",
            'category_id' => "required|exists:categories,id",
        ]);

        if($validator->fails()){
            return response()->json(['errors' => $validator->errors()], 400);
        }

        $article = Article::find($id);
        $article->title = $request->title;
        $article->content = $request->content;
        $article->slug = $request->slug;
        $article->author_id = $request->author_id;
        $article->category_id = $request->category_id;
        if($request->hasFile('image')){
            $image = $request->file('image');
            $imageName = time().'.'.$request->image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);
            $article->image = $imageName;
        }
        $article->save();
        return response()->json($article, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $article = Article::where('id', $id)->delete();
        return response()->json('Article Supprimé avec succès',  200);
    }
}
