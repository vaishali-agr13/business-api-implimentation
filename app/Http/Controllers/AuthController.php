<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password)
        ]);

        return response()->json($user);
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email','password');

        if(!$token = auth()->attempt($credentials)){
            return response()->json(['error'=>'Unauthorized'],401);
        }

        return response()->json([
            'token'=>$token
        ]);
    }

    public function logout()
    {
        auth()->logout();
        return response()->json(['message'=>'Logged out']);
    }
}