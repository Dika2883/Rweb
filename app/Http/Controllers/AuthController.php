<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6'
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password)
    ]);

    return ['message' => 'Register berhasil'];
    }

    public function login(Request $request)
    {
    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response(['message' => 'Login gagal'], 401);
        }

    $token = $user->createToken('api_token')->plainTextToken;

    return [
        'message' => 'Login berhasil',
        'token' => $token
        ];
    }

    public function logout(Request $request)
    {
    $request->user()->tokens()->delete();
    return ['message' => 'Logout berhasil'];
    }

}