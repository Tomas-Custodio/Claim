<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Post;
use App\Models\Like;
use App\Models\Comment;
use App\Models\company;
use Illuminate\Http\Request;

class SearchController extends Controller {


public function search(Request $request){

    $query = $request->input('query');

    // Search in users, posts, likes, comments, and companies

    $users = User::where('name', 'like', "%$query%")->get();

    $posts = Post::where('title', 'like', "%$query%")
                  ->orWhere('content', 'like', "%$query%")
                  ->get();

    $likes = Like::whereHas('post', function ($q) use ($query) {
                    $q->where('title', 'like', "%$query%");
                })->get();

    $comments = Comment::where('content', 'like', "%$query%")->get();

    $companies = company::where('name', 'like', "%$query%")
                        ->orWhere('description', 'like', "%$query%")
                        ->get();

    if ($users->isEmpty() && $posts->isEmpty() && $likes->isEmpty() && $comments->isEmpty() && $companies->isEmpty()) {
        return response()->json(['message' => 'No results found.'], 404);
    }

    return response()->json([
        'users' => $users,
        'posts' => $posts,
        'likes' => $likes,
        'comments' => $comments,
        'companies' => $companies,
    ],200);
    
}

}