<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;


class CommentController extends Controller
{
    public function index()
    {
        $comments = Comment::all();
        if(!$comments) {
            return response()->json(['message' => 'No comments found.'], 404);
        }

        return response()->json(['comments' => $comments]);
    }

    public function show(int $id)
    {
        $comment = Comment::findOrFail($id);
        if(!$comment) {
            return response()->json(['message' => 'Comment not found.'], 404);
        }

        return response()->json(['comment' => $comment]);
    }
    

    public function store(Request $request)
    {
        $validatedData = $request->validate([

            'post_id' => 'required|exists:posts,id',
            'user_id' => 'required|exists:users,id',
            'content' => 'required|string|max:255',
        ]);

        $comment = $request->user()->comments->create($validatedData);

        if (!$comment) {

            return response()->json(['message' => 'Failed to create comment.'], 500);
        }

        return response()->json(['comment' => $comment], 201);
    }

    public function update(Request $request, int $id)
    {
        $comment = Comment::findOrFail($id);

         if(!$comment) {
                return response()->json(['message' => 'Failed to update comment.'], 500);
            }

        $validatedData = $request->validate([
            'content' => 'required|string|max:255',
        ]);

        $comment->update($validatedData);

       
        return response()->json(['comment' => $comment]);
    }

    public function destroy(int $id)
    {
        $comment = Comment::findOrFail($id);

        if(!$comment) {
            return response()->json(
                ['message' => 'Failed to delete comment.'], 500);
        }
        $comment->delete();
        return response()->json(['message' => 'Comment deleted successfully.']);
    }
}
