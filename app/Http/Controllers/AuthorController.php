<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AuthorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $authors = Author::all();
        return response()->json($authors);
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
        $image = null;
        $validator = Validator::make($request->all(), [
            'name' => "required|string|min:4|max:255",
            'bio' => "nullable|string|min:4|max:1000",
            'email' => "required|email|unique:authors,email",
            'avatar' => "nullable|image|mimes:jpeg,png,jpg,gif|max:2048",
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        if($request->hasFile('avatar')){
            $imageName = time().'.'.$request->avatar->extension();
            $image = Storage::url($imageName);
            $image = asset(Storage::url($imageName));
            Storage::disk('public')->put($imageName, file_get_contents($request->avatar));
        }
        $author = Author::create([
            'name' => $request->name,
            'bio' => $request->bio,
            'email' => $request->email,
            'avatar' => $image,
        ]);
        return response()->json($author);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $author = Author::where('id', $id)->firstOrFail();
        if(!$author){
            return response()->json(['message' => 'Author not found'], 404);
        }
        return response()->json($author, 200);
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
            'name' => "nullable|string|min:4|max:255",
            'bio' => "nullable|string|min:4|max:1000",
            'email' => "nullable|email|unique:authors,email",
            'avatar' => "nullable|image|mimes:jpeg,png,jpg,gif|max:2048",
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $author = Author::find(id: $id);
        $author->name = $request->name;
        $author->bio = $request->bio;
        $author->email = $request->email;
        if($request->hasFile('avatar')){
            $image = $request->file('avatar');
            $imageName = time().'.'.$request->avatar->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);
            $author->avatar = $imageName;
        }
        $author->save();
        return response()->json($author, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $author = Author::where('id', $id)->delete();
        return response()->json('Author Supprimé avec succès', status: 200);
    }
}
