<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;
class AuthController extends Controller
{
    public function register(Request $request) {
        $fields = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role'     => 'in:user,admin'
        ]);
     $user = User::create($fields);

     $token = $user->createToken($request->name);

     return response()->json($token);
    }
    public function login(Request $request) {
         $fields = $request->validate([
            'email'    => 'required|string|email',
            'password' => 'required|string|min:6',
        ]);
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response(['message' => 'email or password wrong'], 403);
        } else {
         $token = $user->createToken($user->name);

        return response()->json($token); 
        }
    }

    public function logout(Request $request) {
        $request->user()->tokens()->delete();

        return response(['message' => 'logout successful'], 200);
    }
}
