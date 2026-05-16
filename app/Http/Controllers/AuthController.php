<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;


class AuthController extends Controller
{
      public function register(Request $request){
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);
        $user = User::create($data);

          return response()->json([
              'message' => 'User created successfully',
              'user' => $user
          ], 201);
      }

      public function login(Request $request){
        $data = $request->validate([
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8',
        ]);

         $user = User::where('email', $data['email'])->first();
        if (!$user || !password_verify($data['password'], $user->password)) {
            return response()->json([
                'message' => 'Invalid credentials',
         ], 401);
      }

        $token = $user->createToken($user->email)->plainTextToken;
        return response()->json([
            "message" => "User logined in success",
            "user" => $user, 
            "token" => $token,
        ], 200);
      }

      public function logout(Request $request){
          $request->user()->currentAccessToken()->delete();
          return response()->json([
              'message' => 'User logged out successfully'
          ], 200);
      }

      public function profile(Request $request){
          return response()->json([
              'user' => $request->user(),
              'role' => $request->user()->role,
          ], 200);
      }
}
