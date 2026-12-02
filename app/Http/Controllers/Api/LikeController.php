<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Like;
use Illuminate\Http\Request;

class LikeController extends Controller
{
   
    public function addlike(Request $request)
    {
        $validatedData = $request->validate([
            'post_id' => 'required|exists:posts,id',
            'user_id' => 'required|exists:users,id',
        ]);

        // Check if the like already exists

        $existingLike = Like::where('post_id', $validatedData['post_id'])
            ->where('user_id', $validatedData['user_id'])
            ->first();

        if ($existingLike) {
            return response()->json(['message' => 'You have already liked this post.'], 400);
        }

        // Create a new like
        
        $like = Like::create($validatedData);
        return response()->json(['like' => $like], 201);
    }
   
}