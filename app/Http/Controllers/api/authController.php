<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class authController extends Controller
{
    //
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed']
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password'])
        ]);

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'message' => 'registerd successfully',
            'user' => $user,
            'token' => $token,
            'token-type' => 'bearer'
        ], 201);
    }

    public function login(request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8']
        ]);

        $user = User::where('email', $data['email'])->first();

        if (!$user || !hash::check($data['password'], $user->password)) {
            return response()->json([
                'message' => 'Invalid email or password',
            ], 401);
        }

        $token = $user->createToken('api-token')->plainTextToken;
        return response()->json([
            'message' => 'login success',
            'user' => $user,
            'token' => $token,
            'token-type' => 'bearer'
        ], 201);


    }

    public function logout(request $request)
    {
        $request->user()->CurrentAccessToken()->delete();

        return response()->json([
            'message' => 'logout success'
        ], 200);
    }

}