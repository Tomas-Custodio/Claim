<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller {

    public function index()
    {
        $posts = Post::with(['user', 'comments', 'likes'])->get();

        if (!$posts){
            return response()->json(['message'=> 'empty list']);
        }

        return response()->json(['posts' => $posts]);
    }

    public function show(int $id)
    {
        $post = Post::with(['user', 'comments', 'likes'])->findOrFail($id);
        return response()->json(['post' => $post]);
    }

   public function store(Request $request) {

        $validatedData = $request->validate([

            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',

        ]);

        if ($request->hasFile('image')) {

            $imagePath = $request->file('image')->store('images', 'public');
                $validatedData['image'] = $imagePath;
        }

        $post = $request->user()->posts()->create($validatedData);

        return response()->json([ 'post' => $post ], 201);
    }

    public function update(Request $request,int $id)
    {
        $post = Post::findOrFail($id);

        $validatedData = $request->validate([

            'title' => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
            'image' => 'nullable|image|max:2048', // Optional image upload
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images', 'public');
            $validatedData['image'] = $imagePath;
        }

        $post->update($validatedData);
        return response()->json(['post' => $post]);
    }

    public function destroy(int $id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return response()->json(
            ['message' => 'Post deleted successfully']);
    }
}