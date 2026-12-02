<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;


class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return response()->json(['users' => $users]);
    }

   public function show(Request $request) {

        if (!$request->user()) {

            return response()->json([
                "message" => "Unauthenticated."
            ], 401);

        }

        return response()->json([
            "Current_user" => $request->user()
        ], 200);
}

}